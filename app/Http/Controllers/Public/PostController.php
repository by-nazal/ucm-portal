<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $allPosts = $this->posts();

        $filtered = collect($allPosts)
            ->filter(function (array $post) use ($query) {
                if ($query === '') {
                    return true;
                }

                $haystack = mb_strtolower($post['title'] . ' ' . $post['excerpt'] . ' ' . $post['category']);

                return str_contains($haystack, mb_strtolower($query));
            })
            ->values();

        $perPage = 6;
        $page = max(1, (int) $request->query('page', 1));
        $items = $filtered->slice(($page - 1) * $perPage, $perPage)->values();

        $posts = new LengthAwarePaginator(
            $items,
            $filtered->count(),
            $perPage,
            $page,
            ['path' => route('posts.index'), 'query' => ['q' => $query]]
        );

        return view('posts.index', [
            'posts' => $posts,
            'query' => $query,
        ]);
    }

    public function show(string $slug): View
    {
        $post = collect($this->posts())->firstWhere('slug', $slug);

        abort_unless($post, 404);

        $related = collect($this->posts())
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values()
            ->all();

        return view('posts.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function posts(): array
    {
        return [
            [
                'slug' => 'fk-cakra-medika-raih-akreditasi-unggul-lam-ptkes',
                'category' => 'Akademik',
                'date' => '21 Desember 2026',
                'title' => 'FK Cakra Medika Raih Akreditasi Unggul LAM-PTKes',
                'excerpt' => 'Penilaian tertinggi diraih pada aspek kurikulum klinik dan tata kelola mutu pendidikan dokter.',
                'image' => 'images/berita_akreditasi.jpg',
                'author' => 'Humas FK UCM',
                'body' => "Fakultas Kedokteran Universitas Cakra Medika resmi meraih peringkat Akreditasi Unggul dari LAM-PTKes untuk periode 2026–2031. Capaian ini menjadi pengakuan atas konsistensi mutu penyelenggaraan pendidikan, penelitian, dan pengabdian kepada masyarakat.\n\nPenilaian tertinggi diperoleh pada aspek kurikulum klinik terintegrasi, tata kelola mutu, serta ketersediaan sarana pembelajaran seperti laboratorium keterampilan klinis dan rumah sakit pendidikan jejaring. Asesor juga menilai kuatnya budaya keselamatan pasien yang ditanamkan sejak tahap pendidikan sarjana.\n\nDekan FK UCM menyampaikan bahwa capaian ini merupakan hasil kerja bersama seluruh sivitas akademika dan mitra rumah sakit pendidikan. Ke depan, fakultas akan memperkuat riset translasional dan memperluas dampak pengabdian kesehatan di wilayah prioritas.",
            ],
            [
                'slug' => 'tim-riset-biomedis-kembangkan-uji-cepat-infeksi-tropis',
                'category' => 'Penelitian',
                'date' => '17 Desember 2026',
                'title' => 'Tim Riset Biomedis Kembangkan Uji Cepat Infeksi Tropis',
                'excerpt' => 'Inovasi deteksi dini berbasis biomarker ini telah memasuki tahap uji validasi di tiga rumah sakit jejaring.',
                'image' => 'images/berita_riset.jpg',
                'author' => 'Unit Riset & Inovasi',
                'body' => "Tim riset biomedis Fakultas Kedokteran Universitas Cakra Medika mengembangkan prototipe uji cepat untuk deteksi dini infeksi tropis berbasis biomarker. Teknologi ini dirancang agar dapat digunakan di fasilitas layanan primer dengan waktu baca hasil yang lebih singkat.\n\nSaat ini prototipe telah memasuki tahap uji validasi klinis di tiga rumah sakit jejaring. Penelitian ini melibatkan kolaborasi dosen, mahasiswa program magister biomedis, serta klinisi spesialis penyakit tropis.\n\nKetua tim peneliti menjelaskan bahwa inovasi ini diharapkan membantu keputusan klinis lebih cepat, terutama di daerah dengan keterbatasan akses laboratorium rujukan. Hasil penelitian juga disiapkan untuk publikasi pada jurnal internasional bereputasi.",
            ],
            [
                'slug' => 'bakti-kesehatan-gratis-layani-620-warga-pesisir',
                'category' => 'Pengabdian',
                'date' => '12 Desember 2026',
                'title' => 'Bakti Kesehatan Gratis Layani 620 Warga Pesisir',
                'excerpt' => 'Sebanyak 45 dokter muda dan dosen pembimbing klinik melaksanakan skrining hipertensi dan diabetes melitus.',
                'image' => 'images/berita_pengabdian.jpg',
                'author' => 'Tim Pengabdian Masyarakat',
                'body' => "Fakultas Kedokteran Universitas Cakra Medika menyelenggarakan kegiatan bakti kesehatan gratis yang melayani 620 warga di wilayah pesisir. Kegiatan ini berfokus pada skrining hipertensi, diabetes melitus, dan edukasi pola hidup sehat.\n\nSebanyak 45 dokter muda bersama dosen pembimbing klinik diterjunkan untuk memberikan pemeriksaan, konsultasi, serta rujukan bagi warga yang memerlukan penanganan lanjutan. Kegiatan juga diisi dengan demonstrasi cuci tangan pakai sabun dan edukasi gizi keluarga.\n\nProgram ini merupakan bagian dari komitmen fakultas dalam menjalankan tridarma perguruan tinggi, khususnya pengabdian kepada masyarakat berbasis kebutuhan kesehatan lokal.",
            ],
            [
                'slug' => 'jadwal-registrasi-ulang-mahasiswa-profesi-dokter-semester-genap-2026-2027',
                'category' => 'Pengumuman',
                'date' => '23 Desember 2026',
                'title' => 'Jadwal Registrasi Ulang Mahasiswa Profesi Dokter Semester Genap 2026/2027',
                'excerpt' => 'Registrasi ulang berlangsung 5–9 Januari 2027 melalui sistem akademik; mahasiswa wajib melengkapi berkas praktik klinik.',
                'image' => 'images/hero_campus_clean.jpg',
                'author' => 'Bagian Akademik',
                'body' => "Bagian Akademik FK UCM mengumumkan jadwal registrasi ulang mahasiswa Program Profesi Dokter untuk Semester Genap 2026/2027. Registrasi dilakukan secara daring melalui SIAKAD pada tanggal 5–9 Januari 2027.\n\nMahasiswa diwajibkan melengkapi berkas kelayakan praktik klinik, termasuk bukti asuransi dan pemeriksaan kesehatan dasar, sebelum mengikuti rotasi stase. Verifikasi berkas dilakukan oleh koordinator program studi masing-masing.\n\nInformasi lebih lanjut dapat menghubungi Bagian Akademik FK UCM pada jam kerja atau melalui email resmi fakultas.",
            ],
            [
                'slug' => 'pembukaan-pengajuan-beasiswa-riset-mahasiswa-s1-dan-magister-biomedis',
                'category' => 'Pengumuman',
                'date' => '19 Desember 2026',
                'title' => 'Pembukaan Pengajuan Beasiswa Riset Mahasiswa S1 & Magister Biomedis',
                'excerpt' => 'Pendaftaran beasiswa riset dibuka hingga 20 Januari 2027 untuk proposal bidang biomedis dan kesehatan tropis.',
                'image' => 'images/berita_riset.jpg',
                'author' => 'Unit Riset & Inovasi',
                'body' => "Fakultas Kedokteran Universitas Cakra Medika membuka pengajuan beasiswa riset bagi mahasiswa S1 Kedokteran dan Magister Ilmu Biomedis. Beasiswa ini mendukung proposal riset di bidang biomedis, kesehatan tropis, dan pendidikan kedokteran.\n\nPendaftaran dibuka hingga 20 Januari 2027. Proposal akan diseleksi berdasarkan orisinalitas, kelayakan metode, dan potensi dampak. Penerima beasiswa akan mendapatkan pendampingan dosen peneliti serta akses fasilitas laboratorium.\n\nPanduan pengajuan dan format proposal dapat diunduh melalui portal akademik fakultas.",
            ],
            [
                'slug' => 'pengumuman-hasil-uji-kompetensi-mahasiswa-program-profesi-dokter',
                'category' => 'Pengumuman',
                'date' => '14 Desember 2026',
                'title' => 'Pengumuman Hasil Uji Kompetensi Mahasiswa Program Profesi Dokter',
                'excerpt' => 'Hasil uji kompetensi periode Desember 2026 dapat dilihat melalui portal akademik; yudisium dijadwalkan pekan berikutnya.',
                'image' => 'images/fasilitas_osce.jpg',
                'author' => 'Program Studi Profesi Dokter',
                'body' => "Program Studi Profesi Dokter FK UCM mengumumkan hasil uji kompetensi mahasiswa periode Desember 2026. Peserta dapat melihat hasil melalui portal akademik dengan menggunakan akun masing-masing.\n\nMahasiswa yang dinyatakan lulus diwajibkan mengikuti pembekalan yudisium yang dijadwalkan pada pekan berikutnya. Informasi terkait kelengkapan berkas yudisium akan disampaikan melalui koordinator angkatan.\n\nFakultas mengucapkan selamat kepada seluruh mahasiswa yang telah menyelesaikan tahap uji kompetensi dengan baik.",
            ],
        ];
    }
}
