<x-layouts.admin title="Edit Berita" metaDescription="Ubah berita atau pengumuman FK Universitas Cakra Medika.">

    <header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-5 mb-6 border-b border-light-outline-variant/70">
        <div class="flex flex-col gap-1.5">
            <span class="self-start inline-flex items-center px-2.5 py-1 rounded-full bg-warning-container text-warning font-label text-label-sm uppercase tracking-wider">
                Panel Admin FK UCM
            </span>
            <h1 class="font-headline text-headline-md text-light-on-surface text-balance">Edit Berita</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Perbarui konten: <span class="font-semibold text-light-on-surface">{{ $news->title }}</span>
            </p>
        </div>
        <a href="{{ route('admin.berita.index') }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-light-surface border border-light-outline-variant/80 text-light-primary font-label text-label-lg shadow-xs hover:border-warm-gold hover:text-warm-gold transition-colors duration-state-change shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </header>

    @include('admin.news._form')

</x-layouts.admin>
