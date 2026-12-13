<x-layouts.app title="Pengumuman">
    <x-page-header title="Pengumuman" subtitle="Informasi resmi sekolah untuk siswa, orang tua, dan masyarakat." :breadcrumbs="['Pengumuman']" />

    <section class="container-page max-w-4xl py-14 sm:py-20">
        @if ($announcements->isEmpty())
            <x-empty-state title="Belum ada pengumuman" icon="heroicon-o-megaphone" />
        @else
            <div class="space-y-4">
                @foreach ($announcements as $a)
                    <a href="{{ route('announcements.show', $a) }}" class="group flex gap-5 rounded-3xl bg-white p-5 ring-1 transition hover:shadow-lg sm:p-6 {{ $a->is_pinned ? 'ring-amber-300 bg-amber-50/40' : 'ring-slate-200' }}">
                        <div class="hidden w-20 shrink-0 flex-col items-center justify-center rounded-2xl bg-slate-100 py-3 sm:flex">
                            <span class="text-2xl font-extrabold text-slate-900">{{ $a->published_at?->format('d') }}</span>
                            <span class="text-xs font-bold text-slate-500 uppercase">{{ $a->published_at?->translatedFormat('M Y') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                @if ($a->is_pinned)
                                    <span class="flex items-center gap-1 rounded-full bg-amber-500 px-2.5 py-0.5 font-bold text-white"><x-heroicon-s-bookmark class="size-3" /> Penting</span>
                                @endif
                                @if ($a->attachment)
                                    <span class="flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 font-semibold text-slate-600"><x-heroicon-m-paper-clip class="size-3" /> Lampiran</span>
                                @endif
                                <span class="text-slate-500 sm:hidden">{{ $a->published_at?->translatedFormat('d M Y') }}</span>
                            </div>
                            <h2 class="mt-2 text-lg font-bold leading-snug text-slate-900 group-hover:text-primary-700">{{ $a->title }}</h2>
                            <p class="mt-1.5 line-clamp-2 text-sm text-slate-600">{{ $a->summary }}</p>
                        </div>
                        <x-heroicon-m-arrow-right class="mt-1 hidden size-5 shrink-0 text-slate-300 transition group-hover:translate-x-1 group-hover:text-primary-600 sm:block" />
                    </a>
                @endforeach
            </div>
            {{ $announcements->links() }}
        @endif
    </section>
</x-layouts.app>
