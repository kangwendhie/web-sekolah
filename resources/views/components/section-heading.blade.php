@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'link' => null,
    'linkLabel' => 'Lihat semua',
    'center' => false,
])
<div {{ $attributes->class(['flex flex-col gap-4', 'items-center text-center' => $center, 'sm:flex-row sm:items-end sm:justify-between' => ! $center && $link]) }}>
    <div class="{{ $center ? 'max-w-2xl' : 'max-w-3xl' }}">
        @if ($eyebrow)
            <span class="eyebrow">{{ $eyebrow }}</span>
        @endif
        <h2 class="section-title">{{ $title }}</h2>
        @if ($description)
            <p class="mt-3 text-slate-600">{{ $description }}</p>
        @endif
    </div>
    @if ($link)
        <a href="{{ $link }}" class="group inline-flex shrink-0 items-center gap-1.5 text-sm font-bold text-primary-700 hover:text-primary-800">
            {{ $linkLabel }} <x-heroicon-m-arrow-right class="size-4 transition group-hover:translate-x-1" />
        </a>
    @endif
</div>
