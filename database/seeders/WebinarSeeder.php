<?php

namespace Database\Seeders;

use App\Models\Webinar;
use Illuminate\Database\Seeder;

class WebinarSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Simposium Nasional Kardiologi Klinis: Tata Laksana Sindrom Koroner Akut',
                'slug' => 'simposium-nasional-kardiologi-klinis',
                'description' => "Simposium ilmiah ini membahas pembaruan tata laksana kegawatdaruratan kardiovaskular berbasis bukti klinis terkini, mulai dari interpretasi EKG 12-sadapan di instalasi gawat darurat hingga strategi rujukan reperfusi pada sindrom koroner akut.\n\nKegiatan terbuka bagi dokter umum, dokter residen, perawat kegawatdaruratan, serta mahasiswa program profesi dokter di seluruh Indonesia.",
                'speaker' => 'Prof. dr. Budi Santoso, Sp.JP(K)',
                'date' => '2027-01-16',
                'time' => '09.00 – 12.30 WIB',
                'location' => 'Zoom Webinar Resmi',
                'skp' => '4 SKP Kemenkes',
                'quota' => 200,
                'registered_count' => 172,
                'status' => 'dibuka',
            ],
            [
                'title' => 'Kuliah Pakar Imunologi Tropis: Pendekatan Diagnostik Demam Berdarah',
                'slug' => 'kuliah-pakar-imunologi-tropis-dbd',
                'description' => "Kuliah pakar ini membahas pendekatan diagnostik demam berdarah dengue pada fase awal, termasuk pemanfaatan biomarker dan pemantauan tanda kebocoran plasma pada pasien anak dan dewasa.\n\nMateri ditujukan bagi dokter layanan primer, residen, dan mahasiswa profesi yang menangani kasus infeksi tropis.",
                'speaker' => 'Dr. dr. Ratna Dewi, Sp.PD-KPTI',
                'date' => '2027-01-27',
                'time' => '13.00 – 15.00 WIB',
                'location' => 'Zoom Webinar Resmi',
                'skp' => '2 SKP Kemenkes',
                'quota' => 150,
                'registered_count' => 86,
                'status' => 'dibuka',
            ],
            [
                'title' => 'Lokakarya Penulisan Artikel Ilmiah & Publikasi Jurnal Medis Q1',
                'slug' => 'lokakarya-penulisan-artikel-ilmiah-jurnal-medis',
                'description' => "Lokakarya ini membantu peserta menyusun manuskrip riset klinis yang siap kirim ke jurnal medis bereputasi, termasuk strategi memilih jurnal dan etika publikasi.\n\nSesi mencakup praktik membedah struktur artikel dan simulasi merespons komentar reviewer.",
                'speaker' => 'Prof. Dr. Hendra Gunawan, Ph.D.',
                'date' => '2027-02-06',
                'time' => '08.30 – 12.00 WIB',
                'location' => 'Zoom Webinar Resmi',
                'skp' => '3 SKP Kemenkes',
                'quota' => 120,
                'registered_count' => 120,
                'status' => 'penuh',
            ],
            [
                'title' => 'Webinar Kesehatan Jiwa Remaja & Deteksi Dini Burnout Akademik',
                'slug' => 'webinar-kesehatan-jiwa-remaja-burnout-akademik',
                'description' => "Webinar ini membahas deteksi dini burnout akademik dan strategi promosi kesehatan jiwa pada remaja dan mahasiswa kedokteran.\n\nSesi telah terlaksana dan materi tersedia bagi peserta terdaftar.",
                'speaker' => 'dr. Maya Kartika, Sp.KJ',
                'date' => '2026-12-12',
                'time' => '09.00 – 11.30 WIB',
                'location' => 'Zoom Webinar Resmi',
                'skp' => '2 SKP Kemenkes',
                'quota' => 200,
                'registered_count' => 185,
                'status' => 'selesai',
            ],
        ];

        foreach ($items as $item) {
            $webinar = Webinar::updateOrCreate(['slug' => $item['slug']], $item);

            if ($webinar->registrations()->count() < $webinar->registered_count) {
                $this->seedRegistrations($webinar, $webinar->registered_count - $webinar->registrations()->count());
            }
        }
    }

    private function seedRegistrations(Webinar $webinar, int $count): void
    {
        $names = [
            'dr. Anisa Kusuma, M.Kes',
            'dr. Rizky Pratama',
            'dr. Nadia Larasati',
            'Bagas Pratama, S.Ked',
            'dr. Suryo Wibowo, Sp.B',
            'dr. Dewi Anggraini',
            'dr. Fajar Nugroho, Sp.EM',
            'dr. Putri Maharani',
        ];
        $institutions = [
            'RS Pendidikan Utama UCM',
            'RSUD Kabupaten Sleman',
            'Puskesmas Gamping',
            'FK Universitas Cakra Medika',
            'Klinik Pratama Medika',
        ];

        $offset = $webinar->registrations()->count();
        $now = now();

        for ($start = 0; $start < $count; $start += 100) {
            $rows = [];

            for ($i = $start; $i < min($start + 100, $count); $i++) {
                $index = $offset + $i + 1;
                $name = $names[$i % count($names)];
                $rows[] = [
                    'webinar_id' => $webinar->id,
                    'name' => $name,
                    'email' => 'peserta' . $webinar->id . '-' . $index . '@cakramedika.ac.id',
                    'phone' => '0812' . str_pad((string) (10000000 + $index), 8, '0', STR_PAD_LEFT),
                    'institution' => $institutions[$i % count($institutions)],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            $webinar->registrations()->createMany($rows);
        }
    }
}
