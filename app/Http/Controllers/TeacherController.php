<?php

namespace App\Http\Controllers;

use App\Enums\TeacherType;
use App\Models\Teacher;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function __invoke(): View
    {
        $teachers = Teacher::query()->active()->get();

        return view('teachers.index', [
            'groups' => collect(TeacherType::cases())
                ->mapWithKeys(fn (TeacherType $type) => [$type->getLabel() => $teachers->where('type', $type)->values()])
                ->filter(fn ($items) => $items->isNotEmpty()),
            'total' => $teachers->count(),
        ]);
    }
}
