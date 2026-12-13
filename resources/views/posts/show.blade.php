<x-layouts.app :title="$post->title" :description="$post->summary" :image="media_url($post->image)">
    @push('head')
        <meta property="article:published_time" content="{{ $post->published_at?->toIso8601String() }}">
    @endpush

    <article>
        <header class="relative isolate overflow-hidden bg-slate-950 pb-32">
            <div class="absolute inset-0 -z-10 bg-gradient-to-br from-primary-900 via-primary-800/95 to-slate-950"></div>
            <div class="bg-grid absolute inset-0 -z-10 [mask-image:radial-gradient(ellipse_at_top,black,transparent_70%)]"></div>
            <div class="container-page max-w-4xl pt-14 text-center sm:pt-20">
                <nav class="flex flex-wrap items-center justify-center gap-1.5 text-sm text-primary-100/80" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                    <x-heroicon-m-chevron-right class="size-4 text-primary-200/50" />
                    <a href="{{ route('posts.index') }}" class="hover:text-white">Berita</a>
                    @if ($post->category)
                        <x-heroicon-m-chevron-right class="size-4 text-primary-200/50" />
                        <a href="{{ route('posts.category', $post->category) }}" class="hover:text-white">{{ $post->category->name }}</a>
                    @endif
                </nav>
                <h1 class="mt-5 text-3xl font-extrabold text-white sm:text-5xl sm:leading-[1.15]">{{ $post->title }}</h1>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm text-primary-100/90">
                    @if ($post->author)
                        <span class="flex items-center gap-1.5"><x-heroicon-o-user-circle class="size-5" /> {{ $post->author->name }}</span>
                    @endif
                    <span class="flex items-center gap-1.5"><x-heroicon-o-calendar class="size-5" /> {{ $post->published_at?->translatedFormat('l, d F Y') }}</span>
                    <span class="flex items-center gap-1.5"><x-heroicon-o-clock class="size-5" /> {{ $post->reading_time }} menit baca</span>
                    <span class="flex items-center gap-1.5"><x-heroicon-o-eye class="size-5" /> {{ number_format($post->views, 0, ',', '.') }}× dibaca</span>
                </div>
            </div>
        </header>

        <div class="container-page relative -mt-24 grid gap-12 pb-20 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-slate-200">
                    @if ($post->image)
                        <img src="{{ media_url($post->image) }}" alt="{{ $post->title }}" class="aspect-video w-full object-cover">
                    @endif
                    <div class="p-6 sm:p-10">
                        @if ($post->excerpt)
                            <p class="mb-8 border-l-4 border-primary-500 pl-5 text-lg font-medium text-slate-700">{{ $post->excerpt }}</p>
                        @endif
                        <div class="prose-school">{{ rich_content($post->body) }}</div>
                        <div class="mt-10 border-t border-slate-100 pt-6">
                            <x-share-buttons :title="$post->title" />
                        </div>
                    </div>
                </div>

                @if ($related->isNotEmpty())
                    <div class="mt-14">
                        <h2 class="text-2xl font-extrabold">Berita Terkait</h2>
                        <div class="mt-6 grid gap-6 sm:grid-cols-3">
                            @foreach ($related as $item)
                                <a href="{{ route('posts.show', $item) }}" class="group">
                                    <div class="aspect-[16/10] overflow-hidden rounded-2xl">
                                        <x-media :src="$item->image" :alt="$item->title" icon="heroicon-o-newspaper" class="size-full transition duration-500 group-hover:scale-105" />
                                    </div>
                                    <p class="mt-3 text-xs text-slate-500">{{ $item->published_at?->translatedFormat('d M Y') }}</p>
                                    <h3 class="mt-1 line-clamp-2 font-bold leading-snug text-slate-900 group-hover:text-primary-700">{{ $item->title }}</h3>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="space-y-6 lg:col-span-4 lg:pt-28">
                <form action="{{ route('posts.index') }}" class="relative">
                    <x-heroicon-o-magnifying-glass class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-slate-400" />
                    <input type="search" name="q" placeholder="Cari berita…" class="form-input rounded-full pl-11">
                </form>
                @if ($popular->isNotEmpty())
                    <div class="rounded-3xl bg-slate-50 p-6 ring-1 ring-slate-200">
                        <h2 class="flex items-center gap-2 font-extrabold"><x-heroicon-s-fire class="size-5 text-orange-500" /> Terpopuler</h2>
                        <ol class="mt-5 space-y-5">
                            @foreach ($popular as $i => $item)
                                <li>
                                    <a href="{{ route('posts.show', $item) }}" class="group flex gap-4">
                                        <span class="text-3xl leading-none font-extrabold text-primary-200">{{ $i + 1 }}</span>
                                        <span>
                                            <span class="line-clamp-2 text-sm font-bold leading-snug text-slate-800 group-hover:text-primary-700">{{ $item->title }}</span>
                                            <span class="mt-1 block text-xs text-slate-500">{{ $item->published_at?->translatedFormat('d M Y') }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif
                <a href="{{ route('announcements.index') }}" class="flex items-center gap-4 rounded-3xl bg-gradient-to-br from-primary-600 to-primary-800 p-6 text-white shadow-lg shadow-primary-600/20">
                    <x-heroicon-o-megaphone class="size-10 shrink-0 text-primary-200" />
                    <span><span class="block font-bold">Pengumuman Sekolah</span><span class="text-sm text-primary-100">Lihat informasi resmi terbaru →</span></span>
                </a>
            </aside>
        </div>
    </article>
</x-layouts.app>
