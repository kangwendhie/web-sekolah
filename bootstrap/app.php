<?php

use App\Http\Middleware\EnsureSiteIsAvailable;
use App\Http\Middleware\SecurityHeaders;
use App\Support\Cloudflare;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Di belakang Cloudflare: baca IP asli pengunjung dan skema https, tetapi
        // hanya dari IP Cloudflare. X-Forwarded-Host sengaja tidak dipercaya.
        $middleware->trustProxies(
            at: Cloudflare::ipRanges(),
            headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO,
        );

        // Header keamanan HTTP untuk semua respons.
        $middleware->append(SecurityHeaders::class);

        // Mode pemeliharaan situs publik (diatur dari panel admin).
        $middleware->web(append: [EnsureSiteIsAvailable::class]);

        // Tamu pada rute ber-middleware `auth` diarahkan ke login panel admin.
        $middleware->redirectGuestsTo(fn () => route('filament.admin.auth.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
