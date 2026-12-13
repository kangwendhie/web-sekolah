<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AchievementLevel: string implements HasColor, HasLabel
{
    case School = 'sekolah';
    case District = 'kecamatan';
    case Regency = 'kabupaten';
    case Province = 'provinsi';
    case National = 'nasional';
    case International = 'internasional';

    public function getLabel(): string
    {
        return match ($this) {
            self::School => 'Sekolah',
            self::District => 'Kecamatan',
            self::Regency => 'Kabupaten/Kota',
            self::Province => 'Provinsi',
            self::National => 'Nasional',
            self::International => 'Internasional',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::School, self::District => 'gray',
            self::Regency => 'info',
            self::Province => 'primary',
            self::National => 'warning',
            self::International => 'danger',
        };
    }
}
