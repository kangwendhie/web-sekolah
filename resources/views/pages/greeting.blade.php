@php
    $greeting = trim((string) setting('principal_greeting', ''));
    $paragraphs = $greeting !== '' ? preg_split('/\n\s*\n/', $greeting) : [];
    $missions = collect(preg_split('/\r\n|\r|\n/', (string) setting('mission', '')))->map(fn ($m) => trim($m, " \t-•*"))->filter()->values();
@endphp
<x-layouts.app title="Sambutan Kepala Sekolah">
    <x-page-header title="Sambutan Kepala Sekolah" :breadcrumbs="['Profil', 'Sambutan']" />

    <section class="container-page grid gap-12 py-14 sm:py-20 lg:grid-cols-12">
        <aside class="lg:col-span-4">
            <div class="sticky top-28">
                <div class="overflow-hidden rounded-[2rem] bg-gradient-to-br from-primary-100 to-primary-50 shadow-xl">
                    @if ($photo = media_url(setting('principal_photo')))
                        <img src="{{ $photo }}" alt="{{ setting('principal_name') }}" class="aspect-[4/5] w-full object-cover">
                    @else
                        <div class="flex aspect-[4/5] items-center justify-center"><x-heroicon-o-user class="size-32 text-primary-300" /></div>
                    @endif
                </div>
                <div class="mt-5 text-center">
                    <p class="text-lg font-extrabold text-slate-900">{{ setting('principal_name', 'Kepala Sekolah') }}</p>
                    <p class="text-primary-700">{{ setting('principal_title', 'Kepala Sekolah') }}</p>
                </div>
            </div>
        </aside>
        <div class="lg:col-span-8">
            <div class="prose-school prose-lg">
                @forelse ($paragraphs as $p)
                    <p>{!! nl2br(e(trim($p))) !!}</p>
                @empty
                    <p>Kata sambutan kepala sekolah belum diisi. Silakan lengkapi melalui panel admin pada menu <em>Pengaturan Situs › Kepala Sekolah</em>.</p>
                @endforelse
            </div>

            @if (setting('vision') || $missions->isNotEmpty())
                <div class="mt-14 grid gap-6 md:grid-cols-2">
                    @if (setting('vision'))
                        <div class="rounded-3xl bg-primary-600 p-8 text-white shadow-xl shadow-primary-600/25">
                            <x-heroicon-o-eye class="size-8 text-primary-200" />
                            <h2 class="mt-4 text-xl font-extrabold text-white">Visi</h2>
                            <p class="mt-2 leading-relaxed text-primary-50">{{ setting('vision') }}</p>
                        </div>
                    @endif
                    @if ($missions->isNotEmpty())
                        <div class="rounded-3xl bg-slate-50 p-8 ring-1 ring-slate-200">
                            <x-heroicon-o-rocket-launch class="size-8 text-primary-600" />
                            <h2 class="mt-4 text-xl font-extrabold">Misi</h2>
                            <ol class="mt-3 space-y-2.5 text-slate-700">
                                @foreach ($missions as $i => $m)
                                    <li class="flex gap-3"><span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-primary-100 text-xs font-bold text-primary-700">{{ $i + 1 }}</span> {{ $m }}</li>
                                @endforeach
                            </ol>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
