<?php

namespace App\Http\Controllers;

use App\Enums\AchievementCategory;
use App\Enums\AchievementLevel;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function __invoke(Request $request): View
    {
        $level = AchievementLevel::tryFrom((string) $request->query('tingkat'));
        $category = AchievementCategory::tryFrom((string) $request->query('bidang'));

        return view('achievements.index', [
            'achievements' => Achievement::query()->published()
                ->when($level, fn ($q) => $q->where('level', $level))
                ->when($category, fn ($q) => $q->where('category', $category))
                ->latest('date')
                ->paginate(12)
                ->withQueryString(),
            'level' => $level,
            'category' => $category,
        ]);
    }
}
