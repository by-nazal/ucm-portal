<x-layouts.app :title="$webinar['title']" :metaDescription="$webinar['excerpt']">

    <div class="bg-light-surface-container-low border-b border-warm-gold/40 py-4">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            <a href="{{ route('webinars.index') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary hover:text-warm-gold transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Kalender Webinar</span>
            </a>
        </div>
    </div>

    <section class="py-8 md:py-12 bg-light-surface">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <div class="lg:col-span-8 min-w-0 flex flex-col gap-8">
                <div class="flex flex-col gap-4">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($webinar['status'] === 'dibuka')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                                <span class="w-2 h-2 rounded-full bg-success"></span>
                                <span>Pendaftaran Dibuka</span>
                            </span>
                        @elseif ($webinar['status'] === 'penuh')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">
                                <span class="w-2 h-2 rounded-full bg-warning"></span>
                                <span>Kuota Penuh</span>
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
                                <span>Selesai</span>
                            </span>
                        @endif
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-warm-gold text-on-warm-gold font-label text-label-sm">{{ $webinar['skp'] }}</span>
                        <span class="font-mono text-mono-md text-light-primary tabular-nums ml-auto">{{ $webinar['quota_text'] }}</span>
                    </div>

                    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                        {{ $webinar['title'] }}
                    </h1>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 rounded-md bg-light-surface-container-low border border-light-outline-variant">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">calendar_today</span>
                            <div class="flex flex-col">
                                <span class="font-label text-label-sm text-light-on-surface-variant">Tanggal</span>
                                <span class="font-body text-body-md text-light-on-surface tabular-nums">{{ $webinar['date'] }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">schedule</span>
                            <div class="flex flex-col">
                                <span class="font-label text-label-sm text-light-on-surface-variant">Waktu</span>
                                <span class="font-body text-body-md text-light-on-surface tabular-nums">{{ $webinar['time'] }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">videocam</span>
                            <div class="flex flex-col">
                                <span class="font-label text-label-sm text-light-on-surface-variant">Lokasi / Platform</span>
                                <span class="font-body text-body-md text-light-on-surface">{{ $webinar['location'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-md overflow-hidden border border-light-outline-variant">
                    <img src="{{ asset($webinar['image']) }}" alt="{{ $webinar['image_alt'] }}" class="w-full h-56 md:h-72 object-cover">
                </div>

                <div class="flex flex-col gap-3">
                    <h2 class="font-headline text-headline-sm text-light-primary">Deskripsi Kegiatan</h2>
                    @foreach ($webinar['description'] as $paragraph)
                        <p class="font-body text-body-md text-light-on-surface-variant max-w-prose text-pretty">{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="flex flex-col gap-4 pt-4 border-t border-warm-gold/40">
                    <h2 class="font-headline text-headline-sm text-light-primary">Narasumber</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($webinar['speakers'] as $speaker)
                            <div class="p-4 rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1">
                                <span class="font-headline text-title-md text-light-primary">{{ $speaker['name'] }}</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $speaker['role'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col gap-4 pt-4 border-t border-warm-gold/40">
                    <h2 class="font-headline text-headline-sm text-light-primary">Susunan Acara</h2>
                    <div class="border border-light-outline-variant rounded-md divide-y divide-light-outline-variant">
                        @foreach ($webinar['agenda'] as $item)
                            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <span class="font-mono text-mono-md text-light-primary tabular-nums">{{ $item['time'] }}</span>
                                <span class="font-body text-body-md text-light-on-surface flex-1 sm:text-right">{{ $item['activity'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-4 w-full min-w-0 lg:sticky lg:top-24">
                <div class="bg-light-surface border-2 border-warm-gold rounded-md p-5 md:p-6 flex flex-col gap-5">
                    <div class="flex flex-col gap-1 pb-3 border-b border-warm-gold/40">
                        <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Formulir Peserta</span>
                        <h2 class="font-headline text-title-lg text-light-primary">Pendaftaran Webinar</h2>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            {{ $webinar['status'] === 'selesai' ? 'Webinar ini telah selesai.' : 'Isi data diri Anda untuk mendaftar sebagai peserta.' }}
                        </p>
                    </div>

                    @if (session('registration_success'))
                        <div role="status" class="p-3.5 rounded bg-success-container text-on-success-container font-body text-body-sm">
                            {{ session('registration_success') }}
                        </div>
                    @endif

                    @if (session('registration_error'))
                        <div role="alert" class="p-3.5 rounded bg-light-error-container text-light-on-error-container font-body text-body-sm">
                            {{ session('registration_error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="p-3.5 rounded bg-light-error-container text-light-on-error-container font-body text-body-sm">
                            <p class="font-semibold mb-1">Periksa kembali data Anda:</p>
                            <ul class="list-disc pl-5 space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($webinar['status'] !== 'selesai')
                        <form action="{{ route('webinars.register', $webinar['slug']) }}" method="POST" class="flex flex-col gap-4">
                            @csrf
                            <label class="flex flex-col gap-1.5 w-full min-w-0">
                                <span class="font-label text-label-md text-light-on-surface">Nama Lengkap &amp; Gelar</span>
                                <input name="nama_lengkap" type="text" value="{{ old('nama_lengkap') }}" required placeholder="dr. Anisa Kusuma, M.Kes"
                                       class="w-full min-w-0 rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                            </label>

                            <label class="flex flex-col gap-1.5 w-full min-w-0">
                                <span class="font-label text-label-md text-light-on-surface">Email Aktif</span>
                                <div class="relative flex items-center w-full">
                                    <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">mail</span>
                                    <input name="email" type="email" value="{{ old('email') }}" required placeholder="anisa@cakramedika.ac.id"
                                           class="w-full min-w-0 rounded border border-light-outline-variant bg-light-surface pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                                </div>
                            </label>

                            <label class="flex flex-col gap-1.5 w-full min-w-0">
                                <span class="font-label text-label-md text-light-on-surface">No. HP (WhatsApp)</span>
                                <input name="nomor_hp" type="tel" value="{{ old('nomor_hp') }}" required placeholder="081234567890"
                                       class="w-full min-w-0 rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary tabular-nums">
                            </label>

                            <label class="flex flex-col gap-1.5 w-full min-w-0">
                                <span class="font-label text-label-md text-light-on-surface">Instansi / Status</span>
                                <input name="instansi_status" type="text" value="{{ old('instansi_status') }}" required placeholder="RSUD / Puskesmas / Mahasiswa"
                                       class="w-full min-w-0 rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                            </label>

                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 mt-1 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                                <span>Daftar Sekarang</span>
                            </button>
                        </form>
                    @else
                        <p class="font-body text-body-md text-light-on-surface-variant">Pendaftaran ditutup. Silakan lihat agenda webinar lainnya.</p>
                        <a href="{{ route('webinars.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                            Lihat Agenda Lain
                        </a>
                    @endif
                </div>
            </aside>

        </div>
    </section>

</x-layouts.app>
