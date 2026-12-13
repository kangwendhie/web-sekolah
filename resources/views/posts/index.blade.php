<x-layouts.app :title="$category ? 'Berita: '.$category->name : 'Berita'" :description="$category?->description">
    <x-page-header :title="$category ? $category->name : 'Berita Sekolah'"
                   :subtitle="$category?->description ?: 'Kabar terbaru seputar kegiatan, prestasi, dan informasi sekolah.'"
                   :breadcrumbs="$category ? ['Berita' => route('posts.index'), $category->name] : ['Berita']" />

    <section class="container-page py-14 sm:py-20">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 lg:mx-0 lg:flex-wrap lg:px-0">
                <a href="{{ route('posts.index') }}" class="shrink-0 rounded-full px-4 py-2 text-sm font-semibold {{ ! $category ? 'bg-primary-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">Semua</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('posts.category', $cat) }}" class="shrink-0 rounded-full px-4 py-2 text-sm font-semibold {{ $category?->is($cat) ? 'bg-primary-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        {{ $cat->name }} <span class="opacity-60">{{ $cat->posts_count }}</span>
                    </a>
                @endforeach
            </div>
            <form method="get" class="relative w-full lg:w-80">
                <x-heroicon-o-magnifying-glass class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-slate-400" />
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari berita…" class="form-input rounded-full pl-11">
            </form>
        </div>

        @if ($search !== '')
            <p class="mt-6 text-sm text-slate-600">Menampilkan {{ $posts->total() }} hasil untuk “<strong>{{ $search }}</strong>”. <a href="{{ url()->current() }}" class="font-semibold text-primary-700">Reset</a></p>
        @endif

        @if ($posts->isEmpty())
            <x-empty-state class="mt-10" title="Berita tidak ditemukan" description="Coba kata kunci atau kategori lain." icon="heroicon-o-newspaper" />
        @else
            <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
            {{ $posts->links() }}
        @endif
    </section>
</x-layouts.app>
