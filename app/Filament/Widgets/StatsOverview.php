<?php

namespace App\Filament\Widgets;

use App\Models\Achievement;
use App\Models\Event;
use App\Models\Message;
use App\Models\Post;
use App\Models\Teacher;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $unread = Message::query()->unread()->count();

        return [
            Stat::make('Berita terbit', Post::query()->published()->count())
                ->description(number_format((int) Post::query()->sum('views'), 0, ',', '.').' total dibaca')
                ->descriptionIcon(Heroicon::OutlinedEye)
                ->icon(Heroicon::OutlinedNewspaper)
                ->color('primary'),
            Stat::make('Guru & staf aktif', Teacher::query()->where('is_active', true)->count())
                ->icon(Heroicon::OutlinedUserGroup)
                ->color('success'),
            Stat::make('Agenda mendatang', Event::query()->published()->upcoming()->count())
                ->description(Achievement::query()->published()->count().' prestasi tercatat')
                ->descriptionIcon(Heroicon::OutlinedTrophy)
                ->icon(Heroicon::OutlinedCalendarDays)
                ->color('warning'),
            Stat::make('Pesan belum dibaca', $unread)
                ->icon(Heroicon::OutlinedInbox)
                ->color($unread > 0 ? 'danger' : 'gray'),
        ];
    }
}
