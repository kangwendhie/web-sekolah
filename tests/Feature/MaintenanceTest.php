<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\EssentialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaintenanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EssentialSeeder::class);
    }

    private function enableMaintenance(?string $message = null): void
    {
        Setting::setMany(['maintenance_mode' => true, 'maintenance_message' => $message]);
    }

    public function test_visitor_sees_maintenance_page_when_enabled(): void
    {
        $this->enableMaintenance('Kembali pukul 20.00 WIB.');

        $this->get('/')
            ->assertStatus(503)
            ->assertSee('sedang dalam perbaikan')
            ->assertSee('Kembali pukul 20.00 WIB.');

        $this->get('/berita')->assertStatus(503);
    }

    public function test_admin_can_still_browse_during_maintenance(): void
    {
        $this->enableMaintenance();
        $admin = User::query()->where('role', UserRole::Admin)->firstOrFail();

        $this->actingAs($admin)->get('/')
            ->assertOk()
            ->assertSee('Mode pemeliharaan AKTIF', false);
    }

    public function test_admin_login_page_is_reachable_during_maintenance(): void
    {
        $this->enableMaintenance();

        $this->get('/admin/login')->assertOk();
    }

    public function test_site_is_normal_when_maintenance_off(): void
    {
        $this->get('/')->assertOk()->assertDontSee('data-maintenance-notice', false);

        $admin = User::query()->where('role', UserRole::Admin)->firstOrFail();
        $this->actingAs($admin)->get('/')->assertOk()->assertDontSee('data-maintenance-notice', false);
    }
}
