{{-- Gambar dengan placeholder bergradasi jika file belum diunggah. --}}
@props([
    'src' => null,
    'alt' => '',
    'icon' => 'heroicon-o-photo',
])
@if ($src = media_url($src))
    <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" decoding="async" {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => 'relative flex items-center justify-center overflow-hidden bg-gradient-to-br from-primary-100 via-primary-50 to-white']) }} role="img" aria-label="{{ $alt }}">
        <div class="bg-dots absolute inset-0 opacity-60"></div>
        <div class="absolute -right-6 -bottom-6 size-24 rounded-full bg-primary-200/60"></div>
        @svg($icon, 'relative size-10 text-primary-400')
    </div>
@endif
