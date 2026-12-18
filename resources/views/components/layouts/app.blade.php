@props([
    'title' => null,
    'description' => null,
    'image' => null,
])
@php
    $schoolName = setting('school_name', config('app.name'));
    $pageTitle = $title ? $title.' — '.$schoolName : $schoolName.(setting('school_tagline') ? ' — '.setting('school_tagline') : '');
    $metaDescription = str($description ?: setting('meta_description', setting('footer_about', '')))->squish()->limit(160)->toString();
    $ogImage = $image ?: media_url(setting('hero_image')) ?: media_url(setting('logo'));
    $gaId = setting('google_analytics_id');
@endphp
<!DOCTYPE html>
<html lang="id" data-theme="{{ $theme }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    @if (setting('meta_keywords'))
        <meta name="keywords" content="{{ setting('meta_keywords') }}">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $schoolName }}">
    <meta property="og:title" content="{{ $title ?? $schoolName }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($ogImage)
        <meta property="og:image" content="{{ url($ogImage) }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#ffffff">
    @if (setting('favicon'))
        <link rel="icon" href="{{ media_url(setting('favicon')) }}">
    @else
        <link rel="icon" href="/favicon.ico" sizes="any">
    @endif

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if ($gaId && preg_match('/^G-[A-Z0-9]+$/', $gaId))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @js($gaId));
        </script>
    @endif
    @stack('head')
</head>
<body class="flex min-h-screen flex-col">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:shadow">Lewati ke konten</a>

    @if (auth()->check() && \App\Support\Maintenance::isActive())
        {{-- Hanya terlihat oleh admin/editor yang login; pengunjung melihat halaman pemeliharaan. --}}
        <div role="status" data-maintenance-notice
             style="background:#f59e0b;color:#1c1917;font-size:14px;line-height:1.4;padding:8px 16px;text-align:center">
            <strong>Mode pemeliharaan AKTIF.</strong>
            Pengunjung sedang melihat halaman "Situs sedang dalam perbaikan". Anda tetap melihat situs karena sedang login sebagai admin.
            @if ($maintenanceEnd = \App\Support\Maintenance::endsAt())
                Berakhir otomatis {{ $maintenanceEnd->translatedFormat('j F Y, H.i') }}.
            @endif
            <a href="{{ route('filament.admin.pages.pengaturan') }}" style="text-decoration:underline;font-weight:600">Matikan di Pengaturan</a>
        </div>
    @endif

    @include('partials.header')

    <main id="konten" class="flex-1">
        {{ $slot }}
    </main>

    @include('partials.footer')

    @if ($wa = whatsapp_url(setting('whatsapp'), 'Halo, saya ingin bertanya tentang '.$schoolName))
        <a href="{{ $wa }}" target="_blank" rel="noopener"
           class="fixed right-5 bottom-5 z-40 flex size-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg shadow-black/20 transition hover:scale-105"
           aria-label="Hubungi via WhatsApp">
            <x-social-icon name="whatsapp" class="size-7" />
        </a>
    @endif

    @stack('scripts')
</body>
</html>
