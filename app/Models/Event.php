<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasSlug;

    protected $fillable = ['title', 'slug', 'description', 'location', 'image', 'start_at', 'end_at', 'is_published'];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->where(fn (Builder $q) => $q
            ->where('start_at', '>=', now()->startOfDay())
            ->orWhere('end_at', '>=', now()))
            ->orderBy('start_at');
    }

    public function scopePast(Builder $query): void
    {
        $query->where('start_at', '<', now()->startOfDay())
            ->where(fn (Builder $q) => $q->whereNull('end_at')->orWhere('end_at', '<', now()))
            ->orderByDesc('start_at');
    }

    public function getSummaryAttribute(): string
    {
        return Str::limit(trim(strip_tags((string) $this->description)), 140);
    }

    /** Rentang tanggal yang mudah dibaca, mis. "12 – 14 Jan 2027". */
    public function getDateRangeAttribute(): string
    {
        $start = $this->start_at;
        $end = $this->end_at;

        if (! $end || $start->isSameDay($end)) {
            return $start->translatedFormat('l, d F Y');
        }

        if ($start->isSameMonth($end)) {
            return $start->translatedFormat('d').' – '.$end->translatedFormat('d F Y');
        }

        return $start->translatedFormat('d M').' – '.$end->translatedFormat('d M Y');
    }

    public function getTimeRangeAttribute(): string
    {
        $time = $this->start_at->format('H:i');

        if ($this->end_at && $this->start_at->isSameDay($this->end_at)) {
            $time .= ' – '.$this->end_at->format('H:i');
        }

        return $time.' WIB';
    }
}
