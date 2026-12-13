<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TeacherType: string implements HasColor, HasLabel
{
    case Leader = 'pimpinan';
    case Teacher = 'guru';
    case Staff = 'staf';

    public function getLabel(): string
    {
        return match ($this) {
            self::Leader => 'Pimpinan',
            self::Teacher => 'Guru',
            self::Staff => 'Tenaga Kependidikan',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Leader => 'warning',
            self::Teacher => 'primary',
            self::Staff => 'gray',
        };
    }
}
