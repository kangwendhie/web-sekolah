<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Models\Download;
use App\Models\Message;
use App\Models\Page;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Slider;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
    }

    /** @return array<string, array{string}> */
    public static function publicPages(): array
    {
        return collect([
            '/', '/berita', '/pengumuman', '/agenda', '/galeri', '/guru-staf', '/fasilitas', '/prestasi',
            '/prestasi?tingkat=provinsi', '/ekstrakurikuler', '/unduhan', '/kontak', '/cari', '/cari?q=siswa',
            '/sambutan', '/halaman/sejarah-sekolah', '/sitemap.xml',
        ])->mapWithKeys(fn ($url) => [$url => [$url]])->all();
    }

    #[DataProvider('publicPages')]
    public function test_public_pages_load(string $url): void
    {
        $this->get($url)->assertOk();
    }

    public function test_home_shows_school_name_and_latest_news(): void
    {
        $post = Post::query()->published()->latest('published_at')->first();

        $this->get('/')
            ->assertOk()
            ->assertSee('SMA Tunas Bangsa')
            ->assertSee($post->title);
    }

    public function test_published_post_is_viewable_and_counts_views(): void
    {
        $post = Post::query()->published()->first();
        $views = $post->views;

        $this->get(route('posts.show', $post))->assertOk()->assertSee($post->title);

        $this->assertSame($views + 1, $post->fresh()->views);
    }

    public function test_draft_and_scheduled_posts_are_hidden(): void
    {
        $draft = Post::factory()->draft()->create();
        $scheduled = Post::factory()->create(['status' => PostStatus::Published, 'published_at' => now()->addWeek()]);

        $this->get(route('posts.show', $draft))->assertNotFound();
        $this->get(route('posts.show', $scheduled))->assertNotFound();
        $this->get('/berita')->assertDontSee($draft->title)->assertDontSee($scheduled->title);
    }

    public function test_unpublished_page_is_hidden(): void
    {
        $page = Page::query()->create(['title' => 'Rahasia', 'body' => '<p>x</p>', 'is_published' => false]);

        $this->get(route('pages.show', $page))->assertNotFound();
    }

    public function test_slug_is_generated_and_unique(): void
    {
        $a = Post::factory()->create(['title' => 'Judul Sama']);
        $b = Post::factory()->create(['title' => 'Judul Sama']);

        $this->assertSame('judul-sama', $a->slug);
        $this->assertSame('judul-sama-2', $b->slug);
    }

    public function test_rich_content_is_sanitized(): void
    {
        $post = Post::factory()->create(['body' => '<p>Aman</p><script>alert(1)</script><img src=x onerror="alert(2)">']);

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertSee('Aman')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('onerror', false);
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Orang Tua',
            'email' => 'ortu@example.com',
            'subject' => 'Tanya jadwal',
            'message' => 'Kapan jadwal pembagian rapor semester ini?',
        ])->assertRedirect(route('contact'))->assertSessionHas('status');

        $this->assertDatabaseHas('messages', ['email' => 'ortu@example.com', 'subject' => 'Tanya jadwal']);
    }

    public function test_contact_form_validates_input_in_indonesian(): void
    {
        $this->from(route('contact'))
            ->post(route('contact.store'), ['name' => '', 'email' => 'bukan-email', 'subject' => '', 'message' => 'pendek'])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertSame('Nama wajib diisi.', session('errors')->first('name'));
    }

    public function test_contact_form_honeypot_drops_spam(): void
    {
        $before = Message::query()->count();

        $this->post(route('contact.store'), [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'subject' => 'Spam',
            'message' => 'Beli sekarang juga diskon besar!',
            'website' => 'http://spam.example',
        ])->assertRedirect(route('contact'));

        $this->assertSame($before, Message::query()->count());
    }

    public function test_theme_color_setting_is_applied(): void
    {
        Setting::setMany(['theme_color' => 'emerald']);

        $this->get('/')->assertSee('data-theme="emerald"', false);
    }

    public function test_download_increments_counter(): void
    {
        $download = Download::query()->first();
        $count = $download->download_count;

        $this->get(route('downloads.file', $download))->assertOk()->assertDownload($download->file_name);

        $this->assertSame($count + 1, $download->fresh()->download_count);
    }

    public function test_home_renders_slider_without_title(): void
    {
        Slider::query()->create([
            'image' => 'sliders/tanpa-judul.jpg',
            'title' => null,
            'is_active' => true,
        ]);

        $html = $this->get('/')->assertOk()->getContent();

        // Tidak boleh ada heading slider yang kosong saat judul tidak diisi.
        $this->assertStringContainsString('sliders/tanpa-judul.jpg', $html);
        $this->assertDoesNotMatchRegularExpression('/<h2[^>]*>\s*<\/h2>/', $html);
    }

    public function test_fullscreen_overlays_are_outside_blurred_header(): void
    {
        // backdrop-blur pada <header> mengurung turunan `position: fixed` setinggi header,
        // sehingga menu mobile & pencarian terpotong di smartphone.
        $html = $this->get('/')->assertOk()->getContent();
        $headerEnd = strpos($html, '</header>');

        $this->assertNotFalse($headerEnd);
        $this->assertGreaterThan($headerEnd, strpos($html, 'aria-label="Menu mobile"'));
        $this->assertGreaterThan($headerEnd, strpos($html, 'name="q" placeholder="Cari berita'));
    }

    public function test_search_finds_posts(): void
    {
        $post = Post::query()->published()->first();

        $this->get('/cari?q='.urlencode(mb_substr($post->title, 0, 12)))->assertOk()->assertSee($post->title);
    }
}
