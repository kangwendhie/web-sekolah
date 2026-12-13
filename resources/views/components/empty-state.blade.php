@props([
    'title' => 'Belum ada data',
    'description' => null,
    'icon' => 'heroicon-o-inbox',
])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center rounded-3xl border border-dashed border-slate-300 bg-slate-50/60 px-6 py-16 text-center']) }}>
    <span class="flex size-14 items-center justify-center rounded-2xl bg-white text-slate-400 shadow-sm ring-1 ring-slate-200">
        @svg($icon, 'size-7')
    </span>
    <h3 class="mt-4 font-bold text-slate-900">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1 max-w-sm text-sm text-slate-500">{{ $description }}</p>
    @endif
    {{ $slot }}
</div>
