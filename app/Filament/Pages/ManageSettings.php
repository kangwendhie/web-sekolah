<?php

/*
 * Web Sekolah — CMS website sekolah.
 *
 * Hak Cipta © 2026 kangwendhie. Seluruh hak dilindungi.
 * Dilarang menyalin, mengubah, atau mendistribusikan tanpa izin tertulis.
 *
 * @author kangwendhie
 */

namespace App\Filament\Pages;

use App\Filament\Support\Fields;
use App\Models\Setting;
use App\Support\Theme;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * Pengaturan identitas & tampilan situs, disimpan di tabel `settings`.
 *
 * @property-read Schema $form
 */
class ManageSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Sistem';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $title = 'Pengaturan Situs';

    protected static ?string $slug = 'pengaturan';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function mount(): void
    {
        $this->form->fill(Setting::allCached());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('settings')
                    ->persistTabInQueryString()
                    ->tabs([
                        $this->generalTab(),
                        $this->contactTab(),
                        $this->homeTab(),
                        $this->principalTab(),
                        $this->admissionTab(),
                        $this->appearanceTab(),
                        $this->maintenanceTab(),
                    ]),
            ]);
    }

    protected function generalTab(): Tab
    {
        return Tab::make('Identitas')
            ->icon(Heroicon::OutlinedAcademicCap)
            ->schema([
                Grid::make(2)->schema([
                    TextInput::make('school_name')->label('Nama sekolah')->required()->maxLength(120),
                    TextInput::make('school_tagline')->label('Slogan / tagline')->maxLength(160),
                    Select::make('school_level')->label('Jenjang')->options([
                        'TK' => 'TK / PAUD', 'SD' => 'SD / MI', 'SMP' => 'SMP / MTs', 'SMA' => 'SMA / MA', 'SMK' => 'SMK',
                    ]),
                    TextInput::make('school_npsn')->label('NPSN')->maxLength(20),
                    TextInput::make('school_accreditation')->label('Akreditasi')->placeholder('Mis. A (Unggul)')->maxLength(40),
                    TextInput::make('founded_year')->label('Tahun berdiri')->numeric()->minValue(1800)->maxValue((int) date('Y')),
                ]),
                Grid::make(2)->schema([
                    FileUpload::make('logo')->label('Logo')->image()->acceptedFileTypes(Fields::IMAGE_TYPES)->disk('public')->visibility('public')->directory('settings')
                        ->maxSize(2048)->helperText('PNG transparan, rasio persegi disarankan.'),
                    FileUpload::make('favicon')->label('Favicon')->image()
                        ->acceptedFileTypes([...Fields::IMAGE_TYPES, 'image/x-icon', 'image/vnd.microsoft.icon'])->disk('public')->visibility('public')->directory('settings')
                        ->maxSize(512)->helperText('Ikon tab browser, 64×64 px.'),
                ]),
                Textarea::make('footer_about')->label('Deskripsi singkat (footer & SEO)')->rows(3)->maxLength(300),
                TextInput::make('meta_keywords')->label('Kata kunci SEO')->placeholder('sekolah, pendidikan, nama kota')->maxLength(255),
            ]);
    }

    protected function contactTab(): Tab
    {
        return Tab::make('Kontak & Sosial')
            ->icon(Heroicon::OutlinedPhone)
            ->schema([
                Section::make('Kontak')->columns(2)->schema([
                    Textarea::make('address')->label('Alamat lengkap')->rows(2)->columnSpanFull(),
                    TextInput::make('phone')->label('Telepon')->tel(),
                    TextInput::make('whatsapp')->label('WhatsApp')->tel()->placeholder('08xxxxxxxxxx'),
                    TextInput::make('email')->label('Email')->email(),
                    TextInput::make('office_hours')->label('Jam layanan')->placeholder('Senin – Jumat, 07.00 – 15.00'),
                    Textarea::make('map_embed')
                        ->label('Google Maps (embed)')
                        ->rows(3)
                        ->columnSpanFull()
                        ->helperText('Di Google Maps: Bagikan › Sematkan peta › Salin HTML, lalu tempel di sini.'),
                ]),
                Section::make('Media Sosial')->columns(2)->schema([
                    TextInput::make('social_facebook')->label('Facebook')->url()->prefixIcon(Heroicon::OutlinedLink),
                    TextInput::make('social_instagram')->label('Instagram')->url()->prefixIcon(Heroicon::OutlinedLink),
                    TextInput::make('social_youtube')->label('YouTube')->url()->prefixIcon(Heroicon::OutlinedLink),
                    TextInput::make('social_tiktok')->label('TikTok')->url()->prefixIcon(Heroicon::OutlinedLink),
                    TextInput::make('social_x')->label('X (Twitter)')->url()->prefixIcon(Heroicon::OutlinedLink),
                ]),
            ]);
    }

    protected function homeTab(): Tab
    {
        return Tab::make('Beranda')
            ->icon(Heroicon::OutlinedHome)
            ->schema([
                Section::make('Hero')
                    ->description('Ditampilkan jika belum ada slide aktif di menu Slider Beranda.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('hero_title')->label('Judul besar')->maxLength(120),
                        TextInput::make('hero_subtitle')->label('Subjudul')->maxLength(255),
                        FileUpload::make('hero_image')->label('Gambar latar')->image()->acceptedFileTypes(Fields::IMAGE_TYPES)->disk('public')->visibility('public')
                            ->directory('settings')->maxSize(4096)->columnSpanFull(),
                    ]),
                Section::make('Profil Singkat')->schema([
                    Textarea::make('about_short')->label('Tentang sekolah')->rows(4)->maxLength(800),
                    Textarea::make('vision')->label('Visi')->rows(2)->maxLength(500),
                    Textarea::make('mission')->label('Misi')->rows(5)->helperText('Satu poin misi per baris.'),
                ]),
                Section::make('Angka Statistik')
                    ->description('Kosongkan Guru/Prestasi agar dihitung otomatis dari data.')
                    ->columns(4)
                    ->schema([
                        TextInput::make('stat_students')->label('Jumlah siswa')->numeric()->minValue(0),
                        TextInput::make('stat_teachers')->label('Guru & staf')->numeric()->minValue(0),
                        TextInput::make('stat_classes')->label('Rombel / kelas')->numeric()->minValue(0),
                        TextInput::make('stat_achievements')->label('Prestasi')->numeric()->minValue(0),
                    ]),
            ]);
    }

    protected function principalTab(): Tab
    {
        return Tab::make('Kepala Sekolah')
            ->icon(Heroicon::OutlinedUser)
            ->schema([
                Grid::make(3)->schema([
                    FileUpload::make('principal_photo')->label('Foto')->image()->acceptedFileTypes(Fields::IMAGE_TYPES)->avatar()->imageEditor()
                        ->disk('public')->visibility('public')->directory('settings')->maxSize(2048),
                    Grid::make(1)->columnSpan(2)->schema([
                        TextInput::make('principal_name')->label('Nama & gelar')->maxLength(120),
                        TextInput::make('principal_title')->label('Jabatan')->default('Kepala Sekolah')->maxLength(80),
                    ]),
                ]),
                Textarea::make('principal_greeting')->label('Kata sambutan')->rows(8)
                    ->helperText('Paragraf dipisahkan dengan baris kosong. Ringkasan tampil di beranda.'),
            ]);
    }

    protected function admissionTab(): Tab
    {
        return Tab::make('SPMB')
            ->icon(Heroicon::OutlinedClipboardDocumentCheck)
            ->schema([
                Toggle::make('spmb_active')->label('Tampilkan banner Penerimaan Murid Baru (SPMB)')->live(),
                Grid::make(2)->visible(fn ($get) => (bool) $get('spmb_active'))->schema([
                    TextInput::make('spmb_title')->label('Judul')->default('Penerimaan Murid Baru')->maxLength(120),
                    TextInput::make('spmb_year')->label('Tahun ajaran')->placeholder('2027/2028')->maxLength(20),
                    Textarea::make('spmb_description')->label('Deskripsi singkat')->rows(2)->maxLength(300)->columnSpanFull(),
                    TextInput::make('spmb_url')->label('Tautan pendaftaran')->placeholder('https://... atau /halaman/spmb')->maxLength(255),
                    DatePicker::make('spmb_deadline')->label('Batas pendaftaran')->native(false)->displayFormat('d M Y'),
                ]),
            ]);
    }

    protected function appearanceTab(): Tab
    {
        return Tab::make('Tampilan & SEO')
            ->icon(Heroicon::OutlinedSwatch)
            ->schema([
                Select::make('theme_color')->label('Warna tema situs')->options(Theme::options())->default('blue')->required()->native(false),
                Textarea::make('meta_description')->label('Deskripsi meta (Google)')->rows(2)->maxLength(160)
                    ->helperText('Maks. 160 karakter. Jika kosong, memakai deskripsi singkat.'),
                TextInput::make('google_analytics_id')->label('Google Analytics ID')->placeholder('G-XXXXXXXXXX')
                    ->regex('/^G-[A-Z0-9]+$/')->maxLength(20),
            ]);
    }

    protected function maintenanceTab(): Tab
    {
        return Tab::make('Pemeliharaan')
            ->icon(Heroicon::OutlinedWrenchScrewdriver)
            ->schema([
                Section::make('Mode Pemeliharaan')
                    ->description('Saat aktif, pengunjung melihat halaman "sedang dalam perbaikan". Halaman login dan panel admin tetap bisa dibuka, dan Anda yang sudah login tetap bisa melihat situs.')
                    ->schema([
                        Toggle::make('maintenance_mode')
                            ->label('Aktifkan mode pemeliharaan')
                            ->helperText('Bila jadwal diisi, pemeliharaan hanya berlaku di antara waktu mulai dan selesai. Setelah waktu selesai lewat, situs otomatis kembali normal.')
                            ->live(),
                        Grid::make(2)
                            ->visible(fn ($get) => (bool) $get('maintenance_mode'))
                            ->schema([
                                DateTimePicker::make('maintenance_starts_at')
                                    ->label('Mulai (opsional)')
                                    ->seconds(false)
                                    ->helperText('Kosongkan untuk mulai sekarang juga.'),
                                DateTimePicker::make('maintenance_ends_at')
                                    ->label('Selesai (opsional)')
                                    ->seconds(false)
                                    ->after(fn ($get) => filled($get('maintenance_starts_at')) ? 'maintenance_starts_at' : 'now')
                                    ->rule('after:now')
                                    ->validationMessages([
                                        'after' => 'Waktu selesai harus setelah waktu mulai dan belum lewat.',
                                    ])
                                    ->helperText('Kosongkan bila ingin mematikan sendiri secara manual.'),
                            ]),
                        Textarea::make('maintenance_message')
                            ->label('Pesan untuk pengunjung (opsional)')
                            ->rows(3)
                            ->maxLength(500)
                            ->placeholder('Mis. Kami sedang memperbarui data PPDB.')
                            ->visible(fn ($get) => (bool) $get('maintenance_mode')),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Simpan Pengaturan')->submit('save')->keyBindings(['mod+s']),
                    ])->sticky(),
                ]),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        if (filled($data['map_embed'] ?? null) && preg_match('/src="([^"]+)"/', $data['map_embed'], $m)) {
            $data['map_embed'] = html_entity_decode($m[1]);
        }

        // Mematikan mode pemeliharaan juga menghapus jadwalnya.
        if (empty($data['maintenance_mode'])) {
            $data['maintenance_starts_at'] = null;
            $data['maintenance_ends_at'] = null;
        }

        Setting::setMany($data);

        $this->form->fill(Setting::allCached());

        Notification::make()->success()->title('Pengaturan tersimpan')->send();
    }
}
