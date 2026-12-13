<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function __invoke(): View
    {
        return view('facilities.index', [
            'facilities' => Facility::query()->active()->get(),
        ]);
    }
}
