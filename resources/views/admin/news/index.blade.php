<x-layouts.admin title="Kelola Berita" metaDescription="Kelola berita dan pengumuman portal FK Universitas Cakra Medika.">

    <header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-5 mb-6 border-b border-light-outline-variant/70">
        <div class="flex flex-col gap-1.5">
            <span class="self-start inline-flex items-center px-2.5 py-1 rounded-full bg-warning-container text-warning font-label text-label-sm uppercase tracking-wider">
                Panel Admin FK UCM
            </span>
            <h1 class="font-headline text-headline-md text-light-on-surface text-balance">Kelola Berita</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Tambah, ubah, dan hapus {{ $totalNews }} berita &amp; pengumuman portal fakultas.
            </p>
        </div>
        <a href="{{ route('admin.berita.create') }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Berita</span>
        </a>
    </header>

    @if (session('status'))
        <div role="status" class="mb-6 p-3.5 rounded-md bg-success-container text-on-success-container font-body text-body-sm">
            {{ session('status') }}
        </div>
    @endif

    <div class="flex flex-col gap-5">
        <form action="{{ route('admin.berita.index') }}" method="GET"
              class="rounded-xl bg-light-surface border border-light-outline-variant/50 p-4 md:p-5 shadow-[0_4px_18px_-10px_rgba(15,23,42,0.16)] flex flex-col sm:flex-row sm:items-end gap-3">
            <label class="flex flex-col gap-1.5 flex-1 min-w-0">
                <span class="font-label text-label-md text-light-on-surface">Cari berita</span>
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul, ringkasan, atau kategori..."
                       class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low/60 px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:bg-light-surface focus:border-warm-gold focus:ring-2 focus:ring-warm-gold/30 focus:outline-none transition-colors duration-state-change">
            </label>
            <div class="flex items-center gap-2 shrink-0">
                <button type="submit"
                        class="inline-flex items-center justify-center px-5 py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                    Cari
                </button>
                @if ($q !== '')
                    <a href="{{ route('admin.berita.index') }}"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-md border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto rounded-xl border border-light-outline-variant/80 bg-light-surface shadow-[0_4px_18px_-10px_rgba(15,23,42,0.16)]">
            <table class="w-full text-left border-collapse min-w-[820px]">
                <thead class="bg-light-primary text-light-on-primary">
                    <tr class="font-label text-label-md uppercase tracking-wider">
                        <th class="px-5 py-3.5 w-28">Gambar</th>
                        <th class="px-5 py-3.5 w-2/5">Judul</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Tanggal Terbit</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant/70">
                    @forelse ($news as $item)
                        <tr class="font-body text-body-sm text-light-on-surface-variant hover:bg-light-surface-container-low/80 transition-colors duration-state-change">
                            <td class="px-5 py-3">
                                @if ($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}"
                                         class="w-20 h-14 rounded-md object-cover border border-light-outline-variant/70">
                                @else
                                    <div class="w-20 h-14 rounded-md bg-light-surface-container flex items-center justify-center text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">image</span>
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <p class="font-headline text-title-sm text-light-on-surface">{{ $item->title }}</p>
                                <p class="mt-0.5 text-light-on-surface-variant line-clamp-1">{{ $item->excerpt }}</p>
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-light-secondary-container text-light-primary font-label text-label-sm whitespace-nowrap">
                                    {{ $item->category }}
                                </span>
                            </td>
                            <td class="px-5 py-3 whitespace-nowrap tabular-nums">{{ $item->date }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.berita.edit', $item) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-light-outline-variant text-light-primary font-label text-label-md hover:border-warm-gold hover:text-warm-gold transition-colors duration-state-change">
                                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">edit</span>
                                        <span>Edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.berita.destroy', $item) }}"
                                          x-on:submit="if (!confirm('Hapus berita ini?')) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-light-outline-variant text-light-error font-label text-label-md hover:bg-light-error-container transition-colors duration-state-change">
                                            <span class="material-symbols-outlined text-title-sm" aria-hidden="true">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">
                                <p class="font-headline text-title-md text-light-on-surface">Berita tidak ditemukan</p>
                                <p class="mt-1 font-body text-body-md text-light-on-surface-variant">Coba ubah kata kunci atau tambah berita baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($news->hasPages())
            <div class="pt-2">
                {{ $news->links() }}
            </div>
        @endif
    </div>

</x-layouts.admin>
