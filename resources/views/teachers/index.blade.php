<x-layouts.app title="Guru & Staf">
    <x-page-header title="Guru & Tenaga Kependidikan" subtitle="Pendidik dan tenaga kependidikan profesional yang berdedikasi membimbing siswa." :breadcrumbs="['Guru & Staf']" />

    <section class="container-page py-14 sm:py-20" x-data="{ q: '' }">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-slate-600"><strong class="text-slate-900">{{ $total }}</strong> guru dan staf aktif</p>
            <div class="relative w-full sm:w-80">
                <x-heroicon-o-magnifying-glass class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-slate-400" />
                <input type="search" x-model="q" placeholder="Cari nama atau mapel…" class="form-input rounded-full pl-11">
            </div>
        </div>

        @forelse ($groups as $label => $teachers)
            <div class="mt-12">
                <h2 class="flex items-center gap-3 text-xl font-extrabold">{{ $label }} <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-sm font-semibold text-slate-500">{{ $teachers->count() }}</span></h2>
                <div class="mt-6 grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
                    @foreach ($teachers as $t)
                        <div data-person x-show="q === '' || @js(mb_strtolower($t->name.' '.$t->subject.' '.$t->position)).includes(q.toLowerCase())"
                             class="card-hover group text-center">
                            <div class="aspect-[4/5] overflow-hidden bg-gradient-to-b from-primary-50 to-slate-100">
                                <img src="{{ $t->photo_url }}" alt="{{ $t->name }}" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105">
                            </div>
                            <div class="p-4">
                                <h3 class="text-sm font-bold leading-snug text-slate-900 sm:text-base">{{ $t->name }}</h3>
                                @if ($t->position)<p class="mt-1 text-xs font-semibold text-primary-700">{{ $t->position }}</p>@endif
                                @if ($t->subject)<p class="mt-0.5 text-xs text-slate-500">{{ $t->subject }}</p>@endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <x-empty-state class="mt-10" title="Data guru belum tersedia" icon="heroicon-o-user-group" />
        @endforelse
    </section>
</x-layouts.app>
