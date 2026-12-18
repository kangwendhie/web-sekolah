<?php

/*
 * Web Sekolah — CMS website sekolah.
 *
 * Hak Cipta © 2026 kangwendhie. Seluruh hak dilindungi.
 * Dilarang menyalin, mengubah, atau mendistribusikan tanpa izin tertulis.
 *
 * @author kangwendhie
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header keamanan HTTP untuk semua respons (situs publik & panel admin).
 *
 * - Mencegah situs dimuat di dalam iframe situs lain (clickjacking).
 * - Mencegah browser menebak jenis berkas (MIME sniffing).
 * - Membatasi informasi Referer dan akses fitur browser (kamera, mikrofon, dsb.).
 * - HSTS: memaksa HTTPS bila situs diakses lewat HTTPS.
 *
 * CSP sengaja minimal (tanpa script-src) agar Alpine/Livewire, Google Analytics,
 * dan embed peta/video tetap berjalan.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $headers = $response->headers;

        $csp = "frame-ancestors 'self'; base-uri 'self'; object-src 'none'; form-action 'self'";

        if ($request->isSecure()) {
            $csp .= '; upgrade-insecure-requests';
            $headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        $defaults = [
            'Content-Security-Policy' => $csp,
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=(), usb=()',
            'Cross-Origin-Opener-Policy' => 'same-origin',
        ];

        foreach ($defaults as $name => $value) {
            if (! $headers->has($name)) {
                $headers->set($name, $value);
            }
        }

        $headers->remove('X-Powered-By');
        header_remove('X-Powered-By');

        return $response;
    }
}
