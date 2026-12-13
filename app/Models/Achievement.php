<?php

namespace App\Models;

use App\Enums\AchievementCategory;
use App\Enums\AchievementLevel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'title', 'participant', 'rank', 'level', 'category', 'organizer', 'date', 'image', 'description', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'level' => AchievementLevel::class,
            'category' => AchievementCategory::class,
            'date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
