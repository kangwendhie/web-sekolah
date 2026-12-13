@props(['event', 'compact' => false])
<a href="{{ route('events.show', $event) }}" {{ $attributes->merge(['class' => 'group flex gap-4 rounded-2xl p-3 transition hover:bg-slate-50']) }}>
    <div class="flex w-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-primary-600 py-2.5 text-white shadow-md shadow-primary-600/25">
        <span class="text-2xl leading-none font-extrabold">{{ $event->start_at->format('d') }}</span>
        <span class="mt-1 text-[11px] font-bold tracking-wider uppercase">{{ $event->start_at->translatedFormat('M') }}</span>
    </div>
    <div class="min-w-0 py-0.5">
        <h3 class="font-bold leading-snug text-slate-900 group-hover:text-primary-700 {{ $compact ? 'line-clamp-1' : 'line-clamp-2' }}">{{ $event->title }}</h3>
        <div class="mt-1.5 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500">
            <span class="flex items-center gap-1"><x-heroicon-o-clock class="size-3.5" /> {{ $event->time_range }}</span>
            @if ($event->location)
                <span class="flex items-center gap-1"><x-heroicon-o-map-pin class="size-3.5" /> {{ $event->location }}</span>
            @endif
        </div>
    </div>
</a>
