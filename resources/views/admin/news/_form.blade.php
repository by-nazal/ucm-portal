@if ($errors->any())
    <div role="alert" class="p-4 rounded-md bg-light-error-container text-light-on-error-container font-body text-body-sm">
        <ul class="list-disc pl-5 space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="rounded-xl bg-light-surface border border-light-outline-variant/50 p-5 md:p-6 shadow-[0_4px_18px_-10px_rgba(15,23,42,0.16)]">
    <form method="POST"
          action="{{ $news->exists ? route('admin.berita.update', $news) : route('admin.berita.store') }}"
          enctype="multipart/form-data"
          class="flex flex-col gap-5">
        @csrf
        @if ($news->exists)
            @method('PUT')
        @endif

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Judul Berita <span class="text-light-error">*</span></span>
            <input type="text" name="title" value="{{ old('title', $news->title) }}" required maxlength="255"
                   placeholder="Masukkan judul berita atau pengumuman"
                   class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low/60 px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:bg-light-surface focus:border-warm-gold focus:ring-2 focus:ring-warm-gold/30 focus:outline-none transition-colors duration-state-change">
        </label>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-light-on-surface">Kategori <span class="text-light-error">*</span></span>
                <select name="category" required
                        class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low/60 px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:bg-light-surface focus:border-warm-gold focus:ring-2 focus:ring-warm-gold/30 focus:outline-none transition-colors duration-state-change">
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(old('category', $news->category ?: 'Berita') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-light-on-surface">Tanggal Terbit <span class="text-light-error">*</span></span>
                <input type="datetime-local" name="published_at" required
                       value="{{ old('published_at', $news->published_at?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) }}"
                       class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low/60 px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:bg-light-surface focus:border-warm-gold focus:ring-2 focus:ring-warm-gold/30 focus:outline-none transition-colors duration-state-change">
            </label>
        </div>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Ringkasan <span class="text-light-error">*</span></span>
            <textarea name="excerpt" rows="2" required maxlength="255"
                      placeholder="Ringkasan singkat yang tampil di kartu berita"
                      class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low/60 px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:bg-light-surface focus:border-warm-gold focus:ring-2 focus:ring-warm-gold/30 focus:outline-none transition-colors duration-state-change">{{ old('excerpt', $news->excerpt) }}</textarea>
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Isi Berita <span class="text-light-error">*</span></span>
            <textarea name="content" rows="10" required
                      placeholder="Tulis isi berita lengkap. Pisahkan paragraf dengan baris kosong."
                      class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-low/60 px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:bg-light-surface focus:border-warm-gold focus:ring-2 focus:ring-warm-gold/30 focus:outline-none transition-colors duration-state-change">{{ old('content', $news->content) }}</textarea>
        </label>

        <div class="flex flex-col gap-2">
            <span class="font-label text-label-md text-light-on-surface">Gambar / Thumbnail</span>
            @if ($news->image_url)
                <div class="flex items-center gap-3 mb-1">
                    <img src="{{ $news->image_url }}" alt="Thumbnail saat ini"
                         class="w-28 h-20 rounded-md object-cover border border-light-outline-variant/70">
                    <span class="font-body text-body-sm text-light-on-surface-variant">Gambar saat ini (akan diganti bila mengunggah file baru)</span>
                </div>
            @endif
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                   class="block w-full text-body-md text-light-on-surface-variant file:mr-3 file:px-4 file:py-2 file:rounded-md file:border-0 file:bg-light-secondary-container file:text-light-primary file:font-label file:text-label-lg hover:file:bg-light-primary hover:file:text-light-on-primary cursor-pointer">
            <p class="font-body text-body-sm text-light-on-surface-variant">
                Format JPG, PNG, atau WebP · maksimal 2 MB · disimpan di Supabase Storage (folder <span class="font-mono">news</span>).
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-light-outline-variant/70">
            <button type="submit"
                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-warm-gold hover:text-on-warm-gold transition-colors duration-state-change">
                {{ $news->exists ? 'Simpan Perubahan' : 'Simpan Berita' }}
            </button>
            <a href="{{ route('admin.berita.index') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-md border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                Batal
            </a>
        </div>
    </form>
</div>
