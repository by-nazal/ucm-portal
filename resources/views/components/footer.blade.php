<footer id="sistem-informasi" class="bg-light-primary text-light-on-primary pt-12 pb-8 border-t-2 border-warm-gold">
    <div class="max-w-[1280px] mx-auto px-4 md:px-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-warm-gold/40">
            <div class="md:col-span-5 flex flex-col gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded bg-warm-gold text-on-warm-gold flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">medical_services</span>
                    </div>
                    <span class="font-headline text-title-md text-light-on-primary">FK Universitas Cakra Medika</span>
                </div>
                <p class="font-body text-body-md text-light-on-primary max-w-prose text-pretty">
                    Jl. Kesehatan Raya No. 45, Kampus Terpadu Cakra Medika, Yogyakarta 55281
                </p>
                <p class="font-body text-body-sm text-light-on-primary tabular-nums">
                    Telp: (0274) 550-210 · Email: humas.fk@cakramedika.ac.id
                </p>
            </div>

            <div class="md:col-span-4 flex flex-col gap-3">
                <h3 class="font-headline text-title-sm text-warm-gold">Tautan Sistem Informasi</h3>
                <ul class="flex flex-col gap-2">
                    <li><a href="#" class="font-body text-body-md text-light-on-primary hover:text-warm-gold transition-colors duration-state-change">SIAKAD — Sistem Informasi Akademik</a></li>
                    <li><a href="#" class="font-body text-body-md text-light-on-primary hover:text-warm-gold transition-colors duration-state-change">E-Learning Medika (LMS Blok)</a></li>
                    <li><a href="#" class="font-body text-body-md text-light-on-primary hover:text-warm-gold transition-colors duration-state-change">Perpustakaan Digital &amp; E-Journal</a></li>
                    <li><a href="#" class="font-body text-body-md text-light-on-primary hover:text-warm-gold transition-colors duration-state-change">Sistem Informasi Penelitian &amp; Pengabdian</a></li>
                    <li><a href="#" class="font-body text-body-md text-light-on-primary hover:text-warm-gold transition-colors duration-state-change">Portal Alumni &amp; Tracer Study</a></li>
                </ul>
            </div>

            <div class="md:col-span-3 flex flex-col gap-3">
                <h3 class="font-headline text-title-sm text-warm-gold">Navigasi Portal</h3>
                <ul class="flex flex-col gap-2">
                    <li><a href="{{ route('posts.index') }}" class="font-body text-body-md text-light-on-primary hover:text-warm-gold transition-colors duration-state-change">Daftar &amp; Detail Berita</a></li>
                    <li><a href="{{ route('webinars.index') }}" class="font-body text-body-md text-light-on-primary hover:text-warm-gold transition-colors duration-state-change">Kalender &amp; Pendaftaran Webinar</a></li>
                    <li><a href="{{ route('home') }}#program-studi" class="font-body text-body-md text-light-on-primary hover:text-warm-gold transition-colors duration-state-change">Program Studi &amp; Kurikulum</a></li>
                    <li><a href="{{ route('home') }}#fasilitas" class="font-body text-body-md text-light-on-primary hover:text-warm-gold transition-colors duration-state-change">Fasilitas Kampus</a></li>
                </ul>
            </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <p class="font-body text-body-sm text-light-on-primary">
                &copy; 2026 Fakultas Kedokteran Universitas Cakra Medika. Seluruh hak cipta dilindungi.
            </p>
            <p class="font-body text-body-sm text-light-on-primary">
                Layanan Informasi Publik · Kebijakan Privasi
            </p>
        </div>
    </div>
</footer>
