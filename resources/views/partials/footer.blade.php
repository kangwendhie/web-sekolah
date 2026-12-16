@php
    $schoolName = setting('school_name', config('app.name'));
    $logo = media_url(setting('logo'));
    $socials = collect(['facebook', 'instagram', 'youtube', 'tiktok', 'x'])
        ->mapWithKeys(fn ($s) => [$s => setting('social_'.$s)])->filter();
@endphp
<footer class="relative overflow-hidden bg-slate-950 text-slate-400">
    <div class="pointer-events-none absolute -top-40 left-1/2 h-80 w-[60rem] -translate-x-1/2 rounded-full bg-primary-600/20 blur-3xl"></div>
    <div class="container-page relative grid gap-12 py-16 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                @if ($logo)
                    <img src="{{ $logo }}" alt="" class="size-12 object-contain">
                @else
                    <span class="flex size-12 items-center justify-center rounded-xl bg-primary-600 text-white"><x-heroicon-s-academic-cap class="size-7" /></span>
                @endif
                <span class="text-lg font-extrabold text-white">{{ $schoolName }}</span>
            </a>
            @if (setting('footer_about'))
                <p class="mt-5 text-sm leading-relaxed">{{ setting('footer_about') }}</p>
            @endif
            @if ($socials->isNotEmpty())
                <div class="mt-6 flex gap-2">
                    @foreach ($socials as $name => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($name) }}"
                           class="flex size-10 items-center justify-center rounded-full bg-white/5 text-slate-300 ring-1 ring-white/10 transition hover:bg-primary-600 hover:text-white">
                            <x-social-icon :name="$name" class="size-4" />
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="grid grid-cols-2 gap-8 lg:col-span-4">
            <div>
                <h3 class="text-sm font-bold text-white">Profil</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('greeting') }}" class="hover:text-white">Sambutan</a></li>
                    <li><a href="{{ route('teachers.index') }}" class="hover:text-white">Guru & Staf</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="hover:text-white">Fasilitas</a></li>
                    <li><a href="{{ route('achievements.index') }}" class="hover:text-white">Prestasi</a></li>
                    <li><a href="{{ route('extracurriculars.index') }}" class="hover:text-white">Ekstrakurikuler</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-bold text-white">Informasi</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('posts.index') }}" class="hover:text-white">Berita</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="hover:text-white">Pengumuman</a></li>
                    <li><a href="{{ route('events.index') }}" class="hover:text-white">Agenda</a></li>
                    <li><a href="{{ route('albums.index') }}" class="hover:text-white">Galeri</a></li>
                    <li><a href="{{ route('downloads.index') }}" class="hover:text-white">Unduhan</a></li>
                </ul>
            </div>
        </div>

        <div class="lg:col-span-4">
            <h3 class="text-sm font-bold text-white">Hubungi Kami</h3>
            <ul class="mt-4 space-y-3 text-sm">
                @if (setting('address'))
                    <li class="flex gap-3"><x-heroicon-o-map-pin class="mt-0.5 size-5 shrink-0 text-primary-400" /><span>{{ setting('address') }}</span></li>
                @endif
                @if (setting('phone'))
                    <li class="flex gap-3"><x-heroicon-o-phone class="mt-0.5 size-5 shrink-0 text-primary-400" /><a href="tel:{{ preg_replace('/[^\d+]/', '', setting('phone')) }}" class="hover:text-white">{{ setting('phone') }}</a></li>
                @endif
                @if (setting('email'))
                    <li class="flex gap-3"><x-heroicon-o-envelope class="mt-0.5 size-5 shrink-0 text-primary-400" /><a href="mailto:{{ setting('email') }}" class="hover:text-white">{{ setting('email') }}</a></li>
                @endif
                @if (setting('office_hours'))
                    <li class="flex gap-3"><x-heroicon-o-clock class="mt-0.5 size-5 shrink-0 text-primary-400" /><span>{{ setting('office_hours') }}</span></li>
                @endif
            </ul>
        </div>
    </div>
    <div class="relative border-t border-white/10">
        <div class="container-page flex flex-col items-center justify-between gap-3 py-6 text-xs sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ $schoolName }}. Hak cipta dilindungi.</p>
            <p>Dikembangkan oleh <span class="font-semibold text-white">kangwendhie</span></p>
            <div class="flex items-center gap-5">
                <a href="{{ route('sitemap') }}" class="hover:text-white">Peta Situs</a>
                <a href="{{ url('/admin') }}" class="hover:text-white">Masuk Admin</a>
            </div>
        </div>
    </div>
</footer>
