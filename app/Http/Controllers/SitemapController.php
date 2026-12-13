<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'lastmod' => null],
            ...collect(['posts.index', 'announcements.index', 'events.index', 'albums.index', 'teachers.index',
                'achievements.index', 'extracurriculars.index', 'facilities.index', 'downloads.index', 'contact', 'greeting'])
                ->map(fn ($name) => ['loc' => route($name), 'lastmod' => null]),
        ])
            ->concat(Page::query()->published()->get()->map(fn ($m) => ['loc' => route('pages.show', $m), 'lastmod' => $m->updated_at]))
            ->concat(Post::query()->published()->latest('published_at')->get()->map(fn ($m) => ['loc' => route('posts.show', $m), 'lastmod' => $m->updated_at]))
            ->concat(Announcement::query()->published()->get()->map(fn ($m) => ['loc' => route('announcements.show', $m), 'lastmod' => $m->updated_at]))
            ->concat(Event::query()->published()->get()->map(fn ($m) => ['loc' => route('events.show', $m), 'lastmod' => $m->updated_at]))
            ->concat(Album::query()->published()->get()->map(fn ($m) => ['loc' => route('albums.show', $m), 'lastmod' => $m->updated_at]));

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}
