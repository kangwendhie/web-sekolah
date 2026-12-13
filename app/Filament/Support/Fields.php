<?php

namespace App\Filament\Support;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

/**
 * Field form yang dipakai berulang di banyak resource admin.
 */
class Fields
{
    /**
     * Pasangan judul + slug: slug terisi otomatis saat judul diketik
     * (selama slug belum diubah manual).
     *
     * @return array<int, TextInput>
     */
    public static function titleWithSlug(string $name = 'title', string $label = 'Judul'): array
    {
        return [
            TextInput::make($name)
                ->label($label)
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                    if (blank($get('slug')) || $get('slug') === Str::slug((string) $old)) {
                        $set('slug', Str::slug((string) $state));
                    }
                }),
            TextInput::make('slug')
                ->label('Slug (URL)')
                ->helperText('Terisi otomatis dari judul. Hanya huruf kecil, angka, dan tanda hubung.')
                ->maxLength(255)
                ->alphaDash()
                ->unique(ignoreRecord: true),
        ];
    }

    public static function image(string $name = 'image', string $directory = 'images', string $label = 'Gambar'): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->image()
            ->imageEditor()
            ->disk('public')
            ->visibility('public')
            ->directory($directory)
            ->maxSize(4096)
            ->helperText('Format JPG/PNG/WebP, maksimal 4 MB.');
    }

    public static function richEditor(string $name = 'body', string $label = 'Isi'): RichEditor
    {
        return RichEditor::make($name)
            ->label($label)
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsVisibility('public')
            ->fileAttachmentsDirectory('editor')
            ->toolbarButtons([
                ['bold', 'italic', 'underline', 'strike', 'link'],
                ['h2', 'h3'],
                ['alignStart', 'alignCenter', 'alignEnd'],
                ['blockquote', 'bulletList', 'orderedList', 'table'],
                ['attachFiles', 'horizontalRule'],
                ['undo', 'redo'],
            ])
            ->columnSpanFull();
    }
}
