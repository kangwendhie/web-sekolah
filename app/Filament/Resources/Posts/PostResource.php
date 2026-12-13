<?php

namespace App\Filament\Resources\Posts;

use App\Enums\PostStatus;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Support\Fields;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'berita';

    protected static ?string $pluralModelLabel = 'Berita';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make('Konten')
                        ->schema([
                            ...Fields::titleWithSlug(),
                            Textarea::make('excerpt')
                                ->label('Ringkasan')
                                ->rows(2)
                                ->maxLength(300)
                                ->helperText('Opsional. Jika kosong, diambil dari awal isi berita.'),
                            Fields::richEditor('body', 'Isi Berita')->required(),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Publikasi')
                        ->schema([
                            ToggleButtons::make('status')
                                ->options(PostStatus::class)
                                ->default(PostStatus::Published)
                                ->inline()
                                ->required(),
                            DateTimePicker::make('published_at')
                                ->label('Tanggal terbit')
                                ->default(now())
                                ->native(false)
                                ->displayFormat('d M Y H:i')
                                ->helperText('Atur ke masa depan untuk menjadwalkan.'),
                            Select::make('category_id')
                                ->label('Kategori')
                                ->relationship('category', 'name')
                                ->searchable()
                                ->preload()
                                ->createOptionForm([
                                    TextInput::make('name')->label('Nama kategori')->required(),
                                ]),
                            Toggle::make('is_featured')
                                ->label('Jadikan berita utama')
                                ->helperText('Ditampilkan menonjol di beranda.'),
                        ]),
                    Section::make('Gambar Utama')
                        ->schema([
                            Fields::image('image', 'posts')->hiddenLabel()->imageEditorAspectRatioOptions(['16:9', '4:3', '1:1']),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->imageHeight(44)->imageWidth(72)->rounded(),
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(60)
                    ->description(fn (Post $record) => $record->category?->name),
                TextColumn::make('status')->badge()->sortable(),
                IconColumn::make('is_featured')->label('Utama')->boolean()->trueIcon(Heroicon::Star)->falseIcon(null)->trueColor('warning'),
                TextColumn::make('views')->label('Dilihat')->numeric()->sortable()->toggleable(),
                TextColumn::make('author.name')->label('Penulis')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('published_at')->label('Terbit')->dateTime('d M Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(PostStatus::class),
                SelectFilter::make('category_id')->label('Kategori')->relationship('category', 'name'),
                TernaryFilter::make('is_featured')->label('Berita utama'),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('Lihat')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (Post $record) => route('posts.show', $record))
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'excerpt'];
    }
}
