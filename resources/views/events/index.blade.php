<x-layouts.app title="Agenda Kegiatan">
    <x-page-header title="Agenda Kegiatan" subtitle="Jadwal kegiatan dan acara sekolah yang akan datang." :breadcrumbs="['Agenda']" />

    <section class="container-page py-14 sm:py-20">
        <h2 class="text-2xl font-extrabold">Akan Datang</h2>
        @if ($upcoming->isEmpty())
            <x-empty-state class="mt-6" title="Belum ada agenda terjadwal" description="Agenda kegiatan baru akan tampil di sini." icon="heroicon-o-calendar-days" />
        @else
            <div class="mt-6 grid gap-6 md:grid-cols-2">
                @foreach ($upcoming as $event)
                    <a href="{{ route('events.show', $event) }}" class="card-hover group flex flex-col sm:flex-row">
                        <div class="relative aspect-video shrink-0 overflow-hidden sm:aspect-auto sm:w-48">
                            <x-media :src="$event->image" :alt="$event->title" icon="heroicon-o-calendar-days" class="size-full transition duration-500 group-hover:scale-105" />
                            <div class="absolute top-3 left-3 flex flex-col items-center rounded-xl bg-white px-3 py-1.5 text-center shadow-lg">
                                <span class="text-xl leading-none font-extrabold text-primary-700">{{ $event->start_at->format('d') }}</span>
                                <span class="text-[10px] font-bold text-slate-500 uppercase">{{ $event->start_at->translatedFormat('M') }}</span>
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            @if ($event->start_at->isToday())
                                <span class="chip w-fit bg-green-50 text-green-700 ring-green-600/20">Hari ini</span>
                            @else
                                <span class="chip w-fit">{{ $event->start_at->diffForHumans() }}</span>
                            @endif
                            <h3 class="mt-3 text-lg font-bold leading-snug text-slate-900 group-hover:text-primary-700">{{ $event->title }}</h3>
                            <div class="mt-3 space-y-1.5 text-sm text-slate-600">
                                <p class="flex items-center gap-2"><x-heroicon-o-calendar class="size-4 text-primary-600" /> {{ $event->date_range }}</p>
                                <p class="flex items-center gap-2"><x-heroicon-o-clock class="size-4 text-primary-600" /> {{ $event->time_range }}</p>
                                @if ($event->location)
                                    <p class="flex items-center gap-2"><x-heroicon-o-map-pin class="size-4 text-primary-600" /> {{ $event->location }}</p>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        @if ($past->isNotEmpty())
            <h2 id="arsip" class="mt-20 text-2xl font-extrabold">Arsip Kegiatan</h2>
            <div class="mt-6 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($past as $event)
                    <x-event-item :event="$event" class="opacity-80 hover:opacity-100" />
                @endforeach
            </div>
            {{ $past->fragment('arsip')->links() }}
        @endif
    </section>
</x-layouts.app>
