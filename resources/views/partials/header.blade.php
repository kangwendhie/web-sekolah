@php
    $schoolName = setting('school_name', config('app.name'));
    $logo = media_url(setting('logo'));
    $socials = collect(['facebook', 'instagram', 'youtube', 'tiktok', 'x'])
        ->mapWithKeys(fn ($s) => [$s => setting('social_'.$s)])->filter();
@endphp
{{-- Bilah atas --}}
<div class="hidden bg-slate-950 text-xs text-slate-300 lg:block">
    <div class="container-page flex h-10 items-center justify-between">
        <div class="flex items-center gap-6">
            @if (setting('phone'))
                <a href="tel:{{ preg_replace('/[^\d+]/', '', setting('phone')) }}" class="flex items-center gap-1.5 hover:text-white">
                    <x-heroicon-m-phone class="size-3.5" /> {{ setting('phone') }}
                </a>
            @endif
            @if (setting('email'))
                <a href="mailto:{{ setting('email') }}" class="flex items-center gap-1.5 hover:text-white">
                    <x-heroicon-m-envelope class="size-3.5" /> {{ setting('email') }}
                </a>
            @endif
            @if (setting('office_hours'))
                <span class="flex items-center gap-1.5"><x-heroicon-m-clock class="size-3.5" /> {{ setting('office_hours') }}</span>
            @endif
        </div>
        <div class="flex items-center gap-4">
            @if (setting('school_npsn'))
                <span>NPSN {{ setting('school_npsn') }}</span>
            @endif
            @if (setting('school_accreditation'))
                <span>Akreditasi {{ setting('school_accreditation') }}</span>
            @endif
            @if ($socials->isNotEmpty())
                <span class="h-4 w-px bg-white/15"></span>
                @foreach ($socials as $name => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener" class="hover:text-white" aria-label="{{ ucfirst($name) }}">
                        <x-social-icon :name="$name" class="size-3.5" />
                    </a>
                @endforeach
            @endif
        </div>
    </div>
</div>

{{--
    Panel pencarian & menu mobile sengaja diletakkan di LUAR <header>: header memakai
    backdrop-blur, dan elemen dengan backdrop-filter menjadi bingkai bagi turunan
    `position: fixed`, sehingga panel layar penuh akan terpotong setinggi header.
    Pembungkus `display: contents` tidak membentuk kotak, jadi header tetap bisa `sticky`.
--}}
<div x-data="{ mobile: false, search: false, scrolled: false }"
     x-init="scrolled = window.scrollY > 10"
     x-effect="document.documentElement.style.overflow = (mobile || search) ? 'hidden' : ''"
     @scroll.window="scrolled = window.scrollY > 10"
     @keydown.escape.window="mobile = false; search = false"
     style="display: contents">
<header :class="scrolled ? 'shadow-lg shadow-slate-900/5 bg-white/90' : 'bg-white'"
        class="sticky top-0 z-50 border-b border-slate-200/70 backdrop-blur-xl transition">
    <div class="container-page flex h-[72px] items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
            @if ($logo)
                <img src="{{ $logo }}" alt="Logo {{ $schoolName }}" class="size-11 shrink-0 object-contain">
            @else
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 text-white shadow-md shadow-primary-600/30">
                    <x-heroicon-s-academic-cap class="size-6" />
                </span>
            @endif
            <span class="min-w-0 leading-tight">
                <span class="block truncate text-[15px] font-extrabold text-slate-900 sm:text-base">{{ $schoolName }}</span>
                @if (setting('school_tagline'))
                    <span class="block truncate text-xs text-slate-500">{{ setting('school_tagline') }}</span>
                @endif
            </span>
        </a>

        {{-- Navigasi desktop --}}
        <nav class="hidden items-center gap-1 xl:flex" aria-label="Navigasi utama">
            @foreach ($navigation as $menu)
                @if (isset($menu['children']))
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button" @click="open = !open" :aria-expanded="open"
                                class="flex items-center gap-1 rounded-full px-3.5 py-2 text-sm font-semibold transition {{ $menu['active'] ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:text-primary-700 hover:bg-slate-50' }}">
                            {{ $menu['label'] }}
                            <x-heroicon-m-chevron-down class="size-4 transition" ::class="open && 'rotate-180'" />
                        </button>
                        <div x-cloak x-show="open" x-transition.origin.top
                             class="absolute top-full left-1/2 w-72 -translate-x-1/2 pt-3">
                            <div class="rounded-2xl bg-white p-2 shadow-2xl shadow-slate-900/10 ring-1 ring-slate-200">
                                @foreach ($menu['children'] as $child)
                                    <a href="{{ $child['url'] }}"
                                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-primary-50 hover:text-primary-700 {{ url()->current() === $child['url'] ? 'bg-primary-50 text-primary-700' : '' }}">
                                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                                            @svg($child['icon'] ?? 'heroicon-o-document-text', 'size-4')
                                        </span>
                                        {{ $child['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ $menu['url'] }}"
                       class="rounded-full px-3.5 py-2 text-sm font-semibold transition {{ $menu['active'] ? 'text-primary-700 bg-primary-50' : 'text-slate-700 hover:text-primary-700 hover:bg-slate-50' }}">
                        {{ $menu['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <button type="button" @click="search = true; $nextTick(() => $refs.q.focus())"
                    class="flex size-10 items-center justify-center rounded-full text-slate-600 hover:bg-slate-100" aria-label="Cari">
                <x-heroicon-o-magnifying-glass class="size-5" />
            </button>
            @if (setting('spmb_active'))
                <a href="{{ safe_url(setting('spmb_url'), route('contact')) }}" class="btn-primary hidden sm:inline-flex">
                    <x-heroicon-m-pencil-square class="size-4" /> Daftar SPMB
                </a>
            @endif
            <button type="button" @click="mobile = true" class="flex size-10 items-center justify-center rounded-full text-slate-700 hover:bg-slate-100 xl:hidden" aria-label="Buka menu">
                <x-heroicon-o-bars-3 class="size-6" />
            </button>
        </div>
    </div>
</header>

    {{-- Pencarian --}}
    <div x-cloak x-show="search" x-transition.opacity class="fixed inset-0 z-[60] bg-slate-950/50 backdrop-blur-sm" @click.self="search = false">
        <form action="{{ route('search') }}" method="get" x-show="search" x-transition
              class="mx-auto mt-24 flex max-w-2xl items-center gap-3 rounded-2xl bg-white p-3 shadow-2xl">
            <x-heroicon-o-magnifying-glass class="ml-2 size-6 shrink-0 text-slate-400" />
            <input x-ref="q" type="search" name="q" placeholder="Cari berita, pengumuman, agenda…" required minlength="2"
                   class="w-full border-0 bg-transparent py-2 text-lg text-slate-900 placeholder:text-slate-400 focus:ring-0 focus:outline-none">
            <button class="btn-primary shrink-0">Cari</button>
        </form>
    </div>

    {{-- Menu mobile --}}
    <div x-cloak x-show="mobile" class="fixed inset-0 z-[60] xl:hidden">
        <div x-show="mobile" x-transition.opacity class="absolute inset-0 bg-slate-950/50" @click="mobile = false"></div>
        <nav x-show="mobile" x-transition:enter="transition duration-300" x-transition:enter-start="translate-x-full"
             x-transition:leave="transition duration-200" x-transition:leave-end="translate-x-full"
             class="absolute inset-y-0 right-0 flex w-full max-w-sm flex-col overflow-y-auto bg-white shadow-2xl" aria-label="Menu mobile">
            <div class="flex h-[72px] items-center justify-between border-b border-slate-100 px-5">
                <span class="font-extrabold text-slate-900">Menu</span>
                <button type="button" @click="mobile = false" class="flex size-10 items-center justify-center rounded-full hover:bg-slate-100" aria-label="Tutup menu">
                    <x-heroicon-o-x-mark class="size-6" />
                </button>
            </div>
            <div class="flex-1 space-y-1 p-4">
                @foreach ($navigation as $menu)
                    @if (isset($menu['children']))
                        <div x-data="{ open: @js($menu['active']) }">
                            <button type="button" @click="open = !open" class="flex w-full items-center justify-between rounded-xl px-4 py-3 text-left font-semibold {{ $menu['active'] ? 'text-primary-700' : 'text-slate-800' }} hover:bg-slate-50">
                                {{ $menu['label'] }}
                                <x-heroicon-m-chevron-down class="size-5 transition" ::class="open && 'rotate-180'" />
                            </button>
                            <div x-show="open" x-collapse class="ml-4 border-l border-slate-200 pl-2">
                                @foreach ($menu['children'] as $child)
                                    <a href="{{ $child['url'] }}" class="block rounded-lg px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-primary-700">{{ $child['label'] }}</a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ $menu['url'] }}" class="block rounded-xl px-4 py-3 font-semibold {{ $menu['active'] ? 'text-primary-700 bg-primary-50' : 'text-slate-800 hover:bg-slate-50' }}">{{ $menu['label'] }}</a>
                    @endif
                @endforeach
            </div>
            @if (setting('spmb_active'))
                <div class="border-t border-slate-100 p-4">
                    <a href="{{ safe_url(setting('spmb_url'), route('contact')) }}" class="btn-primary w-full">Daftar SPMB {{ setting('spmb_year') }}</a>
                </div>
            @endif
        </nav>
    </div>
</div>
