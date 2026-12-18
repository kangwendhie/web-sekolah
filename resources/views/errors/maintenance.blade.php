@php
    $schoolName = setting('school_name', config('app.name'));
    $logo = media_url(setting('logo'));
    $message = $message ?? null;
    $endsAt = $endsAt ?? null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Sedang dalam perbaikan — {{ $schoolName }}</title>
    <style>
        *{ box-sizing: border-box; margin: 0; padding: 0; }
        body{
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            padding: 24px; color: #e2e8f0;
            background: radial-gradient(ellipse at top, #1e293b, #0f172a 60%, #020617);
        }
        .card{ width: 100%; max-width: 32rem; text-align: center; }
        .logo{ width: 72px; height: 72px; object-fit: contain; margin: 0 auto 20px; }
        .badge{
            display: inline-flex; align-items: center; justify-content: center;
            width: 72px; height: 72px; margin: 0 auto 20px; border-radius: 18px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: #fff;
        }
        .badge svg{ width: 38px; height: 38px; }
        h1{ font-size: 1.6rem; font-weight: 800; color: #fff; margin-bottom: 12px; line-height: 1.25; }
        p{ font-size: 1rem; line-height: 1.7; color: #94a3b8; }
        .msg{
            margin-top: 20px; padding: 16px 20px; border-radius: 14px;
            background: rgba(148,163,184,.08); border: 1px solid rgba(148,163,184,.15);
            color: #cbd5e1; white-space: pre-line; text-align: left; font-size: .95rem;
        }
        .eta{ margin-top: 16px; color: #cbd5e1; }
        .eta strong{ color: #fff; }
        .name{ margin-top: 28px; font-weight: 700; color: #cbd5e1; }
        .foot{ margin-top: 8px; font-size: .8rem; color: #64748b; }
    </style>
</head>
<body>
    <div class="card">
        @if ($logo)
            <img src="{{ $logo }}" alt="Logo {{ $schoolName }}" class="logo">
        @else
            <span class="badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                </svg>
            </span>
        @endif

        <h1>Situs sedang dalam perbaikan</h1>
        <p>Mohon maaf atas ketidaknyamanannya. Kami sedang melakukan pemeliharaan dan akan segera kembali. Silakan kunjungi lagi beberapa saat lagi.</p>

        @if ($endsAt)
            <p class="eta">Perkiraan kembali normal: <strong>{{ $endsAt->translatedFormat('l, j F Y \\p\\u\\k\\u\\l H.i') }} {{ $endsAt->format('T') }}</strong></p>
        @endif

        @if (filled($message))
            <div class="msg">{{ $message }}</div>
        @endif

        <p class="name">{{ $schoolName }}</p>
        <p class="foot">&copy; {{ date('Y') }} {{ $schoolName }}</p>
    </div>
</body>
</html>
