<?php

namespace Tests\Feature;

use App\Support\Cloudflare;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class CloudflareProxyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        File::delete(Cloudflare::cachePath());

        Route::get('/_uji/klien', fn (Request $request) => [
            'ip' => $request->ip(),
            'secure' => $request->secure(),
            'host' => $request->getHost(),
        ]);
    }

    protected function tearDown(): void
    {
        File::delete(Cloudflare::cachePath());

        parent::tearDown();
    }

    /**
     * @param  array<string, string>  $headers
     */
    private function requestFrom(string $remoteAddr, array $headers): array
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $remoteAddr])
            ->withHeaders($headers)
            ->getJson('/_uji/klien')
            ->assertOk()
            ->json();
    }

    public function test_reads_visitor_ip_and_https_from_cloudflare(): void
    {
        // Cloudflare menambahkan IP asli di akhir X-Forwarded-For; nilai di depannya bisa palsu.
        $client = $this->requestFrom('173.245.48.10', [
            'X-Forwarded-For' => '198.51.100.1, 203.0.113.7',
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'jahat.test',
        ]);

        $this->assertSame('203.0.113.7', $client['ip']);
        $this->assertTrue($client['secure']);
        $this->assertNotSame('jahat.test', $client['host']);
    }

    public function test_reads_visitor_ip_from_cloudflare_ipv6(): void
    {
        $client = $this->requestFrom('2606:4700::6810:1', ['X-Forwarded-For' => '203.0.113.8']);

        $this->assertSame('203.0.113.8', $client['ip']);
    }

    public function test_ignores_forwarded_headers_from_other_addresses(): void
    {
        $client = $this->requestFrom('198.51.100.20', [
            'X-Forwarded-For' => '203.0.113.7',
            'X-Forwarded-Proto' => 'https',
        ]);

        $this->assertSame('198.51.100.20', $client['ip']);
        $this->assertFalse($client['secure']);
    }

    public function test_builtin_ranges_are_valid(): void
    {
        foreach (Cloudflare::IP_RANGES as $range) {
            $this->assertTrue(Cloudflare::isCidr($range), $range);
        }

        $this->assertFalse(Cloudflare::isCidr('0.0.0.0/0'));
        $this->assertFalse(Cloudflare::isCidr('bukan-ip/24'));
    }

    public function test_command_saves_official_list(): void
    {
        Http::fake([
            'www.cloudflare.com/ips-v4' => Http::response(implode("\n", array_slice(Cloudflare::IP_RANGES, 0, 15))."\n192.0.2.0/24"),
            'www.cloudflare.com/ips-v6' => Http::response(implode("\n", array_slice(Cloudflare::IP_RANGES, 15))),
        ]);

        $this->artisan('cloudflare:ips')
            ->expectsOutputToContain('23 rentang')
            ->expectsOutputToContain('+ 192.0.2.0/24')
            ->assertSuccessful();

        $this->assertContains('192.0.2.0/24', Cloudflare::ipRanges());
    }

    public function test_command_rejects_unexpected_content(): void
    {
        Http::fake(['*' => Http::response('<html>Halaman galat</html>')]);

        $this->artisan('cloudflare:ips')->assertFailed();

        $this->assertFileDoesNotExist(Cloudflare::cachePath());
        $this->assertSame(Cloudflare::IP_RANGES, Cloudflare::ipRanges());
    }
}
