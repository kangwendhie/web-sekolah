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
     * Jenis gambar yang boleh diunggah. SVG sengaja tidak diizinkan karena
     * dapat berisi skrip (XSS) saat dibuka langsung di browser.
     */
    public const IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    /**
     * Jenis dokumen yang boleh diunggah sebagai lampiran/unduhan. Daftar putih
     * ini mencegah berkas berbahaya (mis. .php, .html, .svg) masuk ke folder publik.
     */
    public const DOCUMENT_TYPES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/vnd.oasis.opendocument.text',
        'application/vnd.oasis.opendocument.spreadsheet',
        'application/vnd.oasis.opendocument.presentation',
        'application/zip',
        'application/x-zip-compressed',
        'application/vnd.rar',
        'application/x-rar-compressed',
        'text/plain',
        'text/csv',
        ...self::IMAGE_TYPES,
    ];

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
            ->acceptedFileTypes(self::IMAGE_TYPES)
            ->imageEditor()
            ->disk('public')
            ->visibility('public')
            ->directory($directory)
            ->maxSize(4096)
            ->helperText('Format JPG/PNG/WebP/GIF, maksimal 4 MB.');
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
