<?php

namespace App\Filament\Resources\Pages;

use App\Enums\PageMenu;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Support\Fields;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 5;

    protected static ?string $modelLabel = 'halaman';

    protected static ?string $pluralModelLabel = 'Halaman';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Konten Halaman')
                    ->description('Untuk halaman statis seperti Sejarah, Visi & Misi, Struktur Organisasi, Kurikulum, dll.')
                    ->schema([
                        ...Fields::titleWithSlug(),
                        Fields::richEditor('body', 'Isi Halaman'),
                    ])
                    ->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Menu & Publikasi')->schema([
                        Toggle::make('is_published')->label('Tampilkan di situs')->default(true),
                        Select::make('menu')
                            ->label('Tampilkan di menu')
                            ->options(PageMenu::class)
                            ->placeholder('— Tidak di menu —')
                            ->helperText('Halaman akan muncul sebagai sub-menu pada grup ini.'),
                        TextInput::make('sort_order')->label('Urutan di menu')->numeric()->default(0),
                    ]),
                    Section::make('Gambar Header')->schema([
                        Fields::image('image', 'pages')->hiddenLabel(),
                    ]),
                    Section::make('SEO')->collapsed()->schema([
                        Textarea::make('meta_description')->label('Deskripsi meta')->rows(3)->maxLength(255),
                    ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable()->sortable()->description(fn (Page $r) => '/halaman/'.$r->slug),
                TextColumn::make('menu')->label('Menu')->badge()->placeholder('—'),
                ToggleColumn::make('is_published')->label('Tampil'),
                TextColumn::make('updated_at')->label('Diperbarui')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('menu')->options(PageMenu::class),
            ])
            ->recordActions([
                Action::make('view')->label('Lihat')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Page $record) => route('pages.show', $record))->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
