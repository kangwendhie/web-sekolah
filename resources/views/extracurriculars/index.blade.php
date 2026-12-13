<x-layouts.app title="Ekstrakurikuler">
    <x-page-header title="Ekstrakurikuler" subtitle="Wadah pengembangan bakat, minat, dan karakter siswa di luar jam pelajaran." :breadcrumbs="['Ekstrakurikuler']" />

    <section class="container-page py-14 sm:py-20">
        @if ($extracurriculars->isEmpty())
            <x-empty-state title="Belum ada data ekstrakurikuler" icon="heroicon-o-sparkles" />
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($extracurriculars as $ex)
                    <a href="{{ route('extracurriculars.show', $ex) }}" class="card-hover group flex flex-col">
                        <div class="aspect-[16/10] overflow-hidden"><x-media :src="$ex->image" :alt="$ex->name" icon="heroicon-o-sparkles" class="size-full transition duration-500 group-hover:scale-105" /></div>
                        <div class="flex flex-1 flex-col p-6">
                            <h2 class="text-lg font-bold text-slate-900 group-hover:text-primary-700">{{ $ex->name }}</h2>
                            <p class="mt-2 line-clamp-2 text-sm text-slate-600">{{ $ex->description }}</p>
                            <div class="mt-auto flex flex-wrap gap-x-5 gap-y-1.5 pt-5 text-xs font-medium text-slate-500">
                                @if ($ex->schedule)<span class="flex items-center gap-1.5"><x-heroicon-o-clock class="size-4 text-primary-600" /> {{ $ex->schedule }}</span>@endif
                                @if ($ex->coach)<span class="flex items-center gap-1.5"><x-heroicon-o-user class="size-4 text-primary-600" /> {{ $ex->coach }}</span>@endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.app>
