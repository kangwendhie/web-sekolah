<x-layouts.app title="Halaman tidak ditemukan">
    <section class="container-page flex flex-col items-center py-24 text-center sm:py-32">
        <p class="bg-gradient-to-br from-primary-500 to-primary-800 bg-clip-text text-8xl font-extrabold text-transparent sm:text-9xl">404</p>
        <h1 class="mt-6 text-3xl font-extrabold sm:text-4xl">Halaman tidak ditemukan</h1>
        <p class="mt-3 max-w-md text-slate-600">Maaf, halaman yang Anda cari mungkin telah dipindahkan, dihapus, atau alamatnya salah ketik.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="btn-primary"><x-heroicon-m-home class="size-4" /> Ke Beranda</a>
            <a href="{{ route('search') }}" class="btn-light"><x-heroicon-m-magnifying-glass class="size-4" /> Cari Konten</a>
        </div>
    </section>
</x-layouts.app>
