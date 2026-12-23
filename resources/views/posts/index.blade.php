<x-layouts.app title="Berita" metaDescription="Daftar berita dan pengumuman Fakultas Kedokteran Universitas Cakra Medika.">

    <section class="bg-light-surface-container-low border-b border-warm-gold/40 py-10 md:py-12">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 flex flex-col gap-4">
            <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Kabar Fakultas</span>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">Berita &amp; Pengumuman</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                Informasi terbaru seputar akademik, penelitian, pengabdian, dan pengumuman resmi Fakultas Kedokteran Universitas Cakra Medika.
            </p>
        </div>
    </section>

    <section class="py-10 md:py-12 bg-light-surface">
        <div class="max-w-[1280px] mx-auto px-4 md:px-8 flex flex-col gap-8">
            <form action="{{ route('posts.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 sm:items-end">
                <label class="flex flex-col gap-1.5 w-full sm:max-w-md">
                    <span class="font-label text-label-md text-light-on-surface">Cari berita</span>
                    <div class="relative flex items-center w-full">
                        <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                        <input type="search" name="q" value="{{ $query }}" placeholder="Cari judul atau topik..."
                               class="w-full rounded border border-light-outline-variant bg-light-surface pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                </label>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                        Cari
                    </button>
                    @if($query !== '')
                        <a href="{{ route('posts.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @if($query !== '')
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Menampilkan hasil untuk: <span class="font-semibold text-light-on-surface">"{{ $query }}"</span> ({{ $posts->total() }} berita)
                </p>
            @endif

            @if($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                    @foreach ($posts as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>

                <div class="pt-4">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-8 text-center">
                    <p class="font-headline text-title-md text-light-on-surface">Berita tidak ditemukan</p>
                    <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Coba gunakan kata kunci lain.</p>
                </div>
            @endif
        </div>
    </section>

</x-layouts.app>
