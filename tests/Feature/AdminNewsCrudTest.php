<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminNewsCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        Storage::fake('s3');
        config(['filesystems.disks.s3.url' => 'https://storage.example.test/ucm-uploads']);
        Storage::forgetDisk('s3');
    }

    private function actingAsAdmin(): void
    {
        $this->actingAs(User::query()->where('email', 'admin@ucm.ac.id')->firstOrFail());
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Berita Baru FK UCM',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan berita baru dari panel admin.',
            'content' => "Paragraf pertama berita baru.\n\nParagraf kedua berita baru.",
            'published_at' => now()->format('Y-m-d\TH:i'),
        ], $overrides);
    }

    public function test_guest_cannot_access_admin_news_routes(): void
    {
        $news = News::query()->firstOrFail();

        $this->get(route('admin.berita.index'))->assertRedirect(route('login'));
        $this->get(route('admin.berita.create'))->assertRedirect(route('login'));
        $this->post(route('admin.berita.store'), $this->payload())->assertRedirect(route('login'));
        $this->get(route('admin.berita.edit', $news))->assertRedirect(route('login'));
        $this->put(route('admin.berita.update', $news), $this->payload())->assertRedirect(route('login'));
        $this->delete(route('admin.berita.destroy', $news))->assertRedirect(route('login'));
    }

    public function test_admin_can_create_news_with_s3_image_and_see_it_on_public_pages(): void
    {
        $this->actingAsAdmin();

        $this->get(route('admin.berita.index'))
            ->assertOk()
            ->assertSee('Kelola Berita')
            ->assertSee(route('admin.berita.create'));
        $this->get(route('admin.berita.create'))->assertOk()->assertSee('enctype="multipart/form-data"', false);

        $this->post(route('admin.berita.store'), $this->payload([
            'image' => UploadedFile::fake()->image('thumbnail.jpg', 640, 480),
        ]))->assertRedirect(route('admin.berita.index'));

        $created = News::query()->where('slug', 'berita-baru-fk-ucm')->firstOrFail();

        $this->assertStringStartsWith('news/', $created->image);
        Storage::disk('s3')->assertExists($created->image);
        $this->assertSame('https://storage.example.test/ucm-uploads/' . $created->image, $created->image_url);

        $this->get(route('admin.berita.index', ['q' => 'Berita Baru']))
            ->assertOk()
            ->assertSee($created->title)
            ->assertSee($created->image_url);

        $this->get(route('posts.index'))->assertOk()->assertSee($created->image_url);
        $this->get(route('posts.show', $created->slug))
            ->assertOk()
            ->assertSee($created->title)
            ->assertSee($created->image_url);
    }

    public function test_admin_can_edit_news_and_replace_s3_image(): void
    {
        $this->actingAsAdmin();

        $oldImage = 'news/old-image.jpg';
        Storage::disk('s3')->put($oldImage, 'old-content');

        $news = News::query()->create($this->payload([
            'slug' => 'berita-lama-fk-ucm',
            'image' => $oldImage,
        ]));

        $this->get(route('admin.berita.edit', $news))
            ->assertOk()
            ->assertSee('Simpan Perubahan')
            ->assertSee($news->image_url);

        $this->put(route('admin.berita.update', $news), $this->payload([
            'title' => 'Berita Diperbarui FK UCM',
            'image' => UploadedFile::fake()->image('baru.png', 640, 480),
        ]))->assertRedirect(route('admin.berita.index'));

        $news->refresh();

        $this->assertSame('berita-diperbarui-fk-ucm', $news->slug);
        $this->assertNotSame($oldImage, $news->image);
        Storage::disk('s3')->assertExists($news->image);
        Storage::disk('s3')->assertMissing($oldImage);
    }

    public function test_admin_can_delete_news_and_its_s3_image(): void
    {
        $this->actingAsAdmin();

        $image = 'news/hapus.jpg';
        Storage::disk('s3')->put($image, 'content');

        $news = News::query()->create($this->payload([
            'slug' => 'berita-dihapus-fk-ucm',
            'image' => $image,
        ]));

        $this->delete(route('admin.berita.destroy', $news))
            ->assertRedirect(route('admin.berita.index'));

        $this->assertDatabaseMissing('news', ['id' => $news->id]);
        Storage::disk('s3')->assertMissing($image);
    }

    public function test_news_slug_is_unique_and_validation_is_enforced(): void
    {
        $this->actingAsAdmin();

        $this->post(route('admin.berita.store'), $this->payload())
            ->assertRedirect(route('admin.berita.index'));
        $this->post(route('admin.berita.store'), $this->payload())
            ->assertRedirect(route('admin.berita.index'));

        $this->assertDatabaseHas('news', ['slug' => 'berita-baru-fk-ucm']);
        $this->assertDatabaseHas('news', ['slug' => 'berita-baru-fk-ucm-2']);

        $this->post(route('admin.berita.store'), $this->payload([
            'title' => '',
            'image' => 'bukan-gambar.txt',
        ]))->assertSessionHasErrors(['title', 'image']);
    }
}
