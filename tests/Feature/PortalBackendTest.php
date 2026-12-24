<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\Webinar;
use App\Models\WebinarRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalBackendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_guest_is_redirected_from_admin_dashboard_to_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Login Admin');

        $response = $this->post(route('login.store'), [
            'email' => 'admin@ucm.ac.id',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        $this->get(route('admin.dashboard'))->assertOk();

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        $this->post(route('login.store'), [
            'email' => 'admin@ucm.ac.id',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_public_pages_display_data_from_database(): void
    {
        $headline = 'Berita Uji Coba Database FK UCM';
        $webinarTitle = 'Webinar Uji Coba Database FK UCM';

        News::create([
            'title' => $headline,
            'slug' => 'berita-uji-coba-database-fk-ucm',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan berita dari database.',
            'content' => 'Isi lengkap berita dari database.',
            'image' => 'images/berita_akreditasi.jpg',
            'published_at' => now(),
        ]);

        Webinar::create([
            'title' => $webinarTitle,
            'slug' => 'webinar-uji-coba-database-fk-ucm',
            'description' => 'Deskripsi webinar dari database.',
            'speaker' => 'dr. Uji Coba',
            'date' => '2027-03-10',
            'time' => '09.00 – 11.00 WIB',
            'location' => 'Zoom Webinar Resmi',
            'skp' => '2 SKP Kemenkes',
            'quota' => 50,
            'registered_count' => 0,
            'status' => 'dibuka',
        ]);

        $this->get(route('home'))->assertOk()->assertSee($headline);
        $this->get(route('posts.index', ['q' => 'Uji Coba']))->assertOk()->assertSee($headline);
        $this->get(route('posts.show', 'berita-uji-coba-database-fk-ucm'))->assertOk()->assertSee('Isi lengkap berita dari database.');
        $this->get(route('webinars.index'))->assertOk()->assertSee($webinarTitle);
        $this->get(route('webinars.show', 'webinar-uji-coba-database-fk-ucm'))->assertOk()->assertSee($webinarTitle);
    }

    public function test_registration_is_saved_to_database_and_updates_quota(): void
    {
        $webinar = Webinar::query()->where('status', 'dibuka')->firstOrFail();
        $initialCount = $webinar->registered_count;

        $this->post(route('webinars.register', $webinar->slug), [
            'name' => 'dr. Anisa Kusuma',
            'email' => 'anisa@example.com',
            'phone' => '081234567890',
            'institution' => 'RSUD',
        ])->assertSessionHas('registration_success');

        $this->assertDatabaseHas('webinar_registrations', [
            'webinar_id' => $webinar->id,
            'name' => 'dr. Anisa Kusuma',
            'email' => 'anisa@example.com',
            'phone' => '081234567890',
            'institution' => 'RSUD',
        ]);

        $this->assertSame($initialCount + 1, $webinar->fresh()->registered_count);
    }

    public function test_registration_validates_input(): void
    {
        $webinar = Webinar::query()->where('status', 'dibuka')->firstOrFail();

        $this->post(route('webinars.register', $webinar->slug), [
            'name' => '',
            'email' => 'bukan-email',
            'phone' => 'abc',
            'institution' => '',
        ])->assertSessionHasErrors(['name', 'email', 'phone', 'institution']);

        $this->assertDatabaseMissing('webinar_registrations', ['email' => 'bukan-email']);
    }

    public function test_dashboard_displays_summary_counts_and_recent_registrations(): void
    {
        $this->actingAs(\App\Models\User::query()->where('email', 'admin@ucm.ac.id')->firstOrFail());

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee((string) News::query()->count())
            ->assertSee((string) Webinar::query()->count())
            ->assertSee((string) WebinarRegistration::query()->count())
            ->assertSee(WebinarRegistration::query()->with('webinar')->latest()->firstOrFail()->name)
            ->assertSee(route('admin.registrations'))
            ->assertSee('Navigasi admin')
            ->assertDontSee('Navigasi utama');
    }

    public function test_guest_is_redirected_from_registrations_page_to_login(): void
    {
        $this->get(route('admin.registrations'))
            ->assertRedirect(route('login'));
    }

    public function test_registrations_page_paginates_all_participants(): void
    {
        $this->actingAs(\App\Models\User::query()->where('email', 'admin@ucm.ac.id')->firstOrFail());

        $total = WebinarRegistration::query()->count();

        $this->get(route('admin.registrations'))
            ->assertOk()
            ->assertSee('Daftar Peserta Webinar')
            ->assertSee('Menampilkan 1–20 dari ' . $total . ' peserta')
            ->assertSee(route('admin.registrations', ['page' => 2]))
            ->assertSee('Navigasi admin')
            ->assertDontSee('Navigasi utama');

        $this->get(route('admin.registrations', ['page' => 2]))->assertOk();
    }

    public function test_registrations_page_can_be_searched_and_filtered_by_webinar(): void
    {
        $this->actingAs(\App\Models\User::query()->where('email', 'admin@ucm.ac.id')->firstOrFail());

        $registration = WebinarRegistration::query()->with('webinar')->firstOrFail();

        $this->get(route('admin.registrations', ['q' => $registration->email]))
            ->assertOk()
            ->assertSee($registration->name)
            ->assertSee($registration->email);

        $this->get(route('admin.registrations', ['webinar' => $registration->webinar_id]))
            ->assertOk()
            ->assertSee($registration->webinar->title);
    }
}
