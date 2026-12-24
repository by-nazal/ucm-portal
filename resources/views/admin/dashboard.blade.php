<x-layouts.app title="Dashboard Admin" metaDescription="Ringkasan data portal FK Universitas Cakra Medika.">

    <section class="bg-light-surface-container-low border-b border-warm-gold/40 py-10 md:py-12">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 flex flex-col gap-3">
            <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Panel Admin FK UCM</span>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Dashboard</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                Ringkasan konten berita, jadwal webinar, dan peserta terdaftar pada portal Fakultas Kedokteran Universitas Cakra Medika.
            </p>
        </div>
    </section>

    <section class="py-10 md:py-12 bg-light-surface">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 flex flex-col gap-10">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="p-6 rounded-md bg-light-surface border border-light-outline-variant flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Berita</span>
                        <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">article</span>
                    </div>
                    <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $newsCount }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Total berita &amp; pengumuman</span>
                </div>

                <div class="p-6 rounded-md bg-light-surface border border-light-outline-variant flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Webinar</span>
                        <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">calendar_month</span>
                    </div>
                    <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $webinarCount }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Total jadwal webinar</span>
                </div>

                <div class="p-6 rounded-md bg-light-surface border border-light-outline-variant flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Peserta</span>
                        <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">groups</span>
                    </div>
                    <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $registrationCount }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Total peserta terdaftar</span>
                </div>
            </div>

            <div class="flex flex-col gap-4">
                <div class="flex items-end justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <span class="font-label text-label-md text-light-primary">Aktivitas Terbaru</span>
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Pendaftar Webinar Terakhir</h2>
                    </div>
                    <a href="{{ route('home') }}" class="font-label text-label-lg text-light-primary hover:underline shrink-0">Lihat Portal</a>
                </div>

                <div class="overflow-x-auto rounded-md border border-light-outline-variant bg-light-surface">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-light-surface-container-low">
                            <tr class="font-label text-label-md text-light-primary uppercase tracking-wider">
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Webinar</th>
                                <th class="px-4 py-3">Instansi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($recentRegistrations as $registration)
                                <tr class="font-body text-body-sm text-light-on-surface-variant">
                                    <td class="px-4 py-3 font-semibold text-light-on-surface whitespace-nowrap">{{ $registration->name }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $registration->email }}</td>
                                    <td class="px-4 py-3">{{ $registration->webinar?->title }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $registration->institution }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Belum ada pendaftar webinar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

</x-layouts.app>
