<?php

namespace App\Filament\Resources\Events;

use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Filament\Support\Fields;
use App\Models\Event;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'agenda';

    protected static ?string $pluralModelLabel = 'Agenda';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Detail Kegiatan')
                    ->schema([
                        ...Fields::titleWithSlug('title', 'Nama kegiatan'),
                        Grid::make(2)->schema([
                            DateTimePicker::make('start_at')->label('Mulai')->required()->native(false)->displayFormat('d M Y H:i')->seconds(false),
                            DateTimePicker::make('end_at')->label('Selesai')->native(false)->displayFormat('d M Y H:i')->seconds(false)->afterOrEqual('start_at'),
                        ]),
                        TextInput::make('location')->label('Lokasi')->maxLength(255)->placeholder('Mis. Aula Sekolah'),
                        Fields::richEditor('description', 'Deskripsi'),
                    ])
                    ->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Publikasi')->schema([
                        Toggle::make('is_published')->label('Tampilkan di situs')->default(true),
                    ]),
                    Section::make('Poster / Gambar')->schema([
                        Fields::image('image', 'events')->hiddenLabel(),
                    ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('start_at', 'desc')
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->imageHeight(44)->imageWidth(44)->rounded(),
                TextColumn::make('title')->label('Kegiatan')->searchable()->sortable()->limit(60)->description(fn (Event $r) => $r->location),
                TextColumn::make('start_at')->label('Mulai')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('end_at')->label('Selesai')->dateTime('d M Y H:i')->toggleable(),
                ToggleColumn::make('is_published')->label('Tampil'),
            ])
            ->filters([
                Filter::make('upcoming')->label('Akan datang')->query(fn (Builder $q) => $q->where('start_at', '>=', now()->startOfDay())),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEvents::route('/'),
            'create' => CreateEvent::route('/create'),
            'edit' => EditEvent::route('/{record}/edit'),
        ];
    }
}
