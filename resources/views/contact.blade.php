@php
    $map = setting('map_embed');
    $mapIsValid = $map && preg_match('~^https://(www\.)?google\.[a-z.]+/maps/embed\?~', $map);
@endphp
<x-layouts.app title="Kontak">
    <x-page-header title="Hubungi Kami" subtitle="Ada pertanyaan? Kirimkan pesan atau kunjungi langsung sekolah kami." :breadcrumbs="['Kontak']" />

    <section class="container-page grid gap-10 py-14 sm:py-20 lg:grid-cols-12">
        <div class="space-y-4 lg:col-span-5">
            @foreach ([
                ['icon' => 'heroicon-o-map-pin', 'label' => 'Alamat', 'value' => setting('address'), 'href' => null],
                ['icon' => 'heroicon-o-phone', 'label' => 'Telepon', 'value' => setting('phone'), 'href' => setting('phone') ? 'tel:'.preg_replace('/[^\d+]/', '', setting('phone')) : null],
                ['icon' => 'heroicon-o-chat-bubble-left-right', 'label' => 'WhatsApp', 'value' => setting('whatsapp'), 'href' => whatsapp_url(setting('whatsapp'))],
                ['icon' => 'heroicon-o-envelope', 'label' => 'Email', 'value' => setting('email'), 'href' => setting('email') ? 'mailto:'.setting('email') : null],
                ['icon' => 'heroicon-o-clock', 'label' => 'Jam Layanan', 'value' => setting('office_hours'), 'href' => null],
            ] as $c)
                @continue(blank($c['value']))
                <div class="flex gap-4 rounded-2xl bg-white p-5 ring-1 ring-slate-200">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-600">@svg($c['icon'], 'size-6')</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-500">{{ $c['label'] }}</p>
                        @if ($c['href'])
                            <a href="{{ $c['href'] }}" class="font-bold text-slate-900 hover:text-primary-700" @if (str_starts_with($c['href'], 'https')) target="_blank" rel="noopener" @endif>{{ $c['value'] }}</a>
                        @else
                            <p class="font-bold text-slate-900">{{ $c['value'] }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="lg:col-span-7">
            <div class="rounded-3xl bg-white p-6 shadow-xl shadow-slate-200/60 ring-1 ring-slate-200 sm:p-10">
                <h2 class="text-2xl font-extrabold">Kirim Pesan</h2>
                <p class="mt-1 text-slate-600">Kami akan membalas pesan Anda secepatnya pada jam kerja.</p>

                @if (session('status'))
                    <div class="mt-6 flex items-start gap-3 rounded-2xl bg-green-50 p-4 text-sm text-green-800 ring-1 ring-green-200" role="status">
                        <x-heroicon-s-check-circle class="size-5 shrink-0 text-green-600" /> {{ session('status') }}
                    </div>
                @endif

                <form method="post" action="{{ route('contact.store') }}" class="mt-8 grid gap-5 sm:grid-cols-2" x-data="{ sending: false }" @submit="sending = true">
                    @csrf
                    <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                    <div>
                        <label for="name" class="form-label">Nama lengkap <span class="text-red-500">*</span></label>
                        <input id="name" name="name" value="{{ old('name') }}" required maxlength="100" class="form-input" autocomplete="name">
                        @error('name')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="form-label">Email <span class="text-red-500">*</span></label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="150" class="form-input" autocomplete="email">
                        @error('email')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="form-label">No. telepon / WA</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="30" class="form-input" autocomplete="tel">
                        @error('phone')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="subject" class="form-label">Subjek <span class="text-red-500">*</span></label>
                        <input id="subject" name="subject" value="{{ old('subject') }}" required maxlength="150" class="form-input">
                        @error('subject')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="form-label">Pesan <span class="text-red-500">*</span></label>
                        <textarea id="message" name="message" rows="5" required minlength="10" maxlength="3000" class="form-input">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <button class="btn-primary w-full py-3.5 text-base sm:w-auto sm:px-8" :disabled="sending">
                            <x-heroicon-m-paper-airplane class="size-5" /> <span x-text="sending ? 'Mengirim…' : 'Kirim Pesan'">Kirim Pesan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    @if ($mapIsValid)
        <section class="container-page pb-20">
            <div class="aspect-[16/7] overflow-hidden rounded-3xl bg-slate-100 ring-1 ring-slate-200">
                <iframe src="{{ $map }}" class="size-full" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Peta lokasi sekolah"></iframe>
            </div>
        </section>
    @endif
</x-layouts.app>
