<x-layouts.app :title="$announcement->title" :description="$announcement->summary">
    <x-page-header :title="$announcement->title" :breadcrumbs="['Pengumuman' => route('announcements.index'), 'Detail']">
        <p class="mt-5 flex items-center gap-2 text-sm text-primary-100"><x-heroicon-o-calendar class="size-5" /> {{ $announcement->published_at?->translatedFormat('l, d F Y · H:i') }} WIB</p>
    </x-page-header>

    <section class="container-page grid gap-12 py-14 sm:py-20 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="prose-school">{{ rich_content($announcement->body) }}</div>

            @if ($announcement->attachment)
                <a href="{{ media_url($announcement->attachment) }}" target="_blank" rel="noopener"
                   class="mt-10 flex items-center gap-4 rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200 transition hover:bg-primary-50 hover:ring-primary-200">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-primary-600 text-white"><x-heroicon-o-document-arrow-down class="size-6" /></span>
                    <span class="flex-1"><span class="block font-bold text-slate-900">Unduh Lampiran</span><span class="text-sm text-slate-500">{{ strtoupper(pathinfo($announcement->attachment, PATHINFO_EXTENSION)) }}</span></span>
                    <x-heroicon-m-arrow-down-tray class="size-5 text-primary-600" />
                </a>
            @endif

            <div class="mt-10 border-t border-slate-100 pt-6"><x-share-buttons :title="$announcement->title" /></div>
        </div>
        <aside class="lg:col-span-4">
            <div class="sticky top-28 rounded-3xl bg-slate-50 p-6 ring-1 ring-slate-200">
                <h2 class="font-extrabold">Pengumuman Lainnya</h2>
                <div class="mt-4 divide-y divide-slate-200">
                    @forelse ($others as $o)
                        <a href="{{ route('announcements.show', $o) }}" class="group block py-3.5">
                            <span class="text-xs text-slate-500">{{ $o->published_at?->translatedFormat('d M Y') }}</span>
                            <span class="mt-0.5 block text-sm font-bold leading-snug text-slate-800 group-hover:text-primary-700">{{ $o->title }}</span>
                        </a>
                    @empty
                        <p class="py-3 text-sm text-slate-500">Tidak ada pengumuman lain.</p>
                    @endforelse
                </div>
                <a href="{{ route('announcements.index') }}" class="btn-light mt-4 w-full">Semua pengumuman</a>
            </div>
        </aside>
    </section>
</x-layouts.app>
