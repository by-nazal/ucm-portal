<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\WebinarRegistrationRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WebinarController extends Controller
{
    public function index(Request $request): View
    {
        $webinars = $this->webinars();
        $status = (string) $request->query('status', 'semua');
        $q = trim((string) $request->query('q', ''));

        $filtered = collect($webinars)->filter(function (array $webinar) use ($status, $q) {
            $matchStatus = $status === 'semua' || $webinar['status'] === $status;
            $haystack = mb_strtolower($webinar['title'] . ' ' . $webinar['speaker'] . ' ' . $webinar['excerpt']);
            $matchQ = $q === '' || str_contains($haystack, mb_strtolower($q));

            return $matchStatus && $matchQ;
        })->values()->all();

        $counts = [
            'semua' => count($webinars),
            'dibuka' => collect($webinars)->where('status', 'dibuka')->count(),
            'penuh' => collect($webinars)->where('status', 'penuh')->count(),
            'selesai' => collect($webinars)->where('status', 'selesai')->count(),
        ];

        return view('webinars.index', [
            'webinars' => $filtered,
            'counts' => $counts,
            'activeStatus' => $status,
            'q' => $q,
        ]);
    }

    public function show(string $slug): View
    {
        $webinar = collect($this->webinars())->firstWhere('slug', $slug);
        abort_unless($webinar, 404);

        return view('webinars.show', [
            'webinar' => $webinar,
        ]);
    }

    public function register(WebinarRegistrationRequest $request, string $slug): RedirectResponse
    {
        $webinar = collect($this->webinars())->firstWhere('slug', $slug);
        abort_unless($webinar, 404);

        if ($webinar['status'] === 'selesai') {
            return back()->with('registration_error', 'Pendaftaran telah ditutup karena webinar sudah selesai.');
        }

        // Belum ada migration/tabel registrations: simpan sebagai simulasi sukses.
        $request->session()->flash('registration_success', 'Pendaftaran berhasil dicatat. Silakan periksa email Anda untuk informasi selanjutnya.');

        return back();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function webinars(): array
    {
        return [
            [
                'slug' => 'simposium-nasional-kardiologi-klinis',
                'status' => 'dibuka',
                'status_label' => 'Dibuka',
                'skp' => '4 SKP Kemenkes',
                'quota_text' => 'Sisa 28 dari 200 kursi',
                'title' => 'Simposium Nasional Kardiologi Klinis: Tata Laksana Sindrom Koroner Akut',
                'excerpt' => 'Pembaruan algoritma triase nyeri dada, terapi reperfusi dini, dan pencegahan sekunder berbasis panduan klinis terbaru.',
                'date' => 'Sabtu, 16 Januari 2027',
                'date_short' => '16 Jan 2027',
                'time' => '09.00 – 12.30 WIB',
                'location' => 'Zoom Webinar Resmi',
                'speaker' => 'Prof. dr. Budi Santoso, Sp.JP(K)',
                'image' => 'images/fasilitas_osce.jpg',
                'image_alt' => 'Simulasi penanganan kegawatdaruratan kardiovaskular di FK Universitas Cakra Medika',
                'description' => [
                    'Simposium ilmiah ini membahas pembaruan tata laksana kegawatdaruratan kardiovaskular berbasis bukti klinis terkini, mulai dari interpretasi EKG 12-sadapan di instalasi gawat darurat hingga strategi rujukan reperfusi pada sindrom koroner akut.',
                    'Kegiatan terbuka bagi dokter umum, dokter residen, perawat kegawatdaruratan, serta mahasiswa program profesi dokter di seluruh Indonesia.',
                ],
                'speakers' => [
                    ['name' => 'Prof. dr. Budi Santoso, Sp.JP(K)', 'role' => 'Guru Besar Kardiologi FK Universitas Cakra Medika'],
                    ['name' => 'dr. Ardiansyah Putra, Sp.EM', 'role' => 'Kepala Instalasi Gawat Darurat RS Pendidikan Utama'],
                ],
                'agenda' => [
                    ['time' => '09.00 – 09.20 WIB', 'activity' => 'Pembukaan oleh Dekan FK Universitas Cakra Medika'],
                    ['time' => '09.20 – 10.45 WIB', 'activity' => 'Sesi 1: Algoritma Triase & Reperfusi Sindrom Koroner Akut'],
                    ['time' => '10.45 – 12.00 WIB', 'activity' => 'Sesi 2: Studi Kasus EKG Gawat Darurat & Diskusi Interaktif'],
                    ['time' => '12.00 – 12.30 WIB', 'activity' => 'Evaluasi Post-Test & Pengisian Presensi E-Sertifikat'],
                ],
            ],
            [
                'slug' => 'kuliah-pakar-imunologi-tropis-dbd',
                'status' => 'dibuka',
                'status_label' => 'Dibuka',
                'skp' => '2 SKP Kemenkes',
                'quota_text' => 'Sisa 64 dari 150 kursi',
                'title' => 'Kuliah Pakar Imunologi Tropis: Pendekatan Diagnostik Demam Berdarah',
                'excerpt' => 'Evaluasi biomarker fase awal dan pemantauan kebocoran plasma pada pasien anak dan dewasa di layanan primer.',
                'date' => 'Rabu, 27 Januari 2027',
                'date_short' => '27 Jan 2027',
                'time' => '13.00 – 15.00 WIB',
                'location' => 'Zoom Webinar Resmi',
                'speaker' => 'Dr. dr. Ratna Dewi, Sp.PD-KPTI',
                'image' => 'images/berita_riset.jpg',
                'image_alt' => 'Peneliti biomedis memeriksa sampel di laboratorium',
                'description' => [
                    'Kuliah pakar ini membahas pendekatan diagnostik demam berdarah dengue pada fase awal, termasuk pemanfaatan biomarker dan pemantauan tanda kebocoran plasma pada pasien anak dan dewasa.',
                    'Materi ditujukan bagi dokter layanan primer, residen, dan mahasiswa profesi yang menangani kasus infeksi tropis.',
                ],
                'speakers' => [
                    ['name' => 'Dr. dr. Ratna Dewi, Sp.PD-KPTI', 'role' => 'Spesialis Penyakit Dalam Konsultan Penyakit Tropik & Infeksi'],
                ],
                'agenda' => [
                    ['time' => '13.00 – 13.10 WIB', 'activity' => 'Pembukaan dan pengantar moderator'],
                    ['time' => '13.10 – 14.20 WIB', 'activity' => 'Kuliah pakar: Diagnostik DBD berbasis biomarker'],
                    ['time' => '14.20 – 15.00 WIB', 'activity' => 'Diskusi kasus dan tanya jawab'],
                ],
            ],
            [
                'slug' => 'lokakarya-penulisan-artikel-ilmiah-jurnal-medis',
                'status' => 'penuh',
                'status_label' => 'Penuh',
                'skp' => '3 SKP Kemenkes',
                'quota_text' => 'Kuota penuh (120 / 120 kursi)',
                'title' => 'Lokakarya Penulisan Artikel Ilmiah & Publikasi Jurnal Medis Q1',
                'excerpt' => 'Strategi penyusunan manuskrip uji klinis, etika publikasi, dan teknik menjawab tinjauan mitra bestari internasional.',
                'date' => 'Sabtu, 6 Februari 2027',
                'date_short' => '6 Feb 2027',
                'time' => '08.30 – 12.00 WIB',
                'location' => 'Zoom Webinar Resmi',
                'speaker' => 'Prof. Dr. Hendra Gunawan, Ph.D.',
                'image' => 'images/fasilitas_perpustakaan.jpg',
                'image_alt' => 'Perpustakaan kedokteran terpadu',
                'description' => [
                    'Lokakarya ini membantu peserta menyusun manuskrip riset klinis yang siap kirim ke jurnal medis bereputasi, termasuk strategi memilih jurnal dan etika publikasi.',
                    'Sesi mencakup praktik membedah struktur artikel dan simulasi merespons komentar reviewer.',
                ],
                'speakers' => [
                    ['name' => 'Prof. Dr. Hendra Gunawan, Ph.D.', 'role' => 'Editor & Peneliti Biomedis FK Universitas Cakra Medika'],
                ],
                'agenda' => [
                    ['time' => '08.30 – 10.00 WIB', 'activity' => 'Sesi 1: Menyusun manuskrip uji klinis'],
                    ['time' => '10.00 – 12.00 WIB', 'activity' => 'Sesi 2: Etika publikasi & respons reviewer'],
                ],
            ],
            [
                'slug' => 'webinar-kesehatan-jiwa-remaja-burnout-akademik',
                'status' => 'selesai',
                'status_label' => 'Selesai',
                'skp' => '2 SKP Kemenkes',
                'quota_text' => 'Terlaksana · 185 Peserta',
                'title' => 'Webinar Kesehatan Jiwa Remaja & Deteksi Dini Burnout Akademik',
                'excerpt' => 'Materi rekaman dan salindia presentasi tersedia untuk peserta terdaftar melalui portal akademik.',
                'date' => 'Sabtu, 12 Desember 2026',
                'date_short' => '12 Des 2026',
                'time' => '09.00 – 11.30 WIB',
                'location' => 'Zoom Webinar Resmi',
                'speaker' => 'dr. Maya Kartika, Sp.KJ',
                'image' => 'images/hero_campus_clean.jpg',
                'image_alt' => 'Kampus Fakultas Kedokteran Universitas Cakra Medika',
                'description' => [
                    'Webinar ini membahas deteksi dini burnout akademik dan strategi promosi kesehatan jiwa pada remaja dan mahasiswa kedokteran.',
                    'Sesi telah terlaksana dan materi tersedia bagi peserta terdaftar.',
                ],
                'speakers' => [
                    ['name' => 'dr. Maya Kartika, Sp.KJ', 'role' => 'Psikiater & Dosen FK Universitas Cakra Medika'],
                ],
                'agenda' => [
                    ['time' => '09.00 – 10.30 WIB', 'activity' => 'Pemaparan materi utama'],
                    ['time' => '10.30 – 11.30 WIB', 'activity' => 'Diskusi dan tanya jawab'],
                ],
            ],
        ];
    }
}
