<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $q = trim(mb_substr((string) $request->query('q'), 0, 100));
        $results = collect();

        if (mb_strlen($q) >= 2) {
            $like = "%{$q}%";

            $results = collect()
                ->concat(Post::query()->published()->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('body', 'like', $like))
                    ->latest('published_at')->take(10)->get()
                    ->map(fn (Post $p) => ['type' => 'Berita', 'title' => $p->title, 'summary' => $p->summary, 'url' => route('posts.show', $p), 'date' => $p->published_at]))
                ->concat(Announcement::query()->published()->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('body', 'like', $like))
                    ->latestFirst()->take(10)->get()
                    ->map(fn (Announcement $a) => ['type' => 'Pengumuman', 'title' => $a->title, 'summary' => $a->summary, 'url' => route('announcements.show', $a), 'date' => $a->published_at]))
                ->concat(Event::query()->published()->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('description', 'like', $like))
                    ->orderByDesc('start_at')->take(10)->get()
                    ->map(fn (Event $e) => ['type' => 'Agenda', 'title' => $e->title, 'summary' => $e->summary, 'url' => route('events.show', $e), 'date' => $e->start_at]))
                ->concat(Page::query()->published()->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('body', 'like', $like))
                    ->take(10)->get()
                    ->map(fn (Page $p) => ['type' => 'Halaman', 'title' => $p->title, 'summary' => str(strip_tags((string) $p->body))->squish()->limit(140), 'url' => route('pages.show', $p), 'date' => null]));
        }

        return view('search', ['q' => $q, 'results' => $results]);
    }
}
