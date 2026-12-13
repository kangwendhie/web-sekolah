<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasSlug;

    protected $fillable = ['title', 'slug', 'description', 'cover', 'photos', 'video_url', 'date', 'is_published'];

    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function getCoverImageAttribute(): ?string
    {
        return $this->cover ?: ($this->photos[0] ?? null);
    }

    public function getPhotoCountAttribute(): int
    {
        return count($this->photos ?? []);
    }

    /** ID video YouTube dari URL apa pun (watch, youtu.be, shorts, embed). */
    public function getYoutubeIdAttribute(): ?string
    {
        if (! $this->video_url) {
            return null;
        }

        preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([\w-]{11})~', $this->video_url, $m);

        return $m[1] ?? null;
    }
}
