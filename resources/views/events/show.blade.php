<x-layouts.app :title="$event->title" :description="$event->summary" :image="media_url($event->image)">
    <x-page-header :title="$event->title" :breadcrumbs="['Agenda' => route('events.index'), 'Detail']" />

    <section class="container-page grid gap-12 py-14 sm:py-20 lg:grid-cols-12">
        <div class="lg:col-span-8">
            @if ($event->image)
                <img src="{{ media_url($event->image) }}" alt="{{ $event->title }}" class="mb-10 w-full rounded-3xl object-cover shadow-lg">
            @endif
            <div class="prose-school">
                @if (filled(strip_tags((string) $event->description)))
                    {{ rich_content($event->description) }}
                @else
                    <p>Informasi detail kegiatan akan segera diperbarui.</p>
                @endif
            </div>
            <div class="mt-10 border-t border-slate-100 pt-6"><x-share-buttons :title="$event->title" /></div>
        </div>
        <aside class="space-y-6 lg:col-span-4">
            <div class="rounded-3xl bg-primary-600 p-7 text-white shadow-xl shadow-primary-600/25">
                <h2 class="font-extrabold text-white">Detail Kegiatan</h2>
                <dl class="mt-5 space-y-4 text-sm">
                    <div class="flex gap-3"><x-heroicon-o-calendar class="size-5 shrink-0 text-primary-200" /><div><dt class="text-primary-200">Tanggal</dt><dd class="font-semibold">{{ $event->date_range }}</dd></div></div>
                    <div class="flex gap-3"><x-heroicon-o-clock class="size-5 shrink-0 text-primary-200" /><div><dt class="text-primary-200">Waktu</dt><dd class="font-semibold">{{ $event->time_range }}</dd></div></div>
                    @if ($event->location)
                        <div class="flex gap-3"><x-heroicon-o-map-pin class="size-5 shrink-0 text-primary-200" /><div><dt class="text-primary-200">Lokasi</dt><dd class="font-semibold">{{ $event->location }}</dd></div></div>
                    @endif
                </dl>
                @php
                    $gcal = 'https://calendar.google.com/calendar/render?action=TEMPLATE&text='.rawurlencode($event->title)
                        .'&dates='.$event->start_at->copy()->utc()->format('Ymd\THis\Z').'/'.($event->end_at ?? $event->start_at->copy()->addHours(2))->copy()->utc()->format('Ymd\THis\Z')
                        .'&location='.rawurlencode((string) $event->location);
                @endphp
                <a href="{{ $gcal }}" target="_blank" rel="noopener" class="btn mt-6 w-full bg-white text-primary-700 hover:bg-primary-50"><x-heroicon-m-plus class="size-4" /> Simpan ke Google Calendar</a>
            </div>
            @if ($upcoming->isNotEmpty())
                <div class="rounded-3xl bg-white p-5 ring-1 ring-slate-200">
                    <h2 class="px-3 font-extrabold">Agenda Lainnya</h2>
                    <div class="mt-3 space-y-1">
                        @foreach ($upcoming as $e)
                            <x-event-item :event="$e" compact />
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </section>
</x-layouts.app>
