<x-layouts.app :title="$post->title" :metaDescription="$post->excerpt">

    <div class="bg-light-surface-container-low border-b border-warm-gold/40 py-4">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8">
            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary hover:text-warm-gold transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Berita</span>
            </a>
        </div>
    </div>

    <article class="py-10 md:py-12 bg-light-surface">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 flex flex-col gap-6">
                <div class="flex flex-col gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
                            {{ $post->category }}
                        </span>
                        <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $post->date }}</span>
                    </div>
                    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                        {{ $post->title }}
                    </h1>
                    <p class="font-body text-body-md text-light-on-surface-variant">Oleh Humas FK UCM</p>
                </div>

                @if ($post->image_url)
                    <div class="rounded-md overflow-hidden border border-light-outline-variant">
                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-64 md:h-[420px] object-cover">
                    </div>
                @endif

                <div class="flex flex-col gap-4 max-w-prose">
                    @foreach (preg_split("/\n\s*\n/", trim($post->content)) as $paragraph)
                        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            <aside class="lg:col-span-4 flex flex-col gap-5">
                <div class="p-6 rounded-md bg-light-surface-container-low border border-light-outline-variant">
                    <h2 class="font-headline text-title-lg text-light-primary">Berita Lainnya</h2>
                    <div class="mt-4 flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($related as $item)
                            <a href="{{ route('posts.show', $item->slug) }}" class="py-4 flex flex-col gap-1 hover:bg-light-surface-container transition-colors duration-state-change -mx-2 px-2 rounded">
                                <span class="font-label text-label-sm text-light-primary">{{ $item->category }} · {{ $item->date }}</span>
                                <span class="font-headline text-title-sm text-light-on-surface">{{ $item->title }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </article>

</x-layouts.app>
