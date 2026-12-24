<?php

namespace App\Policies;

use App\Models\News;
use App\Models\User;

class NewsPolicy
{
    /**
     * Panel admin saat ini hanya diakses oleh pengguna terautentikasi (Admin/Editor).
     * Pemeriksaan role sesuai PRD §5 dapat ditambahkan setelah kolom role tersedia.
     */
    public function manage(User $user, ?News $news = null): bool
    {
        return true;
    }
}
