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

use App\Support\Maintenance;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menampilkan halaman pemeliharaan untuk pengunjung saat mode maintenance aktif.
 *
 * Mengikuti jadwal mulai/selesai (lihat App\Support\Maintenance).
 * Panel admin (/admin) dan pengguna yang sudah login tetap bisa mengakses situs,
 * sehingga admin dapat mematikan mode ini kembali dan melihat pratinjau situs.
 */
class EnsureSiteIsAvailable
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Maintenance::isActive()) {
            return $next($request);
        }

        // Panel admin dan proses login harus selalu dapat diakses. Livewire 4
        // mengirim form (termasuk login) ke /livewire-{hash}/update.
        if ($request->is('admin', 'admin/*', 'livewire*') || $request->routeIs('filament.*')) {
            return $next($request);
        }

        // Admin/editor aktif yang sudah login bisa melihat pratinjau situs.
        if ($request->user()?->is_active) {
            return $next($request);
        }

        $endsAt = Maintenance::endsAt();
        $retryAfter = $endsAt ? max(60, (int) now()->diffInSeconds($endsAt)) : 3600;

        return response()->view('errors.maintenance', [
            'message' => setting('maintenance_message'),
            'endsAt' => $endsAt,
        ], 503, [
            'Retry-After' => (string) $retryAfter,
            'Cache-Control' => 'no-store, private',
        ]);
    }
}
