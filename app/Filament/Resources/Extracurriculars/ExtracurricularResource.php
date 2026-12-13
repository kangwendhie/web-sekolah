<?php

namespace App\Filament\Resources\Extracurriculars;

use App\Filament\Resources\Extracurriculars\Pages\ManageExtracurriculars;
use App\Filament\Support\Fields;
use App\Models\Extracurricular;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ExtracurricularResource extends Resource
{
    protected static ?string $model = Extracurricular::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|\UnitEnum|null $navigationGroup = 'Sekolah';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'ekstrakurikuler';

    protected static ?string $pluralModelLabel = 'Ekstrakurikuler';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            ...Fields::titleWithSlug('name', 'Nama ekstrakurikuler'),
            TextInput::make('coach')->label('Pembina / pelatih')->maxLength(255),
            TextInput::make('schedule')->label('Jadwal')->placeholder('Mis. Jumat, 14.00 – 16.00')->maxLength(255),
            Textarea::make('description')->label('Deskripsi')->rows(4)->columnSpanFull(),
            Fields::image('image', 'extracurriculars', 'Foto'),
            TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
            Toggle::make('is_active')->label('Aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->imageSize(44)->rounded(),
                TextColumn::make('name')->label('Nama')->searchable()->sortable(),
                TextColumn::make('coach')->label('Pembina')->toggleable(),
                TextColumn::make('schedule')->label('Jadwal')->toggleable(),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageExtracurriculars::route('/')];
    }
}
