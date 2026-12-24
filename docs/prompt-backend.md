Baca AGENTS.md dan docs/PRD.md.
Tugas: bangun BACKEND Portal Fakultas Kedokteran Universitas Cakra Medika menggunakan Laravel.
- Buat migration dan model untuk tabel: users, news, webinars, dan webinar_registrations.
- Buat seeder: AdminSeeder (akun admin praktikum), NewsSeeder (data awal berita & pengumuman), dan WebinarSeeder (data jadwal webinar beserta pendaftar).
- Hubungkan halaman publik (beranda, berita, kalender webinar, detail webinar) agar menampilkan data dinamis dari database.
- Buat proses simpan pendaftaran webinar lengkap dengan validasi input dan pembaruan sisa kuota.
- Buat autentikasi login dan logout admin dengan proteksi middleware agar halaman /admin/* tidak bisa diakses tanpa login.
- Buat Dashboard Admin dengan sidebar navigasi yang menampilkan ringkasan statistik (jumlah berita, webinar, dan peserta), tabel pendaftar webinar terakhir, serta halaman Daftar Peserta Webinar dengan fitur pencarian dan filter.
- Buat feature test (PortalBackendTest) untuk menguji redirect guest, login/logout admin, validasi kredensial, penampilan data publik, penyimpanan & validasi pendaftaran webinar, serta ringkasan dashboard.
Setelah selesai, jalankan php artisan migrate:fresh --seed dan php artisan test untuk memastikan seluruh pengujian lulus.