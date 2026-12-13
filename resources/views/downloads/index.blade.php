<x-layouts.app title="Unduhan">
    <x-page-header title="Pusat Unduhan" subtitle="Dokumen, formulir, dan materi resmi sekolah yang dapat diunduh." :breadcrumbs="['Unduhan']" />

    <section class="container-page max-w-5xl py-14 sm:py-20">
        @if ($categories->isNotEmpty())
            <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1">
                <a href="{{ route('downloads.index') }}" class="shrink-0 rounded-full px-4 py-2 text-sm font-semibold {{ ! $category ? 'bg-primary-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">Semua</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('downloads.index', ['kategori' => $cat]) }}" class="shrink-0 rounded-full px-4 py-2 text-sm font-semibold {{ $category === $cat ? 'bg-primary-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">{{ $cat }}</a>
                @endforeach
            </div>
        @endif

        @if ($downloads->isEmpty())
            <x-empty-state class="mt-8" title="Belum ada file" icon="heroicon-o-arrow-down-tray" />
        @else
            <div class="mt-8 divide-y divide-slate-100 overflow-hidden rounded-3xl bg-white ring-1 ring-slate-200">
                @foreach ($downloads as $d)
                    @php
                        $ext = $d->extension;
                        $color = match (true) {
                            $ext === 'PDF' => 'bg-red-50 text-red-600',
                            in_array($ext, ['DOC', 'DOCX']) => 'bg-blue-50 text-blue-600',
                            in_array($ext, ['XLS', 'XLSX', 'CSV']) => 'bg-green-50 text-green-600',
                            in_array($ext, ['PPT', 'PPTX']) => 'bg-orange-50 text-orange-600',
                            in_array($ext, ['ZIP', 'RAR']) => 'bg-amber-50 text-amber-600',
                            default => 'bg-slate-100 text-slate-600',
                        };
                    @endphp
                    <div class="flex items-center gap-4 p-5 sm:gap-5 sm:p-6">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-xl text-xs font-extrabold {{ $color }}">{{ $ext }}</span>
                        <div class="min-w-0 flex-1">
                            <h2 class="font-bold text-slate-900">{{ $d->title }}</h2>
                            @if ($d->description)<p class="mt-0.5 line-clamp-1 text-sm text-slate-500">{{ $d->description }}</p>@endif
                            <p class="mt-1 flex flex-wrap gap-x-4 text-xs text-slate-400">
                                @if ($d->category)<span>{{ $d->category }}</span>@endif
                                @if ($d->file_size)<span>{{ $d->file_size }}</span>@endif
                                <span>{{ $d->download_count }}× diunduh</span>
                            </p>
                        </div>
                        <a href="{{ route('downloads.file', $d) }}" class="btn-primary shrink-0 px-4"><x-heroicon-m-arrow-down-tray class="size-4" /><span class="hidden sm:inline">Unduh</span></a>
                    </div>
                @endforeach
            </div>
            {{ $downloads->links() }}
        @endif
    </section>
</x-layouts.app>
