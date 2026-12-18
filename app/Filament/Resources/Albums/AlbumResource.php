<?php

namespace App\Filament\Resources\Albums;

use App\Filament\Resources\Albums\Pages\CreateAlbum;
use App\Filament\Resources\Albums\Pages\EditAlbum;
use App\Filament\Resources\Albums\Pages\ListAlbums;
use App\Filament\Support\Fields;
use App\Models\Album;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class AlbumResource extends Resource
{
    protected static ?string $model = Album::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|\UnitEnum|null $navigationGroup = 'Media';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'album';

    protected static ?string $pluralModelLabel = 'Galeri';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make('Album')->schema([
                        ...Fields::titleWithSlug('title', 'Judul album'),
                        Textarea::make('description')->label('Keterangan')->rows(3),
                    ]),
                    Section::make('Foto')
                        ->description('Unggah banyak foto sekaligus, lalu seret untuk mengurutkan.')
                        ->schema([
                            FileUpload::make('photos')
                                ->hiddenLabel()
                                ->image()
                                ->acceptedFileTypes(Fields::IMAGE_TYPES)
                                ->multiple()
                                ->reorderable()
                                ->appendFiles()
                                ->panelLayout('grid')
                                ->disk('public')
                                ->visibility('public')
                                ->directory('gallery')
                                ->maxSize(4096)
                                ->maxFiles(60),
                        ]),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Info')->schema([
                        Toggle::make('is_published')->label('Tampilkan di situs')->default(true),
                        DatePicker::make('date')->label('Tanggal kegiatan')->native(false)->displayFormat('d M Y')->default(now()),
                        TextInput::make('video_url')->label('Video YouTube (opsional)')->url()->placeholder('https://youtube.com/watch?v=...'),
                    ]),
                    Section::make('Sampul')->schema([
                        Fields::image('cover', 'gallery')->hiddenLabel()->helperText('Opsional. Jika kosong, foto pertama dipakai sebagai sampul.'),
                    ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date', 'desc')
            ->columns([
                ImageColumn::make('cover_image')->label('')->disk('public')->imageHeight(48)->imageWidth(64)->rounded()
                    ->getStateUsing(fn (Album $r) => $r->cover_image),
                TextColumn::make('title')->label('Album')->searchable()->sortable(),
                TextColumn::make('photo_count')->label('Jumlah foto')->getStateUsing(fn (Album $r) => $r->photo_count)->suffix(' foto'),
                TextColumn::make('date')->label('Tanggal')->date('d M Y')->sortable(),
                ToggleColumn::make('is_published')->label('Tampil'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAlbums::route('/'),
            'create' => CreateAlbum::route('/create'),
            'edit' => EditAlbum::route('/{record}/edit'),
        ];
    }
}
