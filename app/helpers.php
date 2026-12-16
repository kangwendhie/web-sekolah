<?php

/*
 * Web Sekolah — CMS website sekolah.
 *
 * Hak Cipta © 2026 kangwendhie. Seluruh hak dilindungi.
 * Dilarang menyalin, mengubah, atau mendistribusikan tanpa izin tertulis.
 *
 * @author kangwendhie
 */

use App\Models\Setting;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

if (! function_exists('setting')) {
    /**
     * Ambil nilai pengaturan situs (lihat menu Admin › Pengaturan).
     */
    function setting(string $key, mixed $default = null): mixed
    {
        try {
            return Setting::get($key, $default);
        } catch (Throwable) {
            // Database belum siap (mis. sebelum migrasi pertama).
            return $default;
        }
    }
}

if (! function_exists('media_url')) {
    /**
     * URL publik untuk file yang diunggah lewat panel admin.
     */
    function media_url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        // Disk lokal: pakai path relatif agar tetap benar walau APP_URL keliru diisi.
        if (config('filesystems.disks.public.driver') === 'local') {
            return '/storage/'.ltrim($path, '/');
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('rich_content')) {
    /**
     * Render HTML dari editor teks kaya admin dengan aman (disanitasi).
     */
    function rich_content(?string $html): HtmlString
    {
        if (blank($html)) {
            return new HtmlString('');
        }

        return new HtmlString(
            RichContentRenderer::make($html)
                ->fileAttachmentsDisk('public')
                ->fileAttachmentsVisibility('public')
                ->toHtml()
        );
    }
}

if (! function_exists('whatsapp_url')) {
    function whatsapp_url(?string $number, ?string $text = null): ?string
    {
        if (blank($number)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $number);

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits.($text ? '?text='.rawurlencode($text) : '');
    }
}

if (! function_exists('avatar_placeholder')) {
    /**
     * Avatar SVG berisi inisial nama (tanpa layanan pihak ketiga).
     */
    function avatar_placeholder(?string $name): string
    {
        $clean = trim(preg_replace('/^((Drs?|Dra|Hj?|Ir|Prof)\.\s*)+/i', '', (string) $name));
        $words = preg_split('/\s+/', trim(explode(',', $clean)[0])) ?: [];
        $initials = mb_strtoupper(mb_substr($words[0] ?? '?', 0, 1).mb_substr($words[1] ?? '', 0, 1));

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" fill="#e0e7ff"/>'
            .'<text x="50%" y="50%" dy=".35em" text-anchor="middle" font-family="sans-serif" font-size="24" font-weight="600" fill="#3730a3">'
            .e($initials).'</text></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}

if (! function_exists('safe_url')) {
    /**
     * Hanya izinkan tautan relatif (/…, #…) atau skema aman (http, https, mailto, tel).
     */
    function safe_url(?string $url, string $fallback = '#'): string
    {
        $url = trim((string) $url);

        if ($url === '') {
            return $fallback;
        }

        if (preg_match('~^(/(?!/)|#)~', $url) || preg_match('~^(https?:|mailto:|tel:)~i', $url)) {
            return $url;
        }

        return $fallback;
    }
}
