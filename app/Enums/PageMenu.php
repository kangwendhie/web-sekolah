<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Grup menu navigasi tempat sebuah halaman statis ditampilkan.
 */
enum PageMenu: string implements HasLabel
{
    case Profile = 'profil';
    case Academic = 'akademik';
    case Student = 'kesiswaan';
    case Admission = 'spmb';

    public function getLabel(): string
    {
        return match ($this) {
            self::Profile => 'Profil',
            self::Academic => 'Akademik',
            self::Student => 'Kesiswaan',
            self::Admission => 'SPMB',
        };
    }
}
