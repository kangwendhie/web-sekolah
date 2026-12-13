<x-layouts.app :title="$item->name" :description="$item->description" :image="media_url($item->image)">
    <x-page-header :title="$item->name" :breadcrumbs="['Ekstrakurikuler' => route('extracurriculars.index'), $item->name]" />

    <section class="container-page grid gap-12 py-14 sm:py-20 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="aspect-video overflow-hidden rounded-3xl shadow-lg"><x-media :src="$item->image" :alt="$item->name" icon="heroicon-o-sparkles" class="size-full" /></div>
            <div class="prose-school mt-10">
                @foreach (preg_split('/\n\s*\n/', (string) $item->description) as $para)
                    <p>{!! nl2br(e(trim($para))) !!}</p>
                @endforeach
            </div>
        </div>
        <aside class="space-y-6 lg:col-span-4">
            <div class="rounded-3xl bg-slate-50 p-6 ring-1 ring-slate-200">
                <h2 class="font-extrabold">Informasi</h2>
                <dl class="mt-4 space-y-4 text-sm">
                    <div class="flex gap-3"><x-heroicon-o-user class="size-5 shrink-0 text-primary-600" /><div><dt class="text-slate-500">Pembina</dt><dd class="font-semibold text-slate-900">{{ $item->coach ?: '—' }}</dd></div></div>
                    <div class="flex gap-3"><x-heroicon-o-clock class="size-5 shrink-0 text-primary-600" /><div><dt class="text-slate-500">Jadwal latihan</dt><dd class="font-semibold text-slate-900">{{ $item->schedule ?: '—' }}</dd></div></div>
                </dl>
            </div>
            @if ($others->isNotEmpty())
                <div class="rounded-3xl bg-white p-6 ring-1 ring-slate-200">
                    <h2 class="font-extrabold">Ekstrakurikuler Lainnya</h2>
                    <div class="mt-4 space-y-3">
                        @foreach ($others as $o)
                            <a href="{{ route('extracurriculars.show', $o) }}" class="group flex items-center gap-3">
                                <div class="size-14 shrink-0 overflow-hidden rounded-xl"><x-media :src="$o->image" :alt="$o->name" icon="heroicon-o-sparkles" class="size-full" /></div>
                                <span class="text-sm font-bold text-slate-800 group-hover:text-primary-700">{{ $o->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </section>
</x-layouts.app>
