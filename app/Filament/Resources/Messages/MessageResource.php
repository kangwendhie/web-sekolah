<?php

namespace App\Filament\Resources\Messages;

use App\Filament\Resources\Messages\Pages\ManageMessages;
use App\Models\Message;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class MessageResource extends Resource
{
    protected static ?string $model = Message::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInbox;

    protected static string|\UnitEnum|null $navigationGroup = 'Kotak Masuk';

    protected static ?string $modelLabel = 'pesan';

    protected static ?string $pluralModelLabel = 'Pesan Masuk';

    protected static ?string $recordTitleAttribute = 'subject';

    public static function getNavigationBadge(): ?string
    {
        $count = Message::query()->unread()->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextEntry::make('name')->label('Nama'),
            TextEntry::make('created_at')->label('Diterima')->dateTime('l, d F Y H:i'),
            TextEntry::make('email')->label('Email')->copyable()->url(fn (Message $r) => 'mailto:'.$r->email),
            TextEntry::make('phone')->label('Telepon / WA')->placeholder('—')->copyable()
                ->url(fn (Message $r) => whatsapp_url($r->phone), shouldOpenInNewTab: true),
            TextEntry::make('subject')->label('Subjek')->columnSpanFull()->weight('bold'),
            TextEntry::make('message')->label('Pesan')->columnSpanFull()->prose()->extraAttributes(['style' => 'white-space: pre-line']),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordClasses(fn (Message $r) => $r->read_at ? null : 'font-semibold')
            ->columns([
                IconColumn::make('read_at')->label('')->boolean()
                    ->getStateUsing(fn (Message $r) => $r->read_at === null)
                    ->trueIcon(Heroicon::Envelope)->trueColor('primary')
                    ->falseIcon(Heroicon::OutlinedEnvelopeOpen)->falseColor('gray'),
                TextColumn::make('name')->label('Pengirim')->searchable()->description(fn (Message $r) => $r->email),
                TextColumn::make('subject')->label('Subjek')->searchable()->limit(50)
                    ->description(fn (Message $r) => str($r->message)->limit(70)),
                TextColumn::make('created_at')->label('Diterima')->since()->sortable()
                    ->tooltip(fn (Message $r) => $r->created_at->translatedFormat('d F Y H:i')),
            ])
            ->filters([
                TernaryFilter::make('read_at')->label('Status')->nullable()
                    ->trueLabel('Sudah dibaca')->falseLabel('Belum dibaca'),
            ])
            ->recordActions([
                ViewAction::make()->label('Baca')
                    ->mutateRecordDataUsing(function (array $data, Message $record): array {
                        $record->markAsRead();

                        return $data;
                    }),
                Action::make('reply')->label('Balas')->icon(Heroicon::OutlinedArrowUturnLeft)->color('gray')
                    ->url(fn (Message $r) => 'mailto:'.$r->email.'?subject='.rawurlencode('Re: '.$r->subject)),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markRead')->label('Tandai sudah dibaca')->icon(Heroicon::OutlinedEnvelopeOpen)
                        ->action(fn (Collection $records) => $records->each->markAsRead())
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageMessages::route('/')];
    }
}
