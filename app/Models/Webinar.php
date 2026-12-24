<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'slug', 'description', 'speaker', 'date', 'time', 'location', 'skp', 'quota', 'registered_count', 'status'])]
class Webinar extends Model
{
    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'registered_count' => 'integer',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(WebinarRegistration::class);
    }

    public function getDateCarbonAttribute(): Carbon
    {
        return Carbon::parse($this->attributes['date'])->locale('id');
    }

    public function getDateAttribute(): string
    {
        return $this->date_carbon->translatedFormat('l, d F Y');
    }

    public function getDateShortAttribute(): string
    {
        return $this->date_carbon->translatedFormat('d M Y');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'dibuka' => 'Dibuka',
            'penuh' => 'Penuh',
            'selesai' => 'Selesai',
            default => ucfirst((string) $this->status),
        };
    }

    public function getQuotaTextAttribute(): string
    {
        if ($this->status === 'selesai') {
            return "Terlaksana · {$this->registered_count} Peserta";
        }

        $remaining = max(0, $this->quota - $this->registered_count);

        if ($remaining === 0) {
            return "Kuota penuh ({$this->quota} / {$this->quota} kursi)";
        }

        return "Sisa {$remaining} dari {$this->quota} kursi";
    }

    /**
     * @return array<int, string>
     */
    public function getDescriptionParagraphsAttribute(): array
    {
        return preg_split("/\n\s*\n/", trim((string) $this->description)) ?: [];
    }
}
