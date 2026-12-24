<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

        $posts = News::query()
            ->where('published_at', '<=', now())
            ->when($query !== '', function ($builder) use ($query): void {
                $builder->where(function ($search) use ($query): void {
                    $search->where('title', 'like', "%{$query}%")
                        ->orWhere('excerpt', 'like', "%{$query}%")
                        ->orWhere('category', 'like', "%{$query}%");
                });
            })
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('posts.index', [
            'posts' => $posts,
            'query' => $query,
        ]);
    }

    public function show(string $slug): View
    {
        $post = News::query()
            ->where('slug', $slug)
            ->where('published_at', '<=', now())
            ->firstOrFail();

        $related = News::query()
            ->where('slug', '!=', $slug)
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('posts.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }
}
