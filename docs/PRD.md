# PRD Portal Institusi Fakultas Kedokteran — Universitas Cakra Medika

## 1. Latar belakang dan tujuan
Portal profil resmi **Fakultas Kedokteran Universitas Cakra Medika (FK UCM)** sebagai pusat informasi akademik, berita, pengumuman, fasilitas laboratorium/kampus, serta layanan pendaftaran webinar kedokteran yang seluruh kontennya dikelola secara dinamis melalui panel admin.

- **Nama Institusi:** Fakultas Kedokteran, Universitas Cakra Medika (UCM)
- **Domain Dummy:** `fk.cakramedika.ac.id`
- **Arah Visual:** Bersih, ilmiah, modern, dan terpercaya (latar putih bersih, aksen biru medis/teal, sentuhan navy/abu-abu gelap).

## 2. Pengguna
- **Pengunjung:** calon mahasiswa, mahasiswa, dosen, tenaga medis, orang tua, dan mitra (melihat informasi portal FK UCM dan mendaftar webinar kedokteran).
- **Editor:** mengelola berita, pengumuman, serta data webinar dan melihat daftar pendaftar webinar.
- **Admin:** mengelola seluruh konten portal, modul webinar, tautan sistem informasi, dan manajemen pengguna (termasuk editor).

## 3. Fitur publik
- **Beranda:** navbar, hero slider, sambutan Dekan FK UCM, berita terbaru, pengumuman, program studi, fasilitas, testimoni, dan footer berisi tautan sistem informasi.
- **Profil:** halaman visi-misi dan sejarah singkat Fakultas Kedokteran Universitas Cakra Medika.
- **Program Studi & Fasilitas:** daftar program studi (S1 Kedokteran, Profesi Dokter, dll.) serta fasilitas kampus/laboratorium kedokteran.
- **Berita & Pengumuman:** daftar dengan paginasi, pencarian, dan halaman detail menggunakan slug unik.
- **Modul Khusus (Kalender Webinar):**
  - Halaman daftar/kalender webinar (menampilkan judul, pembicara, tanggal, jam, lokasi/link, kuota, dan status).
  - Halaman detail webinar yang dilengkapi **form pendaftaran peserta** (nama lengkap, email, nomor HP, instansi/status) dengan validasi server.

## 4. Fitur admin
- Login dan logout (tanpa registrasi publik) dengan pembatasan percobaan login (*rate limiting*).
- Dashboard ringkasan data portal FK UCM.
- CRUD: hero slider, sambutan dekan, visi-misi, berita, pengumuman, program studi, fasilitas, testimoni, tautan sistem informasi, dan pengguna (khusus Admin).
- **CRUD Modul Khusus:** kelola jadwal webinar (`webinars`) serta melihat/menghapus daftar peserta yang mendaftar (`registrations`).

## 5. Hak akses
- **Admin:** akses penuh ke semua modul, termasuk manajemen pengguna.
- **Editor:** hanya mengelola berita, pengumuman, dan webinar. Ditolak (`403`) saat mengakses manajemen pengguna.

## 6. Data
Tabel utama selain `users`:
- `posts` (berita dan pengumuman)
- `pages` (profil, visi-misi, dan sambutan dekan)
- `study_programs` (program studi)
- `facilities` (fasilitas kampus/lab)
- `hero_slides` (banner hero beranda)
- `testimonials` (testimoni civitas/alumni)
- `site_links` (tautan sistem informasi)
- **Modul khusus:** `webinars` dan `registrations` (relasi `hasMany` dari `webinars` ke `registrations`)

## 7. Kebutuhan non-fungsional
- Responsif (rapi di lebar `360 px` dan `1366 px`).
- Validasi sisi server (*server-side validation*).
- Proteksi CSRF dan *hashing* password.
- Paginasi dan slug unik pada konten publik.
- Penyimpanan gambar menggunakan disk dari konfigurasi (`Storage`).

## 8. Teknologi
- **Backend & Frontend:** Laravel 13, Blade, Tailwind CSS, Alpine.js.
- **Database:** MySQL (lokal).
- **Portabilitas:** Kode harus portabel ke PostgreSQL (Supabase) — wajib gunakan Eloquent/Query Builder dan hindari raw SQL khusus MySQL.

## 9. Di luar lingkup
- PMB online.
- SIAKAD.
- Pembayaran webinar berbayar.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik FK UCM.
- Pengunjung dapat melihat kalender webinar dan mengirim form pendaftaran peserta hingga tersimpan di database serta tampil di panel admin.
- Editor ditolak (`403`) saat membuka manajemen pengguna (dibuktikan dengan feature test).
- Minimal 5 feature test lulus saat menjalankan `php artisan test`.
- Tampilan rapi pada lebar `360 px` dan `1366 px`.
