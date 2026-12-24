<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'FK Cakra Medika Raih Akreditasi Unggul LAM-PTKes',
                'slug' => 'fk-cakra-medika-raih-akreditasi-unggul-lam-ptkes',
                'category' => 'Akademik',
                'excerpt' => 'Penilaian tertinggi diraih pada aspek kurikulum klinik dan tata kelola mutu pendidikan dokter.',
                'image' => 'images/berita_akreditasi.jpg',
                'published_at' => '2026-12-21 09:00:00',
                'content' => "Fakultas Kedokteran Universitas Cakra Medika resmi meraih peringkat Akreditasi Unggul dari LAM-PTKes untuk periode 2026–2031. Capaian ini menjadi pengakuan atas konsistensi mutu penyelenggaraan pendidikan, penelitian, dan pengabdian kepada masyarakat.\n\nPenilaian tertinggi diperoleh pada aspek kurikulum klinik terintegrasi, tata kelola mutu, serta ketersediaan sarana pembelajaran seperti laboratorium keterampilan klinis dan rumah sakit pendidikan jejaring. Asesor juga menilai kuatnya budaya keselamatan pasien yang ditanamkan sejak tahap pendidikan sarjana.\n\nDekan FK UCM menyampaikan bahwa capaian ini merupakan hasil kerja bersama seluruh sivitas akademika dan mitra rumah sakit pendidikan. Ke depan, fakultas akan memperkuat riset translasional dan memperluas dampak pengabdian kesehatan di wilayah prioritas.",
            ],
            [
                'title' => 'Tim Riset Biomedis Kembangkan Uji Cepat Infeksi Tropis',
                'slug' => 'tim-riset-biomedis-kembangkan-uji-cepat-infeksi-tropis',
                'category' => 'Penelitian',
                'excerpt' => 'Inovasi deteksi dini berbasis biomarker ini telah memasuki tahap uji validasi di tiga rumah sakit jejaring.',
                'image' => 'images/berita_riset.jpg',
                'published_at' => '2026-12-17 10:00:00',
                'content' => "Tim riset biomedis Fakultas Kedokteran Universitas Cakra Medika mengembangkan prototipe uji cepat untuk deteksi dini infeksi tropis berbasis biomarker. Teknologi ini dirancang agar dapat digunakan di fasilitas layanan primer dengan waktu baca hasil yang lebih singkat.\n\nSaat ini prototipe telah memasuki tahap uji validasi klinis di tiga rumah sakit jejaring. Penelitian ini melibatkan kolaborasi dosen, mahasiswa program magister biomedis, serta klinisi spesialis penyakit tropis.\n\nKetua tim peneliti menjelaskan bahwa inovasi ini diharapkan membantu keputusan klinis lebih cepat, terutama di daerah dengan keterbatasan akses laboratorium rujukan. Hasil penelitian juga disiapkan untuk publikasi pada jurnal internasional bereputasi.",
            ],
            [
                'title' => 'Bakti Kesehatan Gratis Layani 620 Warga Pesisir',
                'slug' => 'bakti-kesehatan-gratis-layani-620-warga-pesisir',
                'category' => 'Pengabdian',
                'excerpt' => 'Sebanyak 45 dokter muda dan dosen pembimbing klinik melaksanakan skrining hipertensi dan diabetes melitus.',
                'image' => 'images/berita_pengabdian.jpg',
                'published_at' => '2026-12-12 08:30:00',
                'content' => "Fakultas Kedokteran Universitas Cakra Medika menyelenggarakan kegiatan bakti kesehatan gratis yang melayani 620 warga di wilayah pesisir. Kegiatan ini berfokus pada skrining hipertensi, diabetes melitus, dan edukasi pola hidup sehat.\n\nSebanyak 45 dokter muda bersama dosen pembimbing klinik diterjunkan untuk memberikan pemeriksaan, konsultasi, serta rujukan bagi warga yang memerlukan penanganan lanjutan. Kegiatan juga diisi dengan demonstrasi cuci tangan pakai sabun dan edukasi gizi keluarga.\n\nProgram ini merupakan bagian dari komitmen fakultas dalam menjalankan tridarma perguruan tinggi, khususnya pengabdian kepada masyarakat berbasis kebutuhan kesehatan lokal.",
            ],
            [
                'title' => 'Jadwal Registrasi Ulang Mahasiswa Profesi Dokter Semester Genap 2026/2027',
                'slug' => 'jadwal-registrasi-ulang-mahasiswa-profesi-dokter-semester-genap-2026-2027',
                'category' => 'Pengumuman',
                'excerpt' => 'Registrasi ulang berlangsung 5–9 Januari 2027 melalui sistem akademik; mahasiswa wajib melengkapi berkas praktik klinik.',
                'image' => 'images/hero_campus_clean.jpg',
                'published_at' => '2026-12-23 09:00:00',
                'content' => "Bagian Akademik FK UCM mengumumkan jadwal registrasi ulang mahasiswa Program Profesi Dokter untuk Semester Genap 2026/2027. Registrasi dilakukan secara daring melalui SIAKAD pada tanggal 5–9 Januari 2027.\n\nMahasiswa diwajibkan melengkapi berkas kelayakan praktik klinik, termasuk bukti asuransi dan pemeriksaan kesehatan dasar, sebelum mengikuti rotasi stase. Verifikasi berkas dilakukan oleh koordinator program studi masing-masing.\n\nInformasi lebih lanjut dapat menghubungi Bagian Akademik FK UCM pada jam kerja atau melalui email resmi fakultas.",
            ],
            [
                'title' => 'Pembukaan Pengajuan Beasiswa Riset Mahasiswa S1 & Magister Biomedis',
                'slug' => 'pembukaan-pengajuan-beasiswa-riset-mahasiswa-s1-dan-magister-biomedis',
                'category' => 'Pengumuman',
                'excerpt' => 'Pendaftaran beasiswa riset dibuka hingga 20 Januari 2027 untuk proposal bidang biomedis dan kesehatan tropis.',
                'image' => 'images/berita_riset.jpg',
                'published_at' => '2026-12-19 11:00:00',
                'content' => "Fakultas Kedokteran Universitas Cakra Medika membuka pengajuan beasiswa riset bagi mahasiswa S1 Kedokteran dan Magister Ilmu Biomedis. Beasiswa ini mendukung proposal riset di bidang biomedis, kesehatan tropis, dan pendidikan kedokteran.\n\nPendaftaran dibuka hingga 20 Januari 2027. Proposal akan diseleksi berdasarkan orisinalitas, kelayakan metode, dan potensi dampak. Penerima beasiswa akan mendapatkan pendampingan dosen peneliti serta akses fasilitas laboratorium.\n\nPanduan pengajuan dan format proposal dapat diunduh melalui portal akademik fakultas.",
            ],
            [
                'title' => 'Pengumuman Hasil Uji Kompetensi Mahasiswa Program Profesi Dokter',
                'slug' => 'pengumuman-hasil-uji-kompetensi-mahasiswa-program-profesi-dokter',
                'category' => 'Pengumuman',
                'excerpt' => 'Hasil uji kompetensi periode Desember 2026 dapat dilihat melalui portal akademik; yudisium dijadwalkan pekan berikutnya.',
                'image' => 'images/fasilitas_osce.jpg',
                'published_at' => '2026-12-14 13:00:00',
                'content' => "Program Studi Profesi Dokter FK UCM mengumumkan hasil uji kompetensi mahasiswa periode Desember 2026. Peserta dapat melihat hasil melalui portal akademik dengan menggunakan akun masing-masing.\n\nMahasiswa yang dinyatakan lulus diwajibkan mengikuti pembekalan yudisium yang dijadwalkan pada pekan berikutnya. Informasi terkait kelengkapan berkas yudisium akan disampaikan melalui koordinator angkatan.\n\nFakultas mengucapkan selamat kepada seluruh mahasiswa yang telah menyelesaikan tahap uji kompetensi dengan baik.",
            ],
        ];

        foreach ($items as $item) {
            News::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
