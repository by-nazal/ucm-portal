<?php

namespace App\Models;

use App\Policies\NewsPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'slug', 'category', 'excerpt', 'content', 'image', 'published_at'])]
#[UsePolicy(NewsPolicy::class)]
class News extends Model
{
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function getDateAttribute(): string
    {
        return $this->published_at
            ? $this->published_at->locale('id')->translatedFormat('d F Y')
            : '';
    }

    public function getDateShortAttribute(): string
    {
        return $this->published_at
            ? $this->published_at->locale('id')->translatedFormat('d M Y')
            : '';
    }

    public function getImageUrlAttribute(): ?string
    {
        $image = $this->image;

        if (! $image) {
            return null;
        }

        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        if (str_starts_with($image, 'news/')) {
            return Storage::disk('s3')->url($image);
        }

        return asset($image);
    }
}
