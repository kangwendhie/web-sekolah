@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
    'image' => null,
])
<section class="relative isolate overflow-hidden bg-slate-950">
    @if ($image)
        <img src="{{ $image }}" alt="" class="absolute inset-0 -z-10 size-full object-cover opacity-30">
    @endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-br from-primary-900 via-primary-800/95 to-slate-950/95"></div>
    <div class="bg-grid absolute inset-0 -z-10 [mask-image:radial-gradient(ellipse_at_top_right,black,transparent_70%)]"></div>
    <div class="absolute -right-24 -bottom-24 -z-10 size-96 rounded-full bg-primary-400/20 blur-3xl"></div>
    <div class="container-page py-14 sm:py-20">
        <nav class="flex flex-wrap items-center gap-1.5 text-sm text-primary-100/80" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="flex items-center gap-1 hover:text-white"><x-heroicon-m-home class="size-4" /> Beranda</a>
            @foreach ($breadcrumbs as $label => $url)
                <x-heroicon-m-chevron-right class="size-4 text-primary-200/50" />
                @if (is_string($label))
                    <a href="{{ $url }}" class="hover:text-white">{{ $label }}</a>
                @else
                    <span class="text-white">{{ $url }}</span>
                @endif
            @endforeach
        </nav>
        <h1 class="mt-4 max-w-4xl text-3xl font-extrabold text-white sm:text-5xl sm:leading-[1.1]">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-4 max-w-2xl text-base text-primary-100/90 sm:text-lg">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
