<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\SiteBackup;
use Database\Seeders\EssentialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BackupTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $editor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EssentialSeeder::class);
        $this->admin = User::query()->where('role', UserRole::Admin)->firstOrFail();
        $this->editor = User::factory()->create(['role' => UserRole::Editor]);
    }

    protected function tearDown(): void
    {
        foreach (glob(SiteBackup::directory().'/backup-*.zip') ?: [] as $file) {
            @unlink($file);
        }

        parent::tearDown();
    }

    private function fakeBackup(string $name = 'backup-2026-01-01-000000.zip'): string
    {
        file_put_contents(SiteBackup::directory().'/'.$name, 'ZIP');

        return $name;
    }

    public function test_absolute_path_rejects_traversal_and_bad_names(): void
    {
        $this->assertNull(SiteBackup::absolutePath('../../.env'));
        $this->assertNull(SiteBackup::absolutePath('catatan.txt'));
        $this->assertNull(SiteBackup::absolutePath('backup-tidak-ada.zip'));
    }

    public function test_guest_download_redirects_to_login(): void
    {
        $name = $this->fakeBackup();

        $this->get("/admin/backup/{$name}/unduh")
            ->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_editor_cannot_download_backup(): void
    {
        $name = $this->fakeBackup();

        $this->actingAs($this->editor)->get("/admin/backup/{$name}/unduh")->assertForbidden();
    }

    public function test_admin_can_download_backup(): void
    {
        $name = $this->fakeBackup();

        $this->actingAs($this->admin)
            ->get("/admin/backup/{$name}/unduh")
            ->assertOk()
            ->assertHeader('content-type', 'application/zip');
    }

    public function test_download_of_missing_backup_returns_404(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/backup/backup-9999-99-99-999999.zip/unduh')
            ->assertNotFound();
    }
}
