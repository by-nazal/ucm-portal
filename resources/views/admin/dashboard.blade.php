<x-layouts.admin title="Dashboard Admin" metaDescription="Ringkasan data portal FK Universitas Cakra Medika.">

    <header class="pb-5 mb-6 border-b border-light-outline-variant/70">
        <div class="flex flex-col gap-1.5">
            <span class="self-start inline-flex items-center px-2.5 py-1 rounded-full bg-warning-container text-warning font-label text-label-sm uppercase tracking-wider">
                Panel Admin FK UCM
            </span>
            <h1 class="font-headline text-headline-md text-light-on-surface text-balance">
                @auth
                    Selamat datang, {{ Auth::user()->name }}
                @else
                    Selamat datang, Admin FK UCM
                @endauth
            </h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }} · Ringkasan berita, webinar, dan peserta terdaftar.
            </p>
        </div>
    </header>

    <div class="flex flex-col gap-8">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <a href="{{ route('posts.index') }}"
               class="group rounded-xl bg-light-surface border border-light-outline-variant/50 border-t-2 border-t-light-secondary p-5 shadow-[0_4px_18px_-10px_rgba(15,23,42,0.16)] hover:shadow-[0_12px_28px_-14px_rgba(15,23,42,0.22)] hover:-translate-y-0.5 hover:border-light-outline-variant focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm-gold transition-all duration-200 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-3">
                    <span class="font-label text-label-md text-light-on-surface-variant uppercase tracking-wider">Berita</span>
                    <span class="w-10 h-10 rounded-lg bg-light-secondary-container text-light-primary flex items-center justify-center group-hover:bg-light-primary group-hover:text-warm-gold transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">article</span>
                    </span>
                </div>
                <div class="flex flex-col gap-0.5">
                    <span class="font-headline text-headline-md text-light-primary tabular-nums">{{ $newsCount }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Total berita &amp; pengumuman</span>
                </div>
                <span class="font-label text-label-md text-light-primary group-hover:text-warm-gold transition-colors duration-state-change">Lihat berita →</span>
            </a>

            <a href="{{ route('webinars.index') }}"
               class="group rounded-xl bg-light-surface border border-light-outline-variant/50 border-t-2 border-t-light-tertiary p-5 shadow-[0_4px_18px_-10px_rgba(15,23,42,0.16)] hover:shadow-[0_12px_28px_-14px_rgba(15,23,42,0.22)] hover:-translate-y-0.5 hover:border-light-outline-variant focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm-gold transition-all duration-200 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-3">
                    <span class="font-label text-label-md text-light-on-surface-variant uppercase tracking-wider">Webinar</span>
                    <span class="w-10 h-10 rounded-lg bg-light-tertiary-container text-light-tertiary flex items-center justify-center group-hover:bg-light-tertiary group-hover:text-light-on-tertiary transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">calendar_month</span>
                    </span>
                </div>
                <div class="flex flex-col gap-0.5">
                    <span class="font-headline text-headline-md text-light-primary tabular-nums">{{ $webinarCount }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Total jadwal webinar</span>
                </div>
                <span class="font-label text-label-md text-light-primary group-hover:text-warm-gold transition-colors duration-state-change">Lihat webinar →</span>
            </a>

            <a href="{{ route('admin.registrations') }}"
               class="group rounded-xl bg-light-surface border border-light-outline-variant/50 border-t-2 border-t-warm-gold p-5 shadow-[0_4px_18px_-10px_rgba(15,23,42,0.16)] hover:shadow-[0_12px_28px_-14px_rgba(15,23,42,0.22)] hover:-translate-y-0.5 hover:border-light-outline-variant focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm-gold transition-all duration-200 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-3">
                    <span class="font-label text-label-md text-light-on-surface-variant uppercase tracking-wider">Peserta</span>
                    <span class="w-10 h-10 rounded-lg bg-warning-container text-warning flex items-center justify-center group-hover:bg-warm-gold group-hover:text-on-warm-gold transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">groups</span>
                    </span>
                </div>
                <div class="flex flex-col gap-0.5">
                    <span class="font-headline text-headline-md text-light-primary tabular-nums">{{ $registrationCount }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Total peserta terdaftar</span>
                </div>
                <span class="font-label text-label-md text-light-primary group-hover:text-warm-gold transition-colors duration-state-change">Lihat semua peserta →</span>
            </a>
        </div>

        <div class="flex flex-col gap-4">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Aktivitas Terbaru</span>
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Pendaftar Webinar Terakhir</h2>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-surface border border-light-outline-variant/70 font-label text-label-sm text-light-on-surface-variant tabular-nums">
                        {{ $recentRegistrations->count() }} data terbaru
                    </span>
                    <a href="{{ route('admin.registrations') }}"
                       class="inline-flex items-center px-3.5 py-1.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                        Lihat Semua Peserta →
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto rounded-xl border border-light-outline-variant/80 bg-light-surface shadow-[0_4px_18px_-10px_rgba(15,23,42,0.16)]">
                <table class="w-full text-left border-collapse min-w-[760px]">
                    <thead class="bg-light-primary text-light-on-primary">
                        <tr class="font-label text-label-md uppercase tracking-wider">
                            <th class="px-5 py-3.5">Nama</th>
                            <th class="px-5 py-3.5">Email</th>
                            <th class="px-5 py-3.5 w-2/5">Webinar</th>
                            <th class="px-5 py-3.5">Instansi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant/70">
                        @forelse ($recentRegistrations as $registration)
                            <tr class="font-body text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low/80 transition-colors duration-state-change">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center font-label text-label-sm shrink-0" aria-hidden="true">
                                            {{ Str::upper(Str::substr($registration->name, 0, 1)) }}
                                        </span>
                                        <span class="font-semibold text-light-on-surface whitespace-nowrap">{{ $registration->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">{{ $registration->email }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-block max-w-sm px-3 py-1.5 rounded-md bg-light-tertiary-container text-light-tertiary font-label text-label-sm whitespace-normal text-left leading-snug">
                                        {{ $registration->webinar?->title }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">{{ $registration->institution }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center">
                                    <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant block mb-2" aria-hidden="true">person_search</span>
                                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada pendaftar webinar.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layouts.admin>
