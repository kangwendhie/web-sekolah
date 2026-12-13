<?php

namespace App\Filament\Resources\Announcements;

use App\Filament\Resources\Announcements\Pages\CreateAnnouncement;
use App\Filament\Resources\Announcements\Pages\EditAnnouncement;
use App\Filament\Resources\Announcements\Pages\ListAnnouncements;
use App\Filament\Support\Fields;
use App\Models\Announcement;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'pengumuman';

    protected static ?string $pluralModelLabel = 'Pengumuman';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Isi Pengumuman')
                    ->schema([
                        ...Fields::titleWithSlug(),
                        Fields::richEditor('body', 'Isi'),
                    ])
                    ->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Publikasi')->schema([
                        Toggle::make('is_published')->label('Tampilkan di situs')->default(true),
                        Toggle::make('is_pinned')->label('Sematkan di atas')->helperText('Pengumuman penting tampil paling atas & di bilah info beranda.'),
                        DateTimePicker::make('published_at')->label('Tanggal')->default(now())->native(false)->displayFormat('d M Y H:i'),
                    ]),
                    Section::make('Lampiran')->schema([
                        FileUpload::make('attachment')
                            ->hiddenLabel()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('announcements')
                            ->acceptedFileTypes(['application/pdf', 'image/*', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                            ->maxSize(10240)
                            ->openable()
                            ->downloadable()
                            ->helperText('PDF, gambar, Word, atau Excel. Maks 10 MB.'),
                    ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                IconColumn::make('is_pinned')->label('')->boolean()->trueIcon(Heroicon::Bookmark)->falseIcon(null)->trueColor('danger'),
                TextColumn::make('title')->label('Judul')->searchable()->sortable()->limit(70)->wrap(),
                IconColumn::make('attachment')->label('Lampiran')->boolean()->getStateUsing(fn (Announcement $r) => filled($r->attachment))->trueIcon(Heroicon::PaperClip)->falseIcon(null),
                ToggleColumn::make('is_published')->label('Tampil'),
                TextColumn::make('published_at')->label('Tanggal')->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_pinned')->label('Disematkan'),
                TernaryFilter::make('is_published')->label('Tampil'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnnouncements::route('/'),
            'create' => CreateAnnouncement::route('/create'),
            'edit' => EditAnnouncement::route('/{record}/edit'),
        ];
    }
}
