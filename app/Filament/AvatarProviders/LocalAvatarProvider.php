<?php

namespace App\Filament\AvatarProviders;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

/**
 * Avatar inisial berbasis SVG lokal, menggantikan layanan ui-avatars.com
 * agar nama pengguna tidak dikirim ke pihak ketiga.
 */
class LocalAvatarProvider implements AvatarProvider
{
    public function get(Model|Authenticatable $record): string
    {
        return avatar_placeholder(Filament::getNameForDefaultAvatar($record));
    }
}
