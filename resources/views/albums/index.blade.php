<x-layouts.app title="Galeri">
    <x-page-header title="Galeri Kegiatan" subtitle="Dokumentasi momen-momen berharga di lingkungan sekolah." :breadcrumbs="['Galeri']" />

    <section class="container-page py-14 sm:py-20">
        @if ($albums->isEmpty())
            <x-empty-state title="Belum ada album" icon="heroicon-o-photo" />
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($albums as $album)
                    <a href="{{ route('albums.show', $album) }}" class="group">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-3xl bg-slate-100">
                            <x-media :src="$album->cover_image" :alt="$album->title" class="size-full transition duration-700 group-hover:scale-110" />
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 to-transparent opacity-0 transition group-hover:opacity-100"></div>
                            <span class="absolute top-4 right-4 flex items-center gap-1.5 rounded-full bg-slate-950/60 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                                <x-heroicon-m-photo class="size-3.5" /> {{ $album->photo_count }}
                                @if ($album->youtube_id)<x-heroicon-m-play-circle class="ml-1 size-3.5" />@endif
                            </span>
                        </div>
                        <h2 class="mt-4 font-bold text-slate-900 group-hover:text-primary-700">{{ $album->title }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $album->date?->translatedFormat('d F Y') }}</p>
                    </a>
                @endforeach
            </div>
            {{ $albums->links() }}
        @endif
    </section>
</x-layouts.app>
