<?php

namespace App\Filament\Resources\Sliders;

use App\Filament\Resources\Sliders\Pages\ManageSliders;
use App\Filament\Support\Fields;
use App\Models\Slider;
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

class SliderResource extends Resource
{
    protected static ?string $model = Slider::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'Media';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'slide';

    protected static ?string $pluralModelLabel = 'Slider Beranda';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Judul')->maxLength(255)->columnSpanFull()
                ->helperText('Opsional. Kosongkan bila ingin menampilkan foto saja tanpa teks.'),
            Textarea::make('subtitle')->label('Subjudul')->rows(2)->maxLength(255)->columnSpanFull()
                ->helperText('Opsional. Tampil di bawah judul.'),
            Fields::image('image', 'sliders')
                ->required()
                ->imageEditorAspectRatioOptions(['16:9', '21:9'])
                ->helperText('Disarankan 1920×1080 px atau lebih lebar. Maks 4 MB.')
                ->columnSpanFull(),
            TextInput::make('button_text')->label('Teks tombol')->placeholder('Mis. Daftar Sekarang')->maxLength(50),
            TextInput::make('button_url')->label('Tautan tombol')->placeholder('/kontak atau https://...')->maxLength(255),
            TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
            Toggle::make('is_active')->label('Aktif')->default(true)->inline(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->imageHeight(56)->imageWidth(100)->rounded(),
                TextColumn::make('title')->label('Judul')->searchable()->placeholder('(tanpa judul)')->description(fn (Slider $r) => $r->subtitle)->wrap(),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSliders::route('/')];
    }
}
