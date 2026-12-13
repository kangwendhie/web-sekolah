<x-layouts.app title="Fasilitas">
    <x-page-header title="Fasilitas Sekolah" subtitle="Sarana dan prasarana yang mendukung kegiatan belajar mengajar yang nyaman dan modern." :breadcrumbs="['Fasilitas']" />

    <section class="container-page py-14 sm:py-20">
        @if ($facilities->isEmpty())
            <x-empty-state title="Belum ada data fasilitas" icon="heroicon-o-building-library" />
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $f)
                    <article class="group relative isolate flex aspect-[4/3] flex-col justify-end overflow-hidden rounded-3xl bg-slate-900 p-6">
                        <x-media :src="$f->image" :alt="$f->name" icon="heroicon-o-building-library" class="absolute inset-0 -z-10 size-full transition duration-700 group-hover:scale-110" />
                        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-slate-950/90 via-slate-950/30 to-transparent"></div>
                        <h2 class="text-xl font-bold text-white">{{ $f->name }}</h2>
                        @if ($f->description)
                            <p class="mt-1.5 line-clamp-2 text-sm text-slate-200">{{ $f->description }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.app>
