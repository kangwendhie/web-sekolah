<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\EssentialSeeder;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MaintenanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EssentialSeeder::class);
    }

    private function enableMaintenance(?string $message = null, ?string $start = null, ?string $end = null): void
    {
        Setting::setMany([
            'maintenance_mode' => true,
            'maintenance_message' => $message,
            'maintenance_starts_at' => $start,
            'maintenance_ends_at' => $end,
        ]);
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

    public function test_livewire_update_endpoint_is_not_blocked(): void
    {
        $this->enableMaintenance();

        // Livewire 4 memakai /livewire-{hash}/update untuk semua form panel, termasuk login.
        $updateUri = collect(app('router')->getRoutes()->getRoutes())
            ->first(fn ($route) => str_ends_with($route->uri(), '/update') && str_starts_with($route->uri(), 'livewire'))
            ->uri();

        $this->assertNotSame(503, $this->post('/'.$updateUri, [])->status());
    }

    public function test_admin_can_log_in_during_maintenance(): void
    {
        $this->enableMaintenance();
        $admin = User::query()->where('role', UserRole::Admin)->firstOrFail();
        $admin->forceFill(['password' => bcrypt('rahasia-123')])->save();

        Livewire::test(Login::class)
            ->fillForm(['email' => $admin->email, 'password' => 'rahasia-123'])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')->assertOk();
    }

    public function test_scheduled_maintenance_waits_for_start_time(): void
    {
        $this->enableMaintenance(start: now()->addHour()->format('Y-m-d H:i:s'));

        $this->get('/')->assertOk();

        $this->travel(2)->hours();
        $this->get('/')->assertStatus(503);
    }

    public function test_maintenance_ends_automatically_and_shows_eta(): void
    {
        $this->enableMaintenance(end: now()->addHours(2)->format('Y-m-d H:i:s'));

        $this->get('/')
            ->assertStatus(503)
            ->assertSee('Perkiraan kembali normal');

        $this->travel(3)->hours();
        $this->get('/')->assertOk();

        $this->assertFalse((bool) setting('maintenance_mode'));
        $this->assertNull(setting('maintenance_ends_at'));
    }
}
