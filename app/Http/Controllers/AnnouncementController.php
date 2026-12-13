<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('announcements.index', [
            'announcements' => Announcement::query()->published()->latestFirst()->paginate(10),
        ]);
    }

    public function show(Announcement $announcement): View
    {
        abort_unless(Announcement::query()->published()->whereKey($announcement->getKey())->exists(), 404);

        return view('announcements.show', [
            'announcement' => $announcement,
            'others' => Announcement::query()->published()->whereKeyNot($announcement->getKey())->latestFirst()->take(5)->get(),
        ]);
    }
}
