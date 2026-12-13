<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(Page $page): View
    {
        abort_unless($page->is_published, 404);

        return view('pages.show', [
            'page' => $page,
            'siblings' => $page->menu
                ? Page::query()->published()->where('menu', $page->menu)->orderBy('sort_order')->get()
                : collect(),
        ]);
    }

    public function greeting(): View
    {
        return view('pages.greeting');
    }
}
