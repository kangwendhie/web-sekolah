<?php

namespace App\Filament\Resources\Downloads;

use App\Filament\Resources\Downloads\Pages\ManageDownloads;
use App\Filament\Support\Fields;
use App\Models\Download;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DownloadResource extends Resource
{
    protected static ?string $model = Download::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowDownTray;

    protected static string|\UnitEnum|null $navigationGroup = 'Media';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'file unduhan';

    protected static ?string $pluralModelLabel = 'Unduhan';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('title')->label('Judul dokumen')->required()->maxLength(255),
            TextInput::make('category')
                ->label('Kategori')
                ->placeholder('Mis. Kurikulum, Formulir, Kalender')
                ->datalist(fn () => Download::query()->whereNotNull('category')->distinct()->pluck('category')->all())
                ->maxLength(100),
            Textarea::make('description')->label('Keterangan')->rows(2),
            FileUpload::make('file')
                ->label('File')
                ->required()
                ->disk('public')
                ->visibility('public')
                ->directory('downloads')
                ->storeFileNamesIn('file_name')
                ->acceptedFileTypes(Fields::DOCUMENT_TYPES)
                ->maxSize(20480)
                ->openable()
                ->downloadable()
                ->helperText('PDF, Word, Excel, PowerPoint, ZIP/RAR, teks, atau gambar. Maksimal 20 MB.'),
            Toggle::make('is_published')->label('Tampilkan di situs')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable()->sortable()->description(fn (Download $r) => $r->file_name),
                TextColumn::make('category')->label('Kategori')->badge()->color('gray')->placeholder('—'),
                TextColumn::make('download_count')->label('Diunduh')->numeric()->sortable()->suffix('×'),
                ToggleColumn::make('is_published')->label('Tampil'),
                TextColumn::make('created_at')->label('Diunggah')->date('d M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('category')->label('Kategori')
                    ->options(fn () => Download::query()->whereNotNull('category')->distinct()->pluck('category', 'category')->all()),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageDownloads::route('/')];
    }
}
