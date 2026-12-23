<x-layouts.app title="Kalender Webinar" metaDescription="Kalender webinar dan agenda ilmiah Fakultas Kedokteran Universitas Cakra Medika.">

    <section class="bg-light-surface-container-low border-b border-warm-gold/40 py-10 md:py-12">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 flex flex-col gap-4">
            <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Agenda Ilmiah &amp; SKP Kemenkes</span>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                Kalender &amp; Daftar Webinar Kedokteran
            </h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                Temukan jadwal simposium, kuliah pakar, dan webinar klinis terakreditasi bagi dokter, residen, dan mahasiswa kedokteran.
            </p>
        </div>
    </section>

    <section class="py-8 bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2" aria-label="Filter status webinar">
                @php
                    $filters = [
                        'semua' => 'Semua Agenda',
                        'dibuka' => 'Dibuka',
                        'penuh' => 'Penuh',
                        'selesai' => 'Selesai',
                    ];
                @endphp
                @foreach ($filters as $key => $label)
                    <a href="{{ route('webinars.index', ['status' => $key, 'q' => $q]) }}"
                       class="px-4 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ $activeStatus === $key ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface border border-light-outline-variant hover:border-warm-gold' }}">
                        {{ $label }} ({{ $counts[$key] }})
                    </a>
                @endforeach
            </div>

            <form action="{{ route('webinars.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-80">
                <input type="hidden" name="status" value="{{ $activeStatus }}">
                <label class="relative flex items-center w-full">
                    <span class="sr-only">Cari topik webinar</span>
                    <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari topik atau narasumber..."
                           class="w-full rounded border border-light-outline-variant bg-light-surface pl-10 pr-3.5 py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                </label>
            </form>
        </div>
    </section>

    <section class="py-10 md:py-12 bg-light-surface">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 flex flex-col gap-5">
                @forelse ($webinars as $webinar)
                    @php
                        $isOpen = $webinar['status'] === 'dibuka';
                        $isFull = $webinar['status'] === 'penuh';
                        $isDone = $webinar['status'] === 'selesai';
                    @endphp
                    <article class="rounded-md p-5 md:p-6 flex flex-col gap-5 border transition-colors duration-state-change {{ $isDone ? 'bg-light-surface-container-low border-light-outline-variant opacity-90' : ($isFull ? 'bg-light-surface-container-low border-light-outline-variant' : 'bg-light-surface border-light-outline-variant hover:border-warm-gold') }}">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($isOpen)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                                        <span class="w-2 h-2 rounded-full bg-success"></span>
                                        <span>{{ $webinar['status_label'] }}</span>
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-warm-gold text-on-warm-gold font-label text-label-sm">{{ $webinar['skp'] }}</span>
                                @elseif ($isFull)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">
                                        <span class="w-2 h-2 rounded-full bg-warning"></span>
                                        <span>{{ $webinar['status_label'] }}</span>
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">{{ $webinar['skp'] }}</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">{{ $webinar['status_label'] }}</span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant font-label text-label-sm">{{ $webinar['skp'] }}</span>
                                @endif
                            </div>
                            <span class="font-mono text-mono-md tabular-nums {{ $isFull ? 'text-warning' : ($isDone ? 'text-light-on-surface-variant' : 'text-light-primary') }}">{{ $webinar['quota_text'] }}</span>
                        </div>

                        <div class="flex flex-col gap-2">
                            <h2 class="font-headline text-title-lg text-light-primary text-balance">
                                <a href="{{ route('webinars.show', $webinar['slug']) }}" class="hover:text-warm-gold transition-colors duration-state-change">{{ $webinar['title'] }}</a>
                            </h2>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $webinar['excerpt'] }}</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t {{ $isOpen ? 'border-warm-gold/40' : 'border-light-outline-variant' }}">
                            <div class="flex items-center gap-2 text-light-on-surface-variant">
                                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">calendar_today</span>
                                <span class="font-body text-body-sm tabular-nums">{{ $webinar['date'] }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-light-on-surface-variant">
                                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">schedule</span>
                                <span class="font-body text-body-sm tabular-nums">{{ $webinar['time'] }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-light-on-surface-variant">
                                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">{{ $isDone ? 'inventory_2' : 'videocam' }}</span>
                                <span class="font-body text-body-sm">{{ $isDone ? 'Arsip Materi Tersedia' : $webinar['location'] }}</span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                            <span class="font-body text-body-sm text-light-on-surface-variant">Narasumber: {{ $webinar['speaker'] }}</span>
                            @if ($isOpen)
                                <a href="{{ route('webinars.show', $webinar['slug']) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-warm-gold text-on-warm-gold font-label text-label-lg hover:bg-light-primary hover:text-light-on-primary transition-colors duration-state-change shrink-0">
                                    <span>Detail &amp; Daftar</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                </a>
                            @elseif ($isFull)
                                <a href="{{ route('webinars.show', $webinar['slug']) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change shrink-0">
                                    <span>Lihat Detail</span>
                                </a>
                            @else
                                <a href="{{ route('webinars.show', $webinar['slug']) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-surface text-light-primary border border-light-outline-variant font-label text-label-lg hover:border-warm-gold transition-colors duration-state-change shrink-0">
                                    <span>Lihat Ringkasan</span>
                                </a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-8 text-center">
                        <p class="font-headline text-title-md text-light-on-surface">Tidak ada webinar ditemukan</p>
                        <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Coba ubah filter atau kata kunci pencarian.</p>
                    </div>
                @endforelse
            </div>

            <aside class="lg:col-span-4 flex flex-col gap-6">
                <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-6 flex flex-col gap-4">
                    <div class="flex items-center justify-between pb-3 border-b border-warm-gold/40">
                        <h3 class="font-headline text-title-md text-light-primary">Januari 2027</h3>
                        <span class="font-label text-label-sm text-light-on-surface-variant">Kalender Agenda</span>
                    </div>
                    <div class="grid grid-cols-7 gap-1 text-center font-label text-label-sm text-light-on-surface-variant">
                        <span>Sn</span><span>Sl</span><span>Rb</span><span>Km</span><span>Jm</span><span>Sb</span><span>Mg</span>
                    </div>
                    <div class="grid grid-cols-7 gap-1 text-center font-mono text-mono-md tabular-nums">
                        <span class="py-1.5 text-light-on-surface-variant">28</span>
                        <span class="py-1.5 text-light-on-surface-variant">29</span>
                        <span class="py-1.5 text-light-on-surface-variant">30</span>
                        <span class="py-1.5 text-light-on-surface-variant">31</span>
                        <span class="py-1.5 text-light-on-surface">1</span>
                        <span class="py-1.5 text-light-on-surface">2</span>
                        <span class="py-1.5 text-light-on-surface">3</span>
                        <span class="py-1.5 text-light-on-surface">4</span>
                        <span class="py-1.5 text-light-on-surface">5</span>
                        <span class="py-1.5 text-light-on-surface">6</span>
                        <span class="py-1.5 text-light-on-surface">7</span>
                        <span class="py-1.5 text-light-on-surface">8</span>
                        <span class="py-1.5 text-light-on-surface">9</span>
                        <span class="py-1.5 text-light-on-surface">10</span>
                        <span class="py-1.5 text-light-on-surface">11</span>
                        <span class="py-1.5 text-light-on-surface">12</span>
                        <span class="py-1.5 text-light-on-surface">13</span>
                        <span class="py-1.5 text-light-on-surface">14</span>
                        <span class="py-1.5 text-light-on-surface">15</span>
                        <a href="{{ route('webinars.show', 'simposium-nasional-kardiologi-klinis') }}" class="py-1.5 rounded bg-warm-gold text-on-warm-gold font-semibold" title="Simposium Nasional Kardiologi Klinis">16</a>
                        <span class="py-1.5 text-light-on-surface">17</span>
                        <span class="py-1.5 text-light-on-surface">18</span>
                        <span class="py-1.5 text-light-on-surface">19</span>
                        <span class="py-1.5 text-light-on-surface">20</span>
                        <span class="py-1.5 text-light-on-surface">21</span>
                        <span class="py-1.5 text-light-on-surface">22</span>
                        <span class="py-1.5 text-light-on-surface">23</span>
                        <span class="py-1.5 text-light-on-surface">24</span>
                        <span class="py-1.5 text-light-on-surface">25</span>
                        <span class="py-1.5 text-light-on-surface">26</span>
                        <a href="{{ route('webinars.show', 'kuliah-pakar-imunologi-tropis-dbd') }}" class="py-1.5 rounded bg-light-primary text-light-on-primary font-semibold" title="Kuliah Pakar Imunologi Tropis">27</a>
                        <span class="py-1.5 text-light-on-surface">28</span>
                        <span class="py-1.5 text-light-on-surface">29</span>
                        <span class="py-1.5 text-light-on-surface">30</span>
                        <span class="py-1.5 text-light-on-surface">31</span>
                    </div>
                    <div class="pt-3 border-t border-light-outline-variant flex flex-col gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-sm bg-warm-gold shrink-0"></span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">16 Jan: Simposium Kardiologi Klinis</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-sm bg-light-primary shrink-0"></span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">27 Jan: Kuliah Pakar Imunologi Tropis</span>
                        </div>
                    </div>
                </div>

                <div class="bg-light-primary text-light-on-primary rounded-md p-6 flex flex-col gap-3 border border-warm-gold/60">
                    <h3 class="font-headline text-title-md text-warm-gold">Ketentuan E-Sertifikat SKP</h3>
                    <p class="font-body text-body-sm text-light-on-primary text-pretty">
                        Peserta wajib mengisi daftar hadir saat sesi berlangsung dan menautkan akun SatuSehat SDMK untuk penerbitan SKP otomatis maksimal 7 hari kerja.
                    </p>
                </div>
            </aside>
        </div>
    </section>

</x-layouts.app>
