<?php

/*
 * Web Sekolah — CMS website sekolah.
 *
 * Hak Cipta © 2026 kangwendhie. Seluruh hak dilindungi.
 * Dilarang menyalin, mengubah, atau mendistribusikan tanpa izin tertulis.
 *
 * @author kangwendhie
 */

namespace App\Providers;

use App\View\Composers\SiteComposer;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));

        // Di belakang proxy yang meneruskan permintaan lewat HTTP (mis. Cloudflare
        // mode Flexible), Laravel akan membuat URL http:// yang diblokir browser
        // sebagai mixed content. Ikuti skema APP_URL bila memakai https.
        URL::forceHttps(str_starts_with((string) config('app.url'), 'https://'));

        Paginator::defaultView('components.pagination');

        View::composer('components.layouts.app', SiteComposer::class);

        // Pencarian memindai banyak tabel; batasi agar tidak dipakai membebani server.
        RateLimiter::for('search', fn (Request $request) => Limit::perMinute(30)->by($request->ip()));

        RateLimiter::for('contact', fn (Request $request) => [
            Limit::perMinute(3)->by($request->ip()),
            Limit::perDay(20)->by($request->ip()),
        ]);
    }
}
