<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\View\View;

class AlbumController extends Controller
{
    public function index(): View
    {
        return view('albums.index', [
            'albums' => Album::query()->published()->latest('date')->paginate(12),
        ]);
    }

    public function show(Album $album): View
    {
        abort_unless($album->is_published, 404);

        return view('albums.show', [
            'album' => $album,
            'others' => Album::query()->published()->whereKeyNot($album->getKey())->latest('date')->take(3)->get(),
        ]);
    }
}
