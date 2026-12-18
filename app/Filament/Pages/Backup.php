<?php

/*
 * Web Sekolah — CMS website sekolah.
 *
 * Hak Cipta © 2026 kangwendhie. Seluruh hak dilindungi.
 * Dilarang menyalin, mengubah, atau mendistribusikan tanpa izin tertulis.
 *
 * @author kangwendhie
 */

namespace App\Filament\Pages;

use App\Support\SiteBackup;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Throwable;

class Backup extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCircleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Sistem';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Backup';

    protected static ?string $title = 'Backup Situs';

    protected static ?string $slug = 'backup';

    protected string $view = 'filament.pages.backup';

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('buat')
                ->label('Buat Backup Sekarang')
                ->icon(Heroicon::OutlinedPlus)
                ->requiresConfirmation()
                ->modalHeading('Buat backup baru?')
                ->modalDescription('Membuat satu berkas berisi basis data dan media. Proses bisa memakan waktu beberapa saat untuk situs dengan banyak foto.')
                ->modalSubmitActionLabel('Buat sekarang')
                ->action(function (): void {
                    try {
                        $name = SiteBackup::create();

                        Notification::make()
                            ->success()
                            ->title('Backup berhasil dibuat')
                            ->body($name)
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->danger()
                            ->title('Backup gagal')
                            ->body($e->getMessage())
                            ->persistent()
                            ->send();
                    }
                }),
        ];
    }

    public function deleteBackup(string $name): void
    {
        SiteBackup::delete($name);

        Notification::make()->success()->title('Backup dihapus')->send();
    }

    /** @return array<int, array{name: string, size: int, created_at: Carbon}> */
    public function getBackups(): array
    {
        return SiteBackup::all();
    }
}
