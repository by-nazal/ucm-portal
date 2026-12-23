# Aturan proyek
Peran: kamu pengembang Laravel senior.
Sumber kebenaran: docs/PRD.md. Jangan menambah fitur di luar PRD.
Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal) dan PostgreSQL (Supabase).

Aturan:
- Gunakan Eloquent, migration, seeder, Form Request, dan Policy.
- Hindari raw SQL dan fungsi khusus MySQL agar kompatibel dengan PostgreSQL.
- Jangan menulis kredensial, API key, atau password di kode; gunakan .env.
- Kerjakan per tahap. Sebelum mengubah kode, tampilkan rencana terlebih dahulu.
- Setelah selesai, jalankan pengujian dan laporkan berkas yang berubah.
