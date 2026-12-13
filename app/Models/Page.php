<?php

namespace App\Models;

use App\Enums\PageMenu;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasSlug;

    protected $fillable = ['title', 'slug', 'body', 'image', 'menu', 'sort_order', 'is_published', 'meta_description'];

    protected function casts(): array
    {
        return [
            'menu' => PageMenu::class,
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
