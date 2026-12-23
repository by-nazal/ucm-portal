<x-layouts.app title="Beranda" metaDescription="Portal resmi Fakultas Kedokteran Universitas Cakra Medika — informasi akademik, berita, pengumuman, dan pendaftaran webinar.">

    {{-- Hero Slider --}}
    <section aria-label="Sorotan utama" class="relative bg-light-primary text-light-on-primary overflow-hidden"
             x-data="{ current: 0, total: {{ count($heroSlides) }}, prev() { this.current = (this.current - 1 + this.total) % this.total }, next() { this.current = (this.current + 1) % this.total } }">
        <div class="relative min-h-[460px] md:min-h-[540px] flex items-center">
            @foreach ($heroSlides as $index => $slide)
                <div x-show="current === {{ $index }}" x-cloak class="w-full relative min-h-[460px] md:min-h-[540px] flex items-center"
                     x-transition:enter="transition ease-surface-enter duration-surface-enter" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                    <img src="{{ asset($slide['image']) }}" alt="{{ $slide['image_alt'] }}" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-light-primary/80"></div>
                    <div class="relative z-10 max-w-[1280px] mx-auto w-full px-4 md:px-8 py-12 md:py-16">
                        <div class="max-w-2xl flex flex-col gap-5">
                            <span class="self-start inline-flex items-center px-3 py-1 rounded-full bg-warm-gold text-on-warm-gold font-label text-label-sm">
                                {{ $slide['badge'] }}
                            </span>
                            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
                                {{ $slide['title'] }}
                            </h1>
                            <p class="font-body text-body-lg text-light-on-primary max-w-prose text-pretty">
                                {{ $slide['description'] }}
                            </p>
                            <div class="flex flex-wrap items-center gap-3 pt-2">
                                <a href="{{ $slide['primary']['url'] }}"
                                   class="inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded bg-light-surface text-light-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                                    <span>{{ $slide['primary']['label'] }}</span>
                                </a>
                                @if (!empty($slide['secondary']))
                                    <a href="{{ $slide['secondary']['url'] }}"
                                       class="inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded border border-warm-gold text-light-on-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                                        @if (!empty($slide['secondary']['icon']))
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $slide['secondary']['icon'] }}</span>
                                        @endif
                                        <span>{{ $slide['secondary']['label'] }}</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="absolute bottom-5 left-0 right-0 z-20">
                <div class="max-w-[1280px] mx-auto px-4 md:px-8 flex items-center justify-between">
                    <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide hero">
                        @foreach ($heroSlides as $index => $slide)
                            <button type="button" @click="current = {{ $index }}" :aria-selected="(current === {{ $index }}).toString()"
                                    :class="current === {{ $index }} ? 'w-8 bg-warm-gold' : 'w-2.5 bg-light-surface/50 hover:bg-warm-gold'"
                                    class="h-2 rounded-full transition-colors duration-state-change"
                                    aria-label="Slide {{ $index + 1 }}"></button>
                        @endforeach
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="prev()" aria-label="Slide sebelumnya"
                                class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface text-light-primary hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
                        </button>
                        <button type="button" @click="next()" aria-label="Slide berikutnya"
                                class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface text-light-primary hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Dekan --}}
    <section class="py-12 md:py-16 bg-light-surface">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-4">
                    <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                        <img src="{{ asset($dean['image']) }}" alt="{{ $dean['image_alt'] }}" class="w-full aspect-[3/4] object-cover">
                    </div>
                </div>
                <div class="lg:col-span-8 flex flex-col gap-5">
                    <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Sambutan Dekan</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                        Menjawab Tantangan Kesehatan Nasional Melalui Pendidikan Kedokteran Terpadu
                    </h2>
                    <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">{{ $dean['greeting'] }}</p>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-prose text-pretty">{{ $dean['message'] }}</p>
                    <div class="pt-2">
                        <p class="font-headline text-title-md text-light-on-surface text-balance">{{ $dean['name'] }}</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $dean['title'] }}</p>
                    </div>
                    <div class="grid grid-cols-3 gap-4 pt-4 border-t border-light-outline-variant">
                        @foreach ($dean['stats'] as $stat)
                            <div class="flex flex-col">
                                <span class="font-headline text-headline-sm text-light-primary tabular-nums">{{ $stat['value'] }}</span>
                                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $stat['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita Terbaru & Pengumuman --}}
    <section id="berita" class="py-12 md:py-16 bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            <div class="flex flex-col gap-10">
                <div class="flex flex-col gap-8">
                    <div class="flex items-end justify-between gap-4">
                        <div class="flex flex-col gap-1">
                            <span class="font-label text-label-md text-light-primary">Kabar Fakultas</span>
                            <h2 class="font-headline text-headline-md text-light-on-surface">Berita Terbaru</h2>
                        </div>
                        <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline shrink-0">
                            <span>Semua Berita</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                        @foreach ($latestPosts as $post)
                            <x-news-card :post="$post" />
                        @endforeach
                    </div>
                </div>

                <aside id="pengumuman" class="flex flex-col gap-6">
                    <div class="flex items-end justify-between gap-4">
                        <div class="flex flex-col gap-1">
                            <span class="font-label text-label-md text-light-primary">Informasi Resmi</span>
                            <h2 class="font-headline text-headline-md text-light-on-surface">Pengumuman</h2>
                        </div>
                    </div>

                    <div class="bg-light-surface border border-light-outline-variant rounded-md divide-y divide-light-outline-variant">
                        @foreach ($announcements as $item)
                            <a href="{{ $item['url'] }}" class="flex flex-col gap-1.5 p-4 hover:bg-light-surface-container-low transition-colors duration-state-change">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $item['badge_style'] === 'success' ? 'bg-success-container text-on-success-container' : 'bg-light-secondary-container text-light-on-secondary-container' }}">
                                        {{ $item['badge'] }}
                                    </span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $item['date'] }}</span>
                                </div>
                                <h3 class="font-headline text-title-sm text-light-on-surface">{{ $item['title'] }}</h3>
                            </a>
                        @endforeach
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section id="visi-misi" class="py-12 md:py-16 bg-light-surface">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
                <div class="lg:col-span-5 flex flex-col gap-4">
                    <x-section-heading label="Profil Fakultas" title="Visi & Misi" description="Arah pengembangan pendidikan kedokteran FK Universitas Cakra Medika." />
                    <div class="mt-2 p-6 rounded-md bg-light-primary text-light-on-primary border border-warm-gold/60">
                        <span class="font-label text-label-md text-warm-gold uppercase tracking-wider">Visi</span>
                        <p class="mt-3 font-body text-body-lg text-light-on-primary text-pretty">{{ $visionMission['vision'] }}</p>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <div class="p-6 md:p-8 rounded-md bg-light-surface-container-low border border-light-outline-variant h-full">
                        <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Misi</span>
                        <ul class="mt-4 flex flex-col gap-4">
                            @foreach ($visionMission['missions'] as $mission)
                                <li class="flex gap-3">
                                    <span class="material-symbols-outlined text-warm-gold text-title-md mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                                    <span class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $mission }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section id="program-studi" class="py-12 md:py-16 bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 flex flex-col gap-8">
            <x-section-heading label="Pendidikan Kedokteran" title="Program Studi" description="Kurikulum terstruktur dari tahap sarjana akademik, kepaniteraan klinik, hingga jenjang magister penelitian biomedis." />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                @foreach ($studyPrograms as $program)
                    <article class="flex flex-col justify-between h-full bg-light-surface border border-light-outline-variant rounded-md p-6 gap-5">
                        <div class="flex flex-col gap-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="w-11 h-11 rounded bg-light-primary text-warm-gold flex items-center justify-center">
                                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $program['icon'] }}</span>
                                </div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-warm-gold text-on-warm-gold font-label text-label-sm">{{ $program['accreditation'] }}</span>
                            </div>
                            <h3 class="font-headline text-title-lg text-light-primary">{{ $program['name'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $program['description'] }}</p>
                        </div>
                        <div class="pt-4 border-t border-warm-gold/40 flex items-center justify-between">
                            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $program['meta'] }}</span>
                            <span class="font-label text-label-md text-light-primary">Detail Program</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section id="fasilitas" class="py-12 md:py-16 bg-light-surface">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 flex flex-col gap-8">
            <x-section-heading label="Sarana & Prasarana" title="Fasilitas Unggulan" description="Lingkungan belajar klinis dan riset yang dirancang menyerupai standar praktik kedokteran modern." />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                @foreach ($facilities as $facility)
                    <article class="flex flex-col h-full bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
                        <img src="{{ asset($facility['image']) }}" alt="{{ $facility['alt'] }}" class="w-full aspect-[4/3] object-cover">
                        <div class="p-6 flex flex-col gap-2">
                            <h3 class="font-headline text-title-lg text-light-on-surface">{{ $facility['name'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $facility['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="py-12 md:py-16 bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 flex flex-col gap-8">
            <x-section-heading label="Suara Sivitas & Alumni" title="Testimoni" />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                @foreach ($testimonials as $item)
                    <article class="flex flex-col justify-between h-full bg-light-surface border border-light-outline-variant rounded-md p-6 gap-5">
                        <p class="font-body text-body-md text-light-on-surface text-pretty">{{ $item['quote'] }}</p>
                        <div class="flex flex-col pt-3 border-t border-light-outline-variant">
                            <span class="font-headline text-title-sm text-light-on-surface">{{ $item['name'] }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $item['role'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

</x-layouts.app>
