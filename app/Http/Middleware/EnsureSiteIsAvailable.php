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
 * Menampilkan halaman pemeliharaan untuk pengunjung saat mode maintenance aktif.
 *
 * Panel admin (/admin) dan pengguna yang sudah login tetap bisa mengakses situs,
 * sehingga admin dapat mematikan mode ini kembali dan melihat pratinjau situs.
 */
class EnsureSiteIsAvailable
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! setting('maintenance_mode')) {
            return $next($request);
        }

        // Panel admin dan proses login harus selalu dapat diakses.
        if ($request->is('admin', 'admin/*', 'livewire/*')) {
            return $next($request);
        }

        // Admin/editor yang sudah login bisa melihat pratinjau situs.
        if ($request->user()) {
            return $next($request);
        }

        return response()->view('errors.maintenance', [
            'message' => setting('maintenance_message'),
        ], 503, ['Retry-After' => '3600']);
    }
}
