<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Messages\MessageResource;
use App\Models\Message;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestMessages extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected static ?string $heading = 'Pesan terbaru';

    public function table(Table $table): Table
    {
        return $table
            ->query(Message::query()->latest()->limit(5))
            ->paginated(false)
            ->columns([
                TextColumn::make('name')->label('Pengirim')->weight(fn (Message $r) => $r->read_at ? null : 'bold')
                    ->description(fn (Message $r) => str($r->subject)->limit(40)),
                TextColumn::make('created_at')->label('')->since()->color('gray')->alignEnd(),
            ])
            ->headerActions([
                Action::make('all')->label('Lihat semua')->link()->url(MessageResource::getUrl()),
            ])
            ->emptyStateHeading('Belum ada pesan');
    }
}
