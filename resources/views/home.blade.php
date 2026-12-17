@php
    $schoolName = setting('school_name', config('app.name'));
    $heroImage = media_url(setting('hero_image'));
    $principalPhoto = media_url(setting('principal_photo'));
    $missions = collect(preg_split('/\r\n|\r|\n/', (string) setting('mission', '')))->map(fn ($m) => trim($m, " \t-•*"))->filter()->values();
    $greeting = trim((string) setting('principal_greeting', ''));
@endphp
<x-layouts.app>
    {{-- ================= HERO ================= --}}
    @if ($sliders->isNotEmpty())
        <section x-data="heroSlider({{ $sliders->count() }})" @touchstart.passive="touchStart" @touchend="touchEnd"
                 class="relative isolate h-[78vh] min-h-[520px] overflow-hidden bg-slate-950" aria-roledescription="carousel">
            @foreach ($sliders as $i => $slide)
                <div x-show="active === {{ $i }}" @if ($i > 0) x-cloak @endif
                     x-transition:enter="transition duration-1000" x-transition:enter-start="opacity-0" x-transition:leave="transition duration-1000" x-transition:leave-end="opacity-0"
                     class="absolute inset-0" role="group" aria-label="Slide {{ $i + 1 }} dari {{ $sliders->count() }}">
                    @php $hasText = $slide->title || $slide->subtitle || $slide->button_text; @endphp
                    <img src="{{ media_url($slide->image) }}" alt="{{ $slide->title }}" class="absolute inset-0 size-full scale-105 object-cover" @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                    @if ($hasText)
                        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-slate-950/45 to-transparent"></div>
                    @endif
                    <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-slate-950/70 to-transparent"></div>
                    <div class="container-page relative flex h-full items-center">
                        <div class="max-w-xl pb-16">
                            @if ($slide->title)
                                <h2 class="text-3xl font-bold text-white drop-shadow-md sm:text-5xl sm:leading-[1.1]">{{ $slide->title }}</h2>
                            @endif
                            @if ($slide->subtitle)
                                <p class="text-lg text-white/90 drop-shadow sm:text-xl @if ($slide->title) mt-5 @endif">{{ $slide->subtitle }}</p>
                            @endif
                            @if ($slide->button_text)
                                <div class="mt-8 flex flex-wrap gap-3">
                                    <a href="{{ safe_url($slide->button_url) }}" class="btn-primary px-7 py-3.5 text-base">{{ $slide->button_text }} <x-heroicon-m-arrow-right class="size-5" /></a>
                                    <a href="{{ route('greeting') }}" class="btn-ghost px-7 py-3.5 text-base">Kenali Kami</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
            @if ($sliders->count() > 1)
                <div class="container-page absolute inset-x-0 bottom-28 flex items-center gap-3 sm:bottom-32">
                    @foreach ($sliders as $i => $slide)
                        <button type="button" @click="go({{ $i }})" class="h-1.5 rounded-full transition-all" :class="active === {{ $i }} ? 'w-10 bg-white' : 'w-5 bg-white/40 hover:bg-white/70'" aria-label="Ke slide {{ $i + 1 }}"></button>
                    @endforeach
                    <div class="ml-auto hidden gap-2 sm:flex">
                        <button type="button" @click="prev" class="flex size-11 items-center justify-center rounded-full text-white ring-1 ring-white/30 backdrop-blur hover:bg-white/10" aria-label="Sebelumnya"><x-heroicon-m-arrow-left class="size-5" /></button>
                        <button type="button" @click="next" class="flex size-11 items-center justify-center rounded-full text-white ring-1 ring-white/30 backdrop-blur hover:bg-white/10" aria-label="Berikutnya"><x-heroicon-m-arrow-right class="size-5" /></button>
                    </div>
                </div>
            @endif
        </section>
    @else
        <section class="relative isolate overflow-hidden bg-slate-950">
            @if ($heroImage)
                <img src="{{ $heroImage }}" alt="" class="absolute inset-0 -z-10 size-full object-cover opacity-40" fetchpriority="high">
            @endif
            <div class="absolute inset-0 -z-10 bg-gradient-to-br from-primary-900 via-primary-800/90 to-slate-950/90"></div>
            <div class="bg-grid absolute inset-0 -z-10 [mask-image:radial-gradient(ellipse_at_center,black,transparent_75%)]"></div>
            <div class="absolute top-20 -left-32 -z-10 size-[28rem] rounded-full bg-primary-500/30 blur-3xl"></div>
            <div class="absolute -right-20 bottom-0 -z-10 size-[24rem] rounded-full bg-sky-400/20 blur-3xl"></div>
            <div class="container-page grid items-center gap-12 pt-20 pb-36 lg:grid-cols-2 lg:pt-28 lg:pb-44">
                <div>
                    @if (setting('school_accreditation'))
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-sm font-semibold text-white ring-1 ring-white/20 backdrop-blur">
                            <x-heroicon-s-check-badge class="size-5 text-amber-300" /> Terakreditasi {{ setting('school_accreditation') }}
                        </span>
                    @endif
                    <h1 class="mt-6 text-4xl font-extrabold text-white sm:text-6xl sm:leading-[1.05]">
                        {{ setting('hero_title', 'Selamat Datang di '.$schoolName) }}
                    </h1>
                    <p class="mt-6 max-w-xl text-lg text-primary-100/90">
                        {{ setting('hero_subtitle', setting('school_tagline', 'Membangun generasi cerdas, berkarakter, dan siap menghadapi masa depan.')) }}
                    </p>
                    <div class="mt-9 flex flex-wrap gap-3">
                        @if (setting('spmb_active'))
                            <a href="{{ safe_url(setting('spmb_url'), route('contact')) }}" class="btn bg-white px-7 py-3.5 text-base text-primary-800 shadow-xl hover:bg-primary-50">Daftar SPMB {{ setting('spmb_year') }} <x-heroicon-m-arrow-right class="size-5" /></a>
                        @else
                            <a href="{{ route('greeting') }}" class="btn bg-white px-7 py-3.5 text-base text-primary-800 shadow-xl hover:bg-primary-50">Kenali Kami <x-heroicon-m-arrow-right class="size-5" /></a>
                        @endif
                        <a href="{{ route('posts.index') }}" class="btn-ghost px-7 py-3.5 text-base">Berita Terkini</a>
                    </div>
                </div>
                <div class="relative hidden lg:block">
                    <div class="relative mx-auto aspect-square max-w-md">
                        <div class="absolute inset-0 rotate-6 rounded-[3rem] bg-gradient-to-br from-primary-400/40 to-sky-300/20 ring-1 ring-white/20"></div>
                        <div class="absolute inset-0 -rotate-3 overflow-hidden rounded-[3rem] bg-white/10 ring-1 ring-white/20 backdrop-blur">
                            @if ($logo = media_url(setting('logo')))
                                <img src="{{ $logo }}" alt="Logo {{ $schoolName }}" class="size-full object-contain p-16">
                            @else
                                <div class="flex size-full items-center justify-center"><x-heroicon-s-academic-cap class="size-48 text-white/80" /></div>
                            @endif
                        </div>
                        <div class="absolute -bottom-6 -left-8 flex items-center gap-3 rounded-2xl bg-white p-4 shadow-2xl">
                            <span class="flex size-11 items-center justify-center rounded-xl bg-amber-100 text-amber-600"><x-heroicon-s-trophy class="size-6" /></span>
                            <div><p class="text-xs text-slate-500">Prestasi diraih</p><p class="text-lg font-extrabold text-slate-900">{{ number_format($stats[3]['value'], 0, ',', '.') }}+</p></div>
                        </div>
                        <div class="absolute -top-4 -right-6 flex items-center gap-3 rounded-2xl bg-white p-4 shadow-2xl">
                            <span class="flex size-11 items-center justify-center rounded-xl bg-primary-100 text-primary-600"><x-heroicon-s-user-group class="size-6" /></span>
                            <div><p class="text-xs text-slate-500">Guru & staf</p><p class="text-lg font-extrabold text-slate-900">{{ $stats[1]['value'] }}</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= STATISTIK ================= --}}
    <section class="relative z-10 -mt-20">
        <div class="container-page">
            <div class="grid grid-cols-2 gap-px overflow-hidden rounded-3xl bg-slate-200 shadow-2xl shadow-slate-900/10 ring-1 ring-slate-200 lg:grid-cols-4">
                @foreach ($stats as $stat)
                    <div x-data="counter({{ $stat['value'] }})" x-intersect.once="start" class="flex items-center gap-4 bg-white p-6 sm:p-8">
                        <span class="hidden size-14 shrink-0 items-center justify-center rounded-2xl bg-primary-50 text-primary-600 sm:flex">@svg($stat['icon'], 'size-7')</span>
                        <div>
                            <p class="text-3xl font-extrabold text-slate-900 sm:text-4xl" x-text="formatted">{{ number_format($stat['value'], 0, ',', '.') }}</p>
                            <p class="mt-1 text-sm font-medium text-slate-500">{{ $stat['label'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= PENGUMUMAN TERSEMAT ================= --}}
    @if ($pinned->isNotEmpty())
        <section class="container-page mt-10">
            <div class="flex items-center gap-4 overflow-hidden rounded-2xl bg-amber-50 py-3 pr-4 pl-3 ring-1 ring-amber-200">
                <span class="flex shrink-0 items-center gap-1.5 rounded-xl bg-amber-500 px-3 py-1.5 text-xs font-bold text-white"><x-heroicon-s-megaphone class="size-4" /> PENTING</span>
                <div class="relative flex-1 overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_4%,black_96%,transparent)]">
                    <div class="flex w-max animate-marquee gap-12 hover:[animation-play-state:paused]">
                        @foreach ([1, 2] as $loopTwice)
                            @foreach ($pinned as $a)
                                <a href="{{ route('announcements.show', $a) }}" class="text-sm font-semibold whitespace-nowrap text-amber-900 hover:underline" @if ($loopTwice === 2) aria-hidden="true" tabindex="-1" @endif>{{ $a->title }}</a>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= SAMBUTAN & PROFIL ================= --}}
    <section class="py-20 sm:py-28">
        <div class="container-page grid items-center gap-14 lg:grid-cols-12">
            <div class="relative mx-auto w-full max-w-sm lg:col-span-5 lg:max-w-none">
                <div class="absolute -top-6 -left-6 size-40 rounded-full bg-primary-100"></div>
                <div class="bg-dots absolute -right-4 -bottom-6 size-40"></div>
                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-primary-100 to-primary-50 shadow-xl">
                    @if ($principalPhoto)
                        <img src="{{ $principalPhoto }}" alt="{{ setting('principal_name') }}" class="aspect-[4/5] w-full object-cover" loading="lazy">
                    @else
                        <div class="flex aspect-[4/5] items-center justify-center"><x-heroicon-o-user class="size-32 text-primary-300" /></div>
                    @endif
                    <div class="absolute inset-x-4 bottom-4 rounded-2xl bg-white/95 p-5 shadow-lg backdrop-blur">
                        <p class="font-extrabold text-slate-900">{{ setting('principal_name', 'Kepala Sekolah') }}</p>
                        <p class="text-sm text-primary-700">{{ setting('principal_title', 'Kepala Sekolah') }}</p>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-7">
                <span class="eyebrow">Sambutan Kepala Sekolah</span>
                <h2 class="section-title">{{ setting('school_tagline', 'Bersama Mewujudkan Pendidikan Berkualitas') }}</h2>
                <div class="mt-6 border-l-4 border-primary-200 pl-5">
                    <p class="text-lg leading-relaxed text-slate-600">
                        {{ $greeting !== '' ? str($greeting)->squish()->limit(420) : setting('about_short', 'Selamat datang di situs resmi '.$schoolName.'.') }}
                    </p>
                </div>
                @if (setting('vision'))
                    <div class="mt-8 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-primary-600 p-6 text-white shadow-lg shadow-primary-600/25">
                            <x-heroicon-o-eye class="size-7 text-primary-200" />
                            <h3 class="mt-3 font-bold text-white">Visi</h3>
                            <p class="mt-1 text-sm leading-relaxed text-primary-50">{{ setting('vision') }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-6 ring-1 ring-slate-200">
                            <x-heroicon-o-rocket-launch class="size-7 text-primary-600" />
                            <h3 class="mt-3 font-bold">Misi</h3>
                            <ul class="mt-1 space-y-1 text-sm text-slate-600">
                                @foreach ($missions->take(3) as $m)
                                    <li class="flex gap-2"><x-heroicon-m-check class="mt-0.5 size-4 shrink-0 text-primary-600" /> {{ $m }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
                <a href="{{ route('greeting') }}" class="btn-primary mt-8">Baca Selengkapnya <x-heroicon-m-arrow-right class="size-4" /></a>
            </div>
        </div>
    </section>

    {{-- ================= BERITA ================= --}}
    <section class="bg-slate-50 py-20 sm:py-28">
        <div class="container-page">
            <x-section-heading eyebrow="Kabar Sekolah" title="Berita Terbaru" description="Ikuti kegiatan, capaian, dan cerita terbaru dari lingkungan sekolah." :link="route('posts.index')" linkLabel="Semua berita" />
            @if ($posts->isEmpty())
                <x-empty-state class="mt-10" title="Belum ada berita" icon="heroicon-o-newspaper" />
            @else
                @php($lead = $posts->first())
                <div class="mt-12 grid gap-6 lg:grid-cols-2">
                    <article class="group relative isolate flex min-h-[420px] flex-col justify-end overflow-hidden rounded-3xl bg-slate-900 shadow-xl">
                        <x-media :src="$lead->image" :alt="$lead->title" icon="heroicon-o-newspaper" class="absolute inset-0 -z-10 size-full transition duration-700 group-hover:scale-105" />
                        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-slate-950 via-slate-950/60 to-transparent"></div>
                        <div class="p-8">
                            @if ($lead->category)
                                <span class="rounded-full bg-primary-600 px-3 py-1 text-xs font-bold text-white">{{ $lead->category->name }}</span>
                            @endif
                            <h3 class="mt-4 text-2xl leading-tight font-extrabold text-white sm:text-3xl">
                                <a href="{{ route('posts.show', $lead) }}" class="after:absolute after:inset-0">{{ $lead->title }}</a>
                            </h3>
                            <p class="mt-3 line-clamp-2 text-slate-300">{{ $lead->summary }}</p>
                            <p class="mt-4 text-sm text-slate-400">{{ $lead->published_at?->translatedFormat('l, d F Y') }}</p>
                        </div>
                    </article>
                    <div class="grid gap-4">
                        @foreach ($posts->skip(1) as $post)
                            <article class="group relative flex gap-5 rounded-3xl bg-white p-4 ring-1 ring-slate-200/80 transition hover:shadow-lg">
                                <div class="aspect-square w-28 shrink-0 overflow-hidden rounded-2xl sm:w-36">
                                    <x-media :src="$post->image" :alt="$post->title" icon="heroicon-o-newspaper" class="size-full transition duration-500 group-hover:scale-105" />
                                </div>
                                <div class="flex min-w-0 flex-col justify-center">
                                    <p class="text-xs font-semibold text-primary-700">{{ $post->category?->name ?? 'Berita' }} · <span class="font-medium text-slate-500">{{ $post->published_at?->translatedFormat('d M Y') }}</span></p>
                                    <h3 class="mt-1.5 line-clamp-2 font-bold leading-snug text-slate-900 group-hover:text-primary-700">
                                        <a href="{{ route('posts.show', $post) }}" class="after:absolute after:inset-0">{{ $post->title }}</a>
                                    </h3>
                                    <p class="mt-1.5 line-clamp-2 hidden text-sm text-slate-500 sm:block">{{ $post->summary }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- ================= PENGUMUMAN & AGENDA ================= --}}
    <section class="py-20 sm:py-28">
        <div class="container-page grid gap-8 lg:grid-cols-2">
            <div class="rounded-3xl bg-white p-6 ring-1 ring-slate-200 sm:p-8">
                <div class="flex items-center justify-between">
                    <h2 class="flex items-center gap-3 text-xl font-extrabold"><span class="flex size-10 items-center justify-center rounded-xl bg-amber-100 text-amber-600"><x-heroicon-s-megaphone class="size-5" /></span> Pengumuman</h2>
                    <a href="{{ route('announcements.index') }}" class="text-sm font-bold text-primary-700 hover:underline">Semua</a>
                </div>
                <div class="mt-6 divide-y divide-slate-100">
                    @forelse ($announcements as $a)
                        <a href="{{ route('announcements.show', $a) }}" class="group flex items-start gap-4 py-4 first:pt-0 last:pb-0">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 text-xs text-slate-500">
                                    @if ($a->is_pinned)<span class="rounded bg-red-50 px-1.5 py-0.5 font-bold text-red-600">Penting</span>@endif
                                    {{ $a->published_at?->translatedFormat('d F Y') }}
                                </div>
                                <h3 class="mt-1 font-bold leading-snug text-slate-900 group-hover:text-primary-700">{{ $a->title }}</h3>
                            </div>
                            <x-heroicon-m-chevron-right class="mt-5 size-5 shrink-0 text-slate-300 transition group-hover:translate-x-1 group-hover:text-primary-600" />
                        </a>
                    @empty
                        <p class="py-8 text-center text-sm text-slate-500">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </div>
            <div class="rounded-3xl bg-white p-6 ring-1 ring-slate-200 sm:p-8">
                <div class="flex items-center justify-between">
                    <h2 class="flex items-center gap-3 text-xl font-extrabold"><span class="flex size-10 items-center justify-center rounded-xl bg-primary-100 text-primary-600"><x-heroicon-s-calendar-days class="size-5" /></span> Agenda Mendatang</h2>
                    <a href="{{ route('events.index') }}" class="text-sm font-bold text-primary-700 hover:underline">Kalender</a>
                </div>
                <div class="-mx-3 mt-5 space-y-1">
                    @forelse ($events as $event)
                        <x-event-item :event="$event" />
                    @empty
                        <p class="py-8 text-center text-sm text-slate-500">Belum ada agenda terjadwal.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- ================= EKSTRAKURIKULER ================= --}}
    @if ($extracurriculars->isNotEmpty())
        <section class="relative isolate overflow-hidden bg-slate-950 py-20 sm:py-28">
            <div class="bg-grid absolute inset-0 -z-10 [mask-image:radial-gradient(ellipse_at_top,black,transparent_70%)]"></div>
            <div class="absolute -top-40 right-0 -z-10 size-[30rem] rounded-full bg-primary-600/30 blur-3xl"></div>
            <div class="container-page">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-2xl">
                        <span class="eyebrow text-primary-300">Kesiswaan</span>
                        <h2 class="section-title text-white">Kembangkan Bakat & Minat</h2>
                        <p class="mt-3 text-slate-400">Beragam kegiatan ekstrakurikuler untuk membentuk karakter, kepemimpinan, dan kreativitas siswa.</p>
                    </div>
                    <a href="{{ route('extracurriculars.index') }}" class="btn-ghost shrink-0">Semua ekstrakurikuler <x-heroicon-m-arrow-right class="size-4" /></a>
                </div>
                <div class="mt-12 grid grid-cols-2 gap-4 lg:grid-cols-4">
                    @foreach ($extracurriculars as $ex)
                        <a href="{{ route('extracurriculars.show', $ex) }}" class="group relative isolate flex aspect-[4/5] flex-col justify-end overflow-hidden rounded-3xl bg-slate-800 p-5 ring-1 ring-white/10">
                            <x-media :src="$ex->image" :alt="$ex->name" icon="heroicon-o-sparkles" class="absolute inset-0 -z-10 size-full opacity-90 transition duration-500 group-hover:scale-110" />
                            <div class="absolute inset-0 -z-10 bg-gradient-to-t from-slate-950/95 via-slate-950/30 to-transparent"></div>
                            <h3 class="text-lg font-bold text-white">{{ $ex->name }}</h3>
                            @if ($ex->schedule)
                                <p class="mt-1 flex items-center gap-1 text-xs text-slate-300"><x-heroicon-o-clock class="size-3.5" /> {{ $ex->schedule }}</p>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= PRESTASI ================= --}}
    @if ($achievements->isNotEmpty())
        <section class="py-20 sm:py-28">
            <div class="container-page">
                <x-section-heading eyebrow="Kebanggaan Kami" title="Prestasi Terbaru" description="Capaian siswa dan guru di berbagai ajang akademik maupun non-akademik." :link="route('achievements.index')" />
                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($achievements as $ach)
                        <article class="card-hover group">
                            <div class="relative aspect-[4/3] overflow-hidden">
                                <x-media :src="$ach->image" :alt="$ach->title" icon="heroicon-o-trophy" class="size-full transition duration-500 group-hover:scale-105" />
                                <span class="absolute top-3 left-3 rounded-full bg-amber-400 px-3 py-1 text-xs font-extrabold text-amber-950 shadow">{{ $ach->rank ?: 'Prestasi' }}</span>
                            </div>
                            <div class="p-5">
                                <p class="text-xs font-bold tracking-wide text-primary-700 uppercase">Tingkat {{ $ach->level->getLabel() }}</p>
                                <h3 class="mt-1.5 line-clamp-2 font-bold leading-snug text-slate-900">{{ $ach->title }}</h3>
                                @if ($ach->participant)
                                    <p class="mt-2 flex items-center gap-1.5 text-sm text-slate-500"><x-heroicon-o-user class="size-4" /> {{ $ach->participant }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= GALERI ================= --}}
    @if ($albums->isNotEmpty())
        <section class="bg-slate-50 py-20 sm:py-28">
            <div class="container-page">
                <x-section-heading eyebrow="Galeri" title="Momen di Sekolah" :link="route('albums.index')" linkLabel="Buka galeri" />
                <div class="mt-12 grid auto-rows-[180px] grid-cols-2 gap-4 md:grid-cols-4 md:auto-rows-[220px]">
                    @foreach ($albums as $i => $album)
                        <a href="{{ route('albums.show', $album) }}"
                           class="group relative isolate overflow-hidden rounded-3xl bg-slate-200 {{ $i === 0 ? 'col-span-2 row-span-2' : '' }}">
                            <x-media :src="$album->cover_image" :alt="$album->title" class="absolute inset-0 -z-10 size-full transition duration-700 group-hover:scale-110" />
                            <div class="absolute inset-0 -z-10 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-80 transition group-hover:opacity-100"></div>
                            <div class="absolute inset-x-0 bottom-0 p-5">
                                <h3 class="font-bold text-white {{ $i === 0 ? 'text-xl' : 'text-sm' }}">{{ $album->title }}</h3>
                                <p class="mt-0.5 text-xs text-white/75">{{ $album->photo_count }} foto</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= TESTIMONI ================= --}}
    @if ($testimonials->isNotEmpty())
        <section class="py-20 sm:py-28">
            <div class="container-page">
                <x-section-heading eyebrow="Testimoni" title="Kata Mereka Tentang Kami" center />
                <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($testimonials as $t)
                        <figure class="flex flex-col rounded-3xl bg-white p-7 ring-1 ring-slate-200">
                            <div class="flex gap-0.5 text-amber-400">
                                @for ($s = 0; $s < 5; $s++)<x-heroicon-s-star class="size-5" />@endfor
                            </div>
                            <blockquote class="mt-4 flex-1 leading-relaxed text-slate-700">“{{ $t->quote }}”</blockquote>
                            <figcaption class="mt-6 flex items-center gap-3 border-t border-slate-100 pt-5">
                                <img src="{{ media_url($t->photo) ?? avatar_placeholder($t->name) }}" alt="" class="size-11 rounded-full object-cover" loading="lazy">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $t->name }}</p>
                                    <p class="text-sm text-slate-500">{{ $t->role }}</p>
                                </div>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= CTA ================= --}}
    <section class="pb-20 sm:pb-28">
        <div class="container-page">
            <div class="relative isolate overflow-hidden rounded-[2rem] bg-gradient-to-br from-primary-600 to-primary-800 px-6 py-14 text-center shadow-2xl shadow-primary-600/30 sm:px-16 sm:py-20">
                <div class="bg-grid absolute inset-0 -z-10 [mask-image:radial-gradient(ellipse_at_center,black,transparent_70%)]"></div>
                <div class="absolute -top-24 -left-24 -z-10 size-72 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute -right-24 -bottom-24 -z-10 size-72 rounded-full bg-sky-300/20 blur-2xl"></div>
                @if (setting('spmb_active'))
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-1.5 text-sm font-semibold text-white ring-1 ring-white/25">
                        <x-heroicon-s-sparkles class="size-4 text-amber-300" /> {{ setting('spmb_title', 'Penerimaan Murid Baru') }} {{ setting('spmb_year') }}
                    </span>
                    <h2 class="mx-auto mt-6 max-w-3xl text-3xl font-extrabold text-white sm:text-5xl">Bergabunglah Bersama Kami</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-lg text-primary-100">{{ setting('spmb_description', 'Pendaftaran peserta didik baru telah dibuka. Segera daftarkan putra-putri Anda.') }}</p>
                    @if (setting('spmb_deadline'))
                        <p class="mt-3 text-sm font-semibold text-amber-200">Batas pendaftaran: {{ \Illuminate\Support\Carbon::parse(setting('spmb_deadline'))->translatedFormat('d F Y') }}</p>
                    @endif
                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        <a href="{{ safe_url(setting('spmb_url'), route('contact')) }}" class="btn bg-white px-7 py-3.5 text-base text-primary-800 hover:bg-primary-50">Daftar Sekarang <x-heroicon-m-arrow-right class="size-5" /></a>
                        <a href="{{ route('contact') }}" class="btn-ghost px-7 py-3.5 text-base">Tanya Informasi</a>
                    </div>
                @else
                    <h2 class="mx-auto max-w-3xl text-3xl font-extrabold text-white sm:text-5xl">Punya Pertanyaan Seputar Sekolah?</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-lg text-primary-100">Tim kami siap membantu memberikan informasi mengenai program, kegiatan, dan layanan sekolah.</p>
                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('contact') }}" class="btn bg-white px-7 py-3.5 text-base text-primary-800 hover:bg-primary-50">Hubungi Kami <x-heroicon-m-arrow-right class="size-5" /></a>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
