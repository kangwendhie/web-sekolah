@php
    $images = collect($album->photos ?? [])->map(fn ($p) => ['src' => media_url($p)])->values();
@endphp
<x-layouts.app :title="$album->title" :description="$album->description" :image="media_url($album->cover_image)">
    <x-page-header :title="$album->title" :subtitle="$album->description" :breadcrumbs="['Galeri' => route('albums.index'), $album->title]">
        <p class="mt-5 flex flex-wrap gap-x-6 gap-y-2 text-sm text-primary-100">
            @if ($album->date)<span class="flex items-center gap-1.5"><x-heroicon-o-calendar class="size-5" /> {{ $album->date->translatedFormat('d F Y') }}</span>@endif
            <span class="flex items-center gap-1.5"><x-heroicon-o-photo class="size-5" /> {{ $album->photo_count }} foto</span>
        </p>
    </x-page-header>

    <section class="container-page py-14 sm:py-20" x-data="lightbox(@js($images))"
             @keydown.window.escape="close()" @keydown.window.arrow-right="open && next()" @keydown.window.arrow-left="open && prev()">
        @if ($album->youtube_id)
            <div class="mb-10 aspect-video overflow-hidden rounded-3xl bg-slate-900 shadow-xl">
                <iframe src="https://www.youtube-nocookie.com/embed/{{ $album->youtube_id }}" title="{{ $album->title }}" class="size-full" loading="lazy"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        @endif

        @if ($images->isEmpty())
            <x-empty-state title="Belum ada foto di album ini" icon="heroicon-o-photo" />
        @else
            <div class="columns-2 gap-4 md:columns-3 lg:columns-4 [&>*]:mb-4">
                @foreach ($images as $i => $img)
                    <button type="button" @click="show({{ $i }})" class="group relative block w-full break-inside-avoid overflow-hidden rounded-2xl bg-slate-100 focus-visible:outline-2 focus-visible:outline-primary-600">
                        <img src="{{ $img['src'] }}" alt="Foto {{ $i + 1 }} — {{ $album->title }}" loading="lazy" class="w-full transition duration-500 group-hover:scale-105">
                        <span class="absolute inset-0 flex items-center justify-center bg-slate-950/0 transition group-hover:bg-slate-950/30">
                            <x-heroicon-o-magnifying-glass-plus class="size-8 text-white opacity-0 transition group-hover:opacity-100" />
                        </span>
                    </button>
                @endforeach
            </div>
        @endif

        {{-- Lightbox --}}
        <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-[70] flex items-center justify-center bg-slate-950/95 p-4" @click.self="close()" role="dialog" aria-modal="true">
            <button type="button" @click="close()" class="absolute top-4 right-4 flex size-11 items-center justify-center rounded-full text-white hover:bg-white/10" aria-label="Tutup"><x-heroicon-o-x-mark class="size-7" /></button>
            <button type="button" @click="prev()" class="absolute left-2 flex size-12 items-center justify-center rounded-full text-white hover:bg-white/10 sm:left-6" aria-label="Sebelumnya"><x-heroicon-o-chevron-left class="size-8" /></button>
            <img :src="current.src" alt="" class="max-h-[85vh] max-w-full rounded-xl object-contain shadow-2xl">
            <button type="button" @click="next()" class="absolute right-2 flex size-12 items-center justify-center rounded-full text-white hover:bg-white/10 sm:right-6" aria-label="Berikutnya"><x-heroicon-o-chevron-right class="size-8" /></button>
            <p class="absolute bottom-5 text-sm text-white/70" x-text="(index + 1) + ' / ' + images.length"></p>
        </div>

        @if ($others->isNotEmpty())
            <h2 class="mt-20 text-2xl font-extrabold">Album Lainnya</h2>
            <div class="mt-6 grid gap-6 sm:grid-cols-3">
                @foreach ($others as $o)
                    <a href="{{ route('albums.show', $o) }}" class="group">
                        <div class="aspect-[4/3] overflow-hidden rounded-2xl"><x-media :src="$o->cover_image" :alt="$o->title" class="size-full transition duration-500 group-hover:scale-105" /></div>
                        <h3 class="mt-3 font-bold text-slate-900 group-hover:text-primary-700">{{ $o->title }}</h3>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.app>
