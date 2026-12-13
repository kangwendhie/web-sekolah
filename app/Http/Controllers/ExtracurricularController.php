<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use Illuminate\View\View;

class ExtracurricularController extends Controller
{
    public function index(): View
    {
        return view('extracurriculars.index', [
            'extracurriculars' => Extracurricular::query()->active()->get(),
        ]);
    }

    public function show(Extracurricular $extracurricular): View
    {
        abort_unless($extracurricular->is_active, 404);

        return view('extracurriculars.show', [
            'item' => $extracurricular,
            'others' => Extracurricular::query()->active()->whereKeyNot($extracurricular->getKey())->take(4)->get(),
        ]);
    }
}
