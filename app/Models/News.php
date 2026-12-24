<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'category', 'excerpt', 'content', 'image', 'published_at'])]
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
}
