<?php

namespace App\Models;

use App\Enums\TeacherType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'name', 'nip', 'type', 'position', 'subject', 'education', 'email', 'photo', 'bio', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'type' => TeacherType::class,
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order')->orderBy('name');
    }

    public function getPhotoUrlAttribute(): string
    {
        return media_url($this->photo) ?? avatar_placeholder($this->name);
    }
}
