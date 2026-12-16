<?php

/*
 * Web Sekolah — CMS website sekolah.
 *
 * Hak Cipta © 2026 kangwendhie. Seluruh hak dilindungi.
 * Dilarang menyalin, mengubah, atau mendistribusikan tanpa izin tertulis.
 *
 * @author kangwendhie
 */

namespace App\Support;

/**
 * Rentang IP proxy Cloudflare.
 *
 * Hanya permintaan yang datang dari rentang ini yang boleh membawa IP asli
 * pengunjung (X-Forwarded-For) dan skema (X-Forwarded-Proto). Permintaan
 * langsung ke server tidak bisa memalsukan IP lewat header tersebut.
 *
 * Sumber: https://www.cloudflare.com/ips-v4 dan https://www.cloudflare.com/ips-v6.
 * `php artisan cloudflare:ips` mengambil daftar terbaru dari sumber itu dan
 * menyimpannya; daftar tersimpan dipakai menggantikan daftar bawaan di bawah.
 */
class Cloudflare
{
    /** @var array<int, string> */
    public const IP_RANGES = [
        '173.245.48.0/20',
        '103.21.244.0/22',
        '103.22.200.0/22',
        '103.31.4.0/22',
        '141.101.64.0/18',
        '108.162.192.0/18',
        '190.93.240.0/20',
        '188.114.96.0/20',
        '197.234.240.0/22',
        '198.41.128.0/17',
        '162.158.0.0/15',
        '104.16.0.0/13',
        '104.24.0.0/14',
        '172.64.0.0/13',
        '131.0.72.0/22',
        '2400:cb00::/32',
        '2606:4700::/32',
        '2803:f800::/32',
        '2405:b500::/32',
        '2405:8100::/32',
        '2a06:98c0::/29',
        '2c0f:f248::/32',
    ];

    public const SOURCES = [
        'https://www.cloudflare.com/ips-v4',
        'https://www.cloudflare.com/ips-v6',
    ];

    public static function cachePath(): string
    {
        return storage_path('app/cloudflare-ips.json');
    }

    /**
     * Daftar tersimpan dari `cloudflare:ips` bila ada dan valid, selain itu daftar bawaan.
     *
     * @return array<int, string>
     */
    public static function ipRanges(): array
    {
        $path = static::cachePath();

        if (is_file($path)) {
            $ranges = json_decode((string) file_get_contents($path), true);

            if (is_array($ranges) && $ranges !== [] && collect($ranges)->every(fn ($range) => is_string($range) && static::isCidr($range))) {
                return array_values($ranges);
            }
        }

        return self::IP_RANGES;
    }

    /**
     * Rentang CIDR yang valid dan tidak terlalu lebar (mencegah mis. 0.0.0.0/0).
     */
    public static function isCidr(string $value): bool
    {
        [$ip, $bits] = array_pad(explode('/', $value, 2), 2, '');

        if (! ctype_digit($bits)) {
            return false;
        }

        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return (int) $bits >= 8 && (int) $bits <= 32;
        }

        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            return (int) $bits >= 16 && (int) $bits <= 128;
        }

        return false;
    }
}
