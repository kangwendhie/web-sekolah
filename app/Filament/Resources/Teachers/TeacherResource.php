<?php

namespace App\Filament\Resources\Teachers;

use App\Enums\TeacherType;
use App\Filament\Resources\Teachers\Pages\CreateTeacher;
use App\Filament\Resources\Teachers\Pages\EditTeacher;
use App\Filament\Resources\Teachers\Pages\ListTeachers;
use App\Filament\Support\Fields;
use App\Models\Teacher;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TeacherResource extends Resource
{
    protected static ?string $model = Teacher::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'Sekolah';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'guru/staf';

    protected static ?string $pluralModelLabel = 'Guru & Staf';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Data Diri')
                    ->schema([
                        TextInput::make('name')->label('Nama lengkap & gelar')->required()->maxLength(255),
                        Grid::make(2)->schema([
                            Select::make('type')->label('Jenis')->options(TeacherType::class)->default(TeacherType::Teacher)->required(),
                            TextInput::make('nip')->label('NIP / NUPTK')->maxLength(50),
                            TextInput::make('position')->label('Jabatan')->placeholder('Mis. Wali Kelas VII-A')->maxLength(255),
                            TextInput::make('subject')->label('Mata pelajaran')->placeholder('Mis. Matematika')->maxLength(255),
                            TextInput::make('education')->label('Pendidikan terakhir')->placeholder('Mis. S1 Pendidikan Matematika')->maxLength(255),
                            TextInput::make('email')->label('Email')->email()->maxLength(255),
                        ]),
                        Textarea::make('bio')->label('Profil singkat')->rows(3),
                    ])
                    ->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Foto')->schema([
                        Fields::image('photo', 'teachers')->hiddenLabel()->avatar()->imageEditorAspectRatioOptions(['1:1', '3:4']),
                    ]),
                    Section::make('Tampilan')->schema([
                        Toggle::make('is_active')->label('Aktif / tampilkan')->default(true),
                        TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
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
                ImageColumn::make('photo')->label('')->disk('public')->circular()->imageSize(40)
                    ->defaultImageUrl(fn (Teacher $r) => avatar_placeholder($r->name)),
                TextColumn::make('name')->label('Nama')->searchable()->sortable()->description(fn (Teacher $r) => $r->nip),
                TextColumn::make('type')->label('Jenis')->badge()->sortable(),
                TextColumn::make('position')->label('Jabatan')->searchable()->toggleable(),
                TextColumn::make('subject')->label('Mapel')->searchable()->toggleable(),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->filters([
                SelectFilter::make('type')->label('Jenis')->options(TeacherType::class),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTeachers::route('/'),
            'create' => CreateTeacher::route('/create'),
            'edit' => EditTeacher::route('/{record}/edit'),
        ];
    }
}
