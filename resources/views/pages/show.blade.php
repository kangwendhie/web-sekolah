<x-layouts.app :title="$page->title" :description="$page->meta_description ?: str(strip_tags((string) $page->body))->squish()->limit(160)" :image="media_url($page->image)">
    <x-page-header :title="$page->title" :image="media_url($page->image)"
                   :breadcrumbs="$page->menu ? [$page->menu->getLabel(), $page->title] : [$page->title]" />

    <section class="container-page grid gap-12 py-14 sm:py-20 {{ $siblings->count() > 1 ? 'lg:grid-cols-12' : '' }}">
        @if ($siblings->count() > 1)
            <aside class="lg:col-span-3">
                <nav class="sticky top-28 rounded-3xl bg-slate-50 p-3 ring-1 ring-slate-200">
                    <p class="px-3 pt-2 pb-3 text-xs font-bold tracking-wider text-slate-500 uppercase">{{ $page->menu->getLabel() }}</p>
                    @foreach ($siblings as $s)
                        <a href="{{ route('pages.show', $s) }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold {{ $s->is($page) ? 'bg-white text-primary-700 shadow-sm ring-1 ring-slate-200' : 'text-slate-700 hover:bg-white' }}">
                            {{ $s->title }} @if ($s->is($page))<x-heroicon-m-chevron-right class="size-4" />@endif
                        </a>
                    @endforeach
                </nav>
            </aside>
        @endif
        <div class="{{ $siblings->count() > 1 ? 'lg:col-span-9' : 'mx-auto w-full max-w-4xl' }}">
            <div class="prose-school prose-lg">{{ rich_content($page->body) }}</div>
            <p class="mt-12 border-t border-slate-100 pt-6 text-sm text-slate-400">Terakhir diperbarui {{ $page->updated_at->translatedFormat('d F Y') }}</p>
        </div>
    </section>
</x-layouts.app>
