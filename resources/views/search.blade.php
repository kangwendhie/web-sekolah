<x-layouts.app title="Pencarian">
    <x-page-header title="Pencarian" :breadcrumbs="['Pencarian']">
        <form action="{{ route('search') }}" class="mt-8 flex max-w-2xl gap-2 rounded-full bg-white p-2 shadow-xl">
            <input type="search" name="q" value="{{ $q }}" placeholder="Ketik kata kunci…" required minlength="2"
                   class="w-full border-0 bg-transparent px-4 text-slate-900 placeholder:text-slate-400 focus:ring-0 focus:outline-none">
            <button class="btn-primary shrink-0"><x-heroicon-m-magnifying-glass class="size-4" /> Cari</button>
        </form>
    </x-page-header>

    <section class="container-page max-w-4xl py-14 sm:py-20">
        @if ($q === '')
            <x-empty-state title="Mulai mencari" description="Cari berita, pengumuman, agenda, atau halaman di situs ini." icon="heroicon-o-magnifying-glass" />
        @elseif ($results->isEmpty())
            <x-empty-state title="Tidak ada hasil" description="Tidak ditemukan konten yang cocok dengan “{{ $q }}”. Coba kata kunci lain." icon="heroicon-o-face-frown" />
        @else
            <p class="text-slate-600">Ditemukan <strong class="text-slate-900">{{ $results->count() }}</strong> hasil untuk “<strong class="text-slate-900">{{ $q }}</strong>”</p>
            <div class="mt-8 space-y-4">
                @foreach ($results as $r)
                    <a href="{{ $r['url'] }}" class="group block rounded-2xl bg-white p-6 ring-1 ring-slate-200 transition hover:shadow-lg hover:ring-primary-200">
                        <div class="flex items-center gap-3 text-xs">
                            <span class="chip">{{ $r['type'] }}</span>
                            @if ($r['date'])<span class="text-slate-500">{{ $r['date']->translatedFormat('d M Y') }}</span>@endif
                        </div>
                        <h2 class="mt-2 text-lg font-bold text-slate-900 group-hover:text-primary-700">{{ $r['title'] }}</h2>
                        <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ $r['summary'] }}</p>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.app>
