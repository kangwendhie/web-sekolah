@props(['post'])
<article class="card-hover group flex flex-col">
    <a href="{{ route('posts.show', $post) }}" class="relative block aspect-[16/10] overflow-hidden">
        <x-media :src="$post->image" :alt="$post->title" icon="heroicon-o-newspaper" class="size-full transition duration-500 group-hover:scale-105" />
        @if ($post->category)
            <span class="absolute top-4 left-4 rounded-full bg-white/95 px-3 py-1 text-xs font-bold text-primary-700 shadow-sm backdrop-blur">{{ $post->category->name }}</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-6">
        <div class="flex items-center gap-3 text-xs font-medium text-slate-500">
            <span class="flex items-center gap-1"><x-heroicon-o-calendar class="size-4" /> {{ $post->published_at?->translatedFormat('d M Y') }}</span>
            <span class="flex items-center gap-1"><x-heroicon-o-clock class="size-4" /> {{ $post->reading_time }} menit baca</span>
        </div>
        <h3 class="mt-3 text-lg leading-snug font-bold text-slate-900 group-hover:text-primary-700">
            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
        </h3>
        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ $post->summary }}</p>
    </div>
</article>
