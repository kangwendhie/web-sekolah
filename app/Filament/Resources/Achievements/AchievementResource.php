<?php

namespace App\Filament\Resources\Achievements;

use App\Enums\AchievementCategory;
use App\Enums\AchievementLevel;
use App\Filament\Resources\Achievements\Pages\ManageAchievements;
use App\Filament\Support\Fields;
use App\Models\Achievement;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AchievementResource extends Resource
{
    protected static ?string $model = Achievement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTrophy;

    protected static string|\UnitEnum|null $navigationGroup = 'Sekolah';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'prestasi';

    protected static ?string $pluralModelLabel = 'Prestasi';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Nama lomba / prestasi')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('rank')->label('Peringkat')->placeholder('Mis. Juara 1, Medali Emas')->maxLength(100),
            TextInput::make('participant')->label('Nama peserta / tim')->maxLength(255),
            Select::make('level')->label('Tingkat')->options(AchievementLevel::class)->default(AchievementLevel::Regency)->required(),
            Select::make('category')->label('Bidang')->options(AchievementCategory::class)->default(AchievementCategory::Academic)->required(),
            TextInput::make('organizer')->label('Penyelenggara')->maxLength(255),
            DatePicker::make('date')->label('Tanggal')->native(false)->displayFormat('d M Y')->default(now()),
            Textarea::make('description')->label('Keterangan')->rows(3)->columnSpanFull(),
            Fields::image('image', 'achievements', 'Foto'),
            Toggle::make('is_published')->label('Tampilkan di situs')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date', 'desc')
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->imageSize(44)->rounded(),
                TextColumn::make('title')->label('Prestasi')->searchable()->sortable()->wrap()
                    ->description(fn (Achievement $r) => collect([$r->rank, $r->participant])->filter()->join(' · ')),
                TextColumn::make('level')->label('Tingkat')->badge()->sortable(),
                TextColumn::make('category')->label('Bidang')->badge()->color('gray'),
                TextColumn::make('date')->label('Tanggal')->date('d M Y')->sortable(),
                ToggleColumn::make('is_published')->label('Tampil'),
            ])
            ->filters([
                SelectFilter::make('level')->label('Tingkat')->options(AchievementLevel::class),
                SelectFilter::make('category')->label('Bidang')->options(AchievementCategory::class),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageAchievements::route('/')];
    }
}
