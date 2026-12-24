<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Webinar;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $heroSlides = [
            [
                'badge' => 'Terakreditasi Unggul LAM-PTKes',
                'title' => 'Mencetak Dokter Unggul, Humanis, dan Berbasis Riset',
                'description' => 'Fakultas Kedokteran Universitas Cakra Medika memadukan kurikulum klinis modern, simulasi medis terpadu, dan rumah sakit pendidikan berstandar nasional.',
                'image' => 'images/hero_campus_clean.jpg',
                'image_alt' => 'Gedung kampus modern Fakultas Kedokteran Universitas Cakra Medika',
                'primary' => ['label' => 'Jelajahi Program Studi', 'url' => '#program-studi'],
                'secondary' => ['label' => 'Jadwal Webinar', 'url' => route('webinars.index'), 'icon' => 'calendar_month'],
            ],
            [
                'badge' => 'Capaian Institusi 2026',
                'title' => 'Raih Peringkat Akreditasi Unggul Periode 2026–2031',
                'description' => 'Program Studi Sarjana Kedokteran dan Profesi Dokter kembali meraih predikat tertinggi atas mutu pembelajaran dan riset klinis.',
                'image' => 'images/berita_akreditasi.jpg',
                'image_alt' => 'Pimpinan fakultas dalam acara pengukuhan akreditasi unggul',
                'primary' => ['label' => 'Baca Berita Lengkap', 'url' => route('posts.index')],
                'secondary' => null,
            ],
            [
                'badge' => 'Agenda Ilmiah',
                'title' => 'Simposium Nasional Kardiologi Klinis 2027',
                'description' => 'Terbuka bagi dokter umum, residen, dan mahasiswa kedokteran dengan e-sertifikat ber-SKP Kementerian Kesehatan.',
                'image' => 'images/fasilitas_osce.jpg',
                'image_alt' => 'Laboratorium keterampilan klinis OSCE modern',
                'primary' => ['label' => 'Daftar Webinar', 'url' => route('webinars.index')],
                'secondary' => null,
            ],
        ];

        $dean = [
            'name' => 'Prof. Dr. dr. Hendrawan Wijaya, Sp.PD-KGH, Ph.D.',
            'title' => 'Dekan Fakultas Kedokteran Universitas Cakra Medika',
            'image' => 'images/dekan_portrait.jpg',
            'image_alt' => 'Prof. Dr. dr. Hendrawan Wijaya, Sp.PD-KGH, Dekan Fakultas Kedokteran Universitas Cakra Medika',
            'greeting' => 'Selamat datang di portal resmi Fakultas Kedokteran Universitas Cakra Medika. Kami berkomitmen menyelenggarakan pendidikan kedokteran berbasis bukti ilmiah, etika profesi yang kokoh, serta pengabdian langsung kepada masyarakat.',
            'message' => 'Melalui integrasi laboratorium keterampilan klinis, riset translasional, dan jejaring rumah sakit pendidikan, lulusan kami dipersiapkan untuk menjadi tenaga medis yang adaptif di era transformasi layanan kesehatan.',
            'stats' => [
                ['value' => '98,4%', 'label' => 'Kelulusan UKMPPD'],
                ['value' => '1.450+', 'label' => 'Mahasiswa Aktif'],
                ['value' => '18', 'label' => 'RS Jejaring Pendidikan'],
            ],
        ];

        $latestPosts = News::query()
            ->where('category', '!=', 'Pengumuman')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(3)
            ->get();

        $announcements = News::query()
            ->where('category', 'Pengumuman')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(3)
            ->get()
            ->map(fn (News $item): array => [
                'badge' => $item->category,
                'badge_style' => 'neutral',
                'date' => $item->date_short,
                'title' => $item->title,
                'url' => route('posts.show', $item->slug),
            ]);

        $openWebinar = Webinar::query()
            ->where('status', 'dibuka')
            ->orderBy('date')
            ->first();

        if ($openWebinar) {
            $announcements->splice(1, 0, [[
                'badge' => 'Webinar Dibuka',
                'badge_style' => 'success',
                'date' => $openWebinar->date_short,
                'title' => $openWebinar->title . ' (' . $openWebinar->skp . ') — Daftar Peserta',
                'url' => route('webinars.show', $openWebinar->slug),
            ]]);
        }

        $visionMission = [
            'vision' => 'Menjadi fakultas kedokteran unggul yang menghasilkan dokter humanis, kompeten, dan berdaya saing global berbasis riset serta pengabdian kepada masyarakat pada tahun 2035.',
            'missions' => [
                'Menyelenggarakan pendidikan kedokteran yang bermutu, beretika, dan berorientasi pada kebutuhan kesehatan masyarakat.',
                'Mengembangkan riset biomedis dan klinis yang inovatif serta bermanfaat bagi kemajuan ilmu kedokteran.',
                'Melaksanakan pengabdian kepada masyarakat berbasis bukti ilmiah untuk meningkatkan derajat kesehatan.',
                'Membangun jejaring kolaborasi dengan rumah sakit pendidikan, institusi riset, dan mitra nasional maupun internasional.',
            ],
        ];

        $studyPrograms = [
            [
                'icon' => 'school',
                'accreditation' => 'Akreditasi Unggul',
                'name' => 'Sarjana Kedokteran (S.Ked)',
                'description' => 'Program pendidikan akademik 7 semester dengan pendekatan Problem-Based Learning (PBL) dan blok sistem organ terintegrasi.',
                'meta' => '146 SKS · 3,5 Tahun',
            ],
            [
                'icon' => 'stethoscope',
                'accreditation' => 'Akreditasi Unggul',
                'name' => 'Pendidikan Profesi Dokter (dr.)',
                'description' => 'Kepaniteraan klinik selama 4 semester di RS Pendidikan Utama dan jejaring puskesmas dengan bimbingan dokter spesialis.',
                'meta' => '44 SKS · 2 Tahun',
            ],
            [
                'icon' => 'biotech',
                'accreditation' => 'Akreditasi Baik Sekali',
                'name' => 'Magister Ilmu Biomedis (M.Biomed)',
                'description' => 'Program pascasarjana riset biologi molekuler, imunologi, dan farmakologi klinis bagi dokter dan ilmuwan hayati.',
                'meta' => '42 SKS · 2 Tahun',
            ],
        ];

        $facilities = [
            [
                'image' => 'images/fasilitas_osce.jpg',
                'alt' => 'Laboratorium Keterampilan Klinis OSCE Fakultas Kedokteran',
                'name' => 'Laboratorium Keterampilan Klinis (OSCE)',
                'description' => '24 ruang simulasi pemeriksaan pasien terstandar dengan manekin fidelitas tinggi dan sistem rekaman evaluasi langsung.',
            ],
            [
                'image' => 'images/fasilitas_perpustakaan.jpg',
                'alt' => 'Perpustakaan Kedokteran Terpadu dengan ruang baca modern',
                'name' => 'Perpustakaan Kedokteran Terpadu',
                'description' => 'Akses penuh ke basis data jurnal medis internasional, ruang diskusi kelompok PBL, serta koleksi anatomi digital 3D.',
            ],
            [
                'image' => 'images/fasilitas_rs_pendidikan.jpg',
                'alt' => 'Gedung Rumah Sakit Pendidikan Utama Universitas Cakra Medika',
                'name' => 'Rumah Sakit Pendidikan Utama',
                'description' => 'Rumah sakit tipe B terakreditasi paripurna dengan 14 departemen spesialistik sebagai wahana rotasi klinik dokter muda.',
            ],
        ];

        $testimonials = [
            [
                'quote' => '“Latihan OSCE yang intensif dan pendampingan dosen klinik sejak semester awal membuat transisi saya saat menjalani koas di rumah sakit terasa jauh lebih siap.”',
                'name' => 'dr. Nadia Larasati',
                'role' => 'Alumni Profesi Dokter 2025 · Dokter IGD RSUD',
            ],
            [
                'quote' => '“Fasilitas laboratorium biomolekuler dan dukungan hibah riset fakultas memungkinkan mahasiswa S1 terlibat langsung dalam publikasi ilmiah bereputasi.”',
                'name' => 'Bagas Pratama, S.Ked',
                'role' => 'Mahasiswa Program Profesi Dokter Angkatan 2024',
            ],
            [
                'quote' => '“Lulusan FK Universitas Cakra Medika dikenal memiliki etika komunikasi pasien yang baik serta ketelitian diagnostik yang konsisten di layanan primer.”',
                'name' => 'dr. Suryo Wibowo, Sp.B',
                'role' => 'Kepala Komite Medik RS Pendidikan Jejaring',
            ],
        ];

        return view('home', compact(
            'heroSlides',
            'dean',
            'latestPosts',
            'announcements',
            'visionMission',
            'studyPrograms',
            'facilities',
            'testimonials'
        ));
    }
}
