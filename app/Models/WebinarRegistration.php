<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['webinar_id', 'name', 'email', 'phone', 'institution'])]
class WebinarRegistration extends Model
{
    public function webinar(): BelongsTo
    {
        return $this->belongsTo(Webinar::class);
    }
}
