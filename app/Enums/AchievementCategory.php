<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AchievementCategory: string implements HasLabel
{
    case Academic = 'akademik';
    case NonAcademic = 'non-akademik';

    public function getLabel(): string
    {
        return match ($this) {
            self::Academic => 'Akademik',
            self::NonAcademic => 'Non-Akademik',
        };
    }
}
