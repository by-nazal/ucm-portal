<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    use AuthorizesRequests;

    private const CATEGORIES = ['Berita', 'Akademik', 'Penelitian', 'Pengabdian', 'Pengumuman'];

    public function index(Request $request): View
    {
        $this->authorize('manage', News::class);

        $q = trim((string) $request->query('q', ''));

        $news = News::query()
            ->when($q !== '', function ($builder) use ($q): void {
                $builder->where(function ($search) use ($q): void {
                    $search->where('title', 'like', "%{$q}%")
                        ->orWhere('excerpt', 'like', "%{$q}%")
                        ->orWhere('category', 'like', "%{$q}%");
                });
            })
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', [
            'news' => $news,
            'q' => $q,
            'totalNews' => News::query()->count(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('manage', News::class);

        return view('admin.news.create', [
            'news' => new News(['published_at' => now()]),
            'categories' => self::CATEGORIES,
        ]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $this->authorize('manage', News::class);

        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['title']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 's3');
        }

        News::query()->create($data);

        return redirect()->route('admin.berita.index')
            ->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        $this->authorize('manage', News::class);

        return view('admin.news.edit', [
            'news' => $news,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $this->authorize('manage', News::class);

        $data = $request->validated();

        if ($data['title'] !== $news->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $news);
        }

        $oldImage = $news->image;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 's3');
        }

        $news->update($data);

        if (isset($data['image']) && $data['image'] !== $oldImage) {
            $this->deleteImage($oldImage);
        }

        return redirect()->route('admin.berita.index')
            ->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->authorize('manage', News::class);

        $image = $news->image;
        $news->delete();
        $this->deleteImage($image);

        return redirect()->route('admin.berita.index')
            ->with('status', 'Berita berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?News $ignore = null): string
    {
        $base = Str::slug($title) ?: 'berita';
        $slug = $base;
        $suffix = 2;

        $query = News::query()->where('slug', $slug);

        if ($ignore !== null) {
            $query->where('id', '!=', $ignore->getKey());
        }

        while ($query->exists()) {
            $slug = $base . '-' . $suffix++;
            $query = News::query()->where('slug', $slug);

            if ($ignore !== null) {
                $query->where('id', '!=', $ignore->getKey());
            }
        }

        return $slug;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'news/') && Storage::disk('s3')->exists($path)) {
            Storage::disk('s3')->delete($path);
        }
    }
}
