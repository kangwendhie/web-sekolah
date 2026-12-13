<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Download extends Model
{
    protected $fillable = ['title', 'description', 'category', 'file', 'file_name', 'download_count', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function getExtensionAttribute(): string
    {
        return strtoupper(pathinfo($this->file_name ?: $this->file, PATHINFO_EXTENSION)) ?: 'FILE';
    }

    public function getFileSizeAttribute(): ?string
    {
        $disk = Storage::disk('public');

        if (! $this->file || ! $disk->exists($this->file)) {
            return null;
        }

        $bytes = $disk->size($this->file);
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = $bytes > 0 ? (int) floor(log($bytes, 1024)) : 0;

        return round($bytes / (1024 ** $i), 1).' '.$units[$i];
    }
}
