@php
    $levels = \App\Enums\AchievementLevel::cases();
    $cats = \App\Enums\AchievementCategory::cases();
@endphp
<x-layouts.app title="Prestasi">
    <x-page-header title="Prestasi Sekolah" subtitle="Capaian membanggakan siswa dan guru di berbagai tingkat kompetisi." :breadcrumbs="['Prestasi']" />

    <section class="container-page py-14 sm:py-20">
        <form method="get" class="flex flex-wrap items-center gap-3" x-data @change="$el.submit()">
            <select name="tingkat" class="form-input w-auto rounded-full py-2 pr-10 text-sm" aria-label="Filter tingkat">
                <option value="">Semua tingkat</option>
                @foreach ($levels as $l)
                    <option value="{{ $l->value }}" @selected($level === $l)>{{ $l->getLabel() }}</option>
                @endforeach
            </select>
            <select name="bidang" class="form-input w-auto rounded-full py-2 pr-10 text-sm" aria-label="Filter bidang">
                <option value="">Semua bidang</option>
                @foreach ($cats as $c)
                    <option value="{{ $c->value }}" @selected($category === $c)>{{ $c->getLabel() }}</option>
                @endforeach
            </select>
            @if ($level || $category)
                <a href="{{ route('achievements.index') }}" class="text-sm font-semibold text-primary-700">Reset filter</a>
            @endif
            <noscript><button class="btn-primary py-2">Terapkan</button></noscript>
        </form>

        @if ($achievements->isEmpty())
            <x-empty-state class="mt-10" title="Belum ada prestasi" icon="heroicon-o-trophy" />
        @else
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($achievements as $ach)
                    <article class="card-hover flex flex-col">
                        <div class="relative aspect-[16/10] overflow-hidden">
                            <x-media :src="$ach->image" :alt="$ach->title" icon="heroicon-o-trophy" class="size-full" />
                            @if ($ach->rank)
                                <span class="absolute top-4 left-4 flex items-center gap-1.5 rounded-full bg-amber-400 px-3 py-1 text-xs font-extrabold text-amber-950 shadow"><x-heroicon-s-trophy class="size-3.5" /> {{ $ach->rank }}</span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <div class="flex flex-wrap gap-2">
                                <span class="chip">{{ $ach->level->getLabel() }}</span>
                                <span class="chip bg-slate-100 text-slate-600 ring-slate-200">{{ $ach->category->getLabel() }}</span>
                            </div>
                            <h2 class="mt-3 text-lg font-bold leading-snug text-slate-900">{{ $ach->title }}</h2>
                            @if ($ach->description)
                                <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ $ach->description }}</p>
                            @endif
                            <dl class="mt-auto space-y-1.5 pt-5 text-sm text-slate-500">
                                @if ($ach->participant)<div class="flex items-center gap-2"><x-heroicon-o-user class="size-4" /> {{ $ach->participant }}</div>@endif
                                @if ($ach->organizer)<div class="flex items-center gap-2"><x-heroicon-o-building-office class="size-4" /> {{ $ach->organizer }}</div>@endif
                                @if ($ach->date)<div class="flex items-center gap-2"><x-heroicon-o-calendar class="size-4" /> {{ $ach->date->translatedFormat('d F Y') }}</div>@endif
                            </dl>
                        </div>
                    </article>
                @endforeach
            </div>
            {{ $achievements->links() }}
        @endif
    </section>
</x-layouts.app>
