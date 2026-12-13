<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Album;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Extracurricular;
use App\Models\Post;
use App\Models\Slider;
use App\Models\Teacher;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $posts = Post::query()->published()->with('category')
            ->orderByDesc('is_featured')->latest('published_at')->take(4)->get();

        return view('home', [
            'sliders' => Slider::query()->active()->get(),
            'posts' => $posts,
            'announcements' => Announcement::query()->published()->latestFirst()->take(4)->get(),
            'pinned' => Announcement::query()->published()->where('is_pinned', true)->latestFirst()->take(3)->get(),
            'events' => Event::query()->published()->upcoming()->take(4)->get(),
            'extracurriculars' => Extracurricular::query()->active()->take(8)->get(),
            'achievements' => Achievement::query()->published()->latest('date')->take(4)->get(),
            'albums' => Album::query()->published()->latest('date')->take(5)->get(),
            'testimonials' => Testimonial::query()->active()->take(6)->get(),
            'stats' => [
                ['label' => 'Peserta Didik', 'value' => (int) setting('stat_students', 0), 'icon' => 'heroicon-o-users'],
                ['label' => 'Guru & Staf', 'value' => (int) setting('stat_teachers', Teacher::query()->where('is_active', true)->count()), 'icon' => 'heroicon-o-academic-cap'],
                ['label' => 'Rombongan Belajar', 'value' => (int) setting('stat_classes', 0), 'icon' => 'heroicon-o-building-office-2'],
                ['label' => 'Prestasi', 'value' => (int) setting('stat_achievements', Achievement::query()->published()->count()), 'icon' => 'heroicon-o-trophy'],
            ],
        ]);
    }
}
