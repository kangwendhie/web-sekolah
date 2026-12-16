<?php

/*
 * Web Sekolah — CMS website sekolah.
 *
 * Hak Cipta © 2026 kangwendhie. Seluruh hak dilindungi.
 * Dilarang menyalin, mengubah, atau mendistribusikan tanpa izin tertulis.
 *
 * @author kangwendhie
 */

namespace App\Console\Commands;

use App\Support\Cloudflare;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class UpdateCloudflareIps extends Command
{
    protected $signature = 'cloudflare:ips';

    protected $description = 'Ambil daftar IP resmi Cloudflare agar IP asli pengunjung terbaca dengan benar';

    public function handle(): int
    {
        $ranges = [];

        foreach (Cloudflare::SOURCES as $url) {
            try {
                $response = Http::timeout(15)->get($url);
            } catch (ConnectionException $e) {
                $this->error("Gagal mengambil {$url}: {$e->getMessage()}");

                return self::FAILURE;
            }

            if (! $response->successful()) {
                $this->error("Gagal mengambil {$url}: HTTP {$response->status()}.");

                return self::FAILURE;
            }

            $lines = array_filter(array_map('trim', preg_split('/\R/', $response->body())));

            foreach ($lines as $line) {
                if (! Cloudflare::isCidr($line)) {
                    $this->error("Isi tidak dikenali dari {$url}: {$line}");

                    return self::FAILURE;
                }

                $ranges[] = $line;
            }
        }

        $ranges = array_values(array_unique($ranges));

        if (count($ranges) < 5) {
            $this->error('Daftar yang diterima terlalu pendek; tidak disimpan.');

            return self::FAILURE;
        }

        File::ensureDirectoryExists(dirname(Cloudflare::cachePath()));
        File::put(Cloudflare::cachePath(), json_encode($ranges, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL);

        $this->info('Daftar IP Cloudflare disimpan: '.count($ranges).' rentang.');

        $added = array_diff($ranges, Cloudflare::IP_RANGES);
        $removed = array_diff(Cloudflare::IP_RANGES, $ranges);

        if ($added === [] && $removed === []) {
            $this->line('Sama dengan daftar bawaan aplikasi.');

            return self::SUCCESS;
        }

        $this->warn('Berbeda dari daftar bawaan aplikasi; aplikasi kini memakai daftar baru ini:');

        foreach ($added as $range) {
            $this->line("  + {$range}");
        }

        foreach ($removed as $range) {
            $this->line("  - {$range}");
        }

        return self::SUCCESS;
    }
}
