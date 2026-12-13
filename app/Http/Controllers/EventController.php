<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        return view('events.index', [
            'upcoming' => Event::query()->published()->upcoming()->get(),
            'past' => Event::query()->published()->past()->paginate(9, pageName: 'arsip'),
        ]);
    }

    public function show(Event $event): View
    {
        abort_unless($event->is_published, 404);

        return view('events.show', [
            'event' => $event,
            'upcoming' => Event::query()->published()->upcoming()->whereKeyNot($event->getKey())->take(4)->get(),
        ]);
    }
}
