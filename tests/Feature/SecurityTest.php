<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\Downloads\Pages\ManageDownloads;
use App\Models\Download;
use App\Models\Setting;
use App\Models\User;
use App\Support\SiteBackup;
use Database\Seeders\EssentialSeeder;
use Filament\Actions\CreateAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EssentialSeeder::class);
        $this->admin = User::query()->where('role', UserRole::Admin)->firstOrFail();
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeaderMissing('Strict-Transport-Security')
            ->assertHeaderMissing('X-Powered-By');

        $this->assertStringContainsString("frame-ancestors 'self'", $this->get('/')->headers->get('Content-Security-Policy'));
    }

    public function test_hsts_is_sent_over_https(): void
    {
        $this->get('https://localhost/')
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000');
    }

    public function test_dangerous_upload_is_rejected_on_server(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $shell = UploadedFile::fake()->createWithContent('laporan.pdf.php', '<?php system($_GET["c"]);');

        Livewire::test(ManageDownloads::class)
            ->callAction(TestAction::make(CreateAction::class), data: [
                'title' => 'Uji berkas berbahaya',
                'file' => $shell,
            ])
            ->assertHasFormErrors(['file']);

        $this->assertSame(0, Download::query()->count());
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_pdf_upload_is_accepted(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $pdf = UploadedFile::fake()->createWithContent('kalender.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n");

        Livewire::test(ManageDownloads::class)
            ->callAction(TestAction::make(CreateAction::class), data: [
                'title' => 'Kalender akademik',
                'file' => $pdf,
            ])
            ->assertHasNoFormErrors();

        $this->assertSame(1, Download::query()->count());
        $this->assertStringEndsWith('.pdf', Download::query()->value('file'));
    }

    public function test_upload_folder_blocks_script_execution(): void
    {
        $htaccess = storage_path('app/public/.htaccess');

        $this->assertFileExists($htaccess);
        $this->assertStringContainsString('Require all denied', file_get_contents($htaccess));
        $this->assertMatchesRegularExpression('/php\[0-9\]\?/', file_get_contents($htaccess));
    }

    public function test_inactive_admin_loses_admin_rights(): void
    {
        $this->admin->update(['is_active' => false]);
        $name = 'backup-2026-01-01-000000.zip';
        file_put_contents(SiteBackup::directory().'/'.$name, 'zip');

        try {
            $this->actingAs($this->admin)->get(route('backup.download', $name))->assertForbidden();
        } finally {
            SiteBackup::delete($name);
        }
    }

    public function test_inactive_user_does_not_bypass_maintenance(): void
    {
        Setting::setMany(['maintenance_mode' => true]);
        $this->admin->update(['is_active' => false]);

        $this->actingAs($this->admin)->get('/')->assertStatus(503);
    }

    public function test_search_is_rate_limited(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->get('/cari?q=sekolah')->assertOk();
        }

        $this->get('/cari?q=sekolah')->assertStatus(429);
    }
}
