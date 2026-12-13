<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Models\Page;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use App\Providers\AppServiceProvider;
use Database\Seeders\EssentialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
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

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_can_open_every_resource(): void
    {
        $this->actingAs($this->admin);

        foreach (['', 'posts', 'posts/create', 'categories', 'announcements', 'events', 'pages', 'albums', 'teachers',
            'achievements', 'extracurriculars', 'facilities', 'downloads', 'sliders', 'testimonials', 'messages',
            'users', 'pengaturan'] as $path) {
            $this->get('/admin/'.$path)->assertOk();
        }

        $page = Page::query()->first();
        $this->get("/admin/pages/{$page->id}/edit")->assertOk();
    }

    public function test_editor_cannot_manage_users_or_settings(): void
    {
        $this->actingAs($this->editor);

        $this->get('/admin/posts')->assertOk();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/pengaturan')->assertForbidden();
    }

    public function test_inactive_user_cannot_access_panel(): void
    {
        $this->editor->update(['is_active' => false]);

        $this->actingAs($this->editor)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_create_post_with_author(): void
    {
        $this->actingAs($this->editor);

        Livewire::test(CreatePost::class)
            ->fillForm([
                'title' => 'Berita Baru dari Panel',
                'body' => '<p>Isi berita.</p>',
                'status' => 'published',
                'published_at' => now()->subMinute(),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $post = Post::query()->where('title', 'Berita Baru dari Panel')->firstOrFail();
        $this->assertSame('berita-baru-dari-panel', $post->slug);
        $this->assertTrue($post->author->is($this->editor));
    }

    public function test_admin_can_update_settings(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(ManageSettings::class)
            ->fillForm([
                'school_name' => 'SMP Harapan',
                'theme_color' => 'teal',
                'map_embed' => '<iframe src="https://www.google.com/maps/embed?pb=abc&amp;x=1" width="600"></iframe>',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('SMP Harapan', Setting::get('school_name'));
        $this->assertSame('teal', Setting::get('theme_color'));
        $this->assertSame('https://www.google.com/maps/embed?pb=abc&x=1', Setting::get('map_embed'));

        $this->get('/')->assertSee('SMP Harapan')->assertSee('data-theme="teal"', false);
    }

    public function test_login_page_uses_https_urls_when_app_url_is_https(): void
    {
        // Meniru proxy (mis. Cloudflare mode Flexible) yang meneruskan permintaan lewat HTTP.
        config(['app.url' => 'https://sekolah.test']);
        (new AppServiceProvider($this->app))->boot();

        $this->get('http://sekolah.test/admin/login')
            ->assertOk()
            ->assertSee('data-update-uri="https://sekolah.test/', false)
            ->assertSee('x-load-src="https://sekolah.test/', false)
            ->assertDontSee('"http://sekolah.test/', false);
    }

    public function test_upload_limit_allows_20mb_downloads(): void
    {
        $this->assertContains('max:20480', config('livewire.temporary_file_upload.rules'));
    }
}
