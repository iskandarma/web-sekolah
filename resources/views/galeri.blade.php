@php
    $schoolName = $siteSetting?->school_name ?? config('school.name');
    $pageTitle = $activeCategory !== ''
        ? "Galeri {$activeCategory} — {$schoolName}"
        : "Galeri Sekolah — {$schoolName}";
    $pageDescription = "Dokumentasi foto kegiatan akademik, seni, olahraga, dan fasilitas {$schoolName}.";
    $breadcrumb = $activeCategory !== ''
        ? [['label' => 'Galeri', 'href' => route('gallery.index')], ['label' => $activeCategory]]
        : [['label' => 'Galeri']];
@endphp

<x-layouts.public :title="$pageTitle" :description="$pageDescription">
    <x-layout.page-header
        eyebrow="Galeri"
        title="{{ $activeCategory !== '' ? 'Galeri ' . $activeCategory : 'Dokumentasi Kegiatan Sekolah' }}"
        :description="$pageDescription"
        :breadcrumb="$breadcrumb"
    />

    <section aria-labelledby="semua-galeri" class="container-page py-14 md:py-20">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h2 id="semua-galeri" class="text-3xl md:text-4xl">
                    {{ $activeCategory !== '' ? 'Kategori: ' . $activeCategory : 'Semua Dokumentasi' }}
                </h2>
                @if ($search !== '')
                    <p class="mt-2 text-sm text-muted-foreground">
                        Menampilkan hasil pencarian untuk "<span class="font-semibold text-brand-dark">{{ $search }}</span>"
                    </p>
                @endif
            </div>

            <form method="GET" action="{{ route('gallery.index') }}" class="flex w-full gap-2 sm:max-w-sm">
                @if ($activeCategory !== '')
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                <label for="gallery-search" class="sr-only">Cari foto galeri</label>
                <input
                    id="gallery-search"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari dokumentasi..."
                    class="form-input"
                >
                <button type="submit" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-gradient-brand px-5 py-2.5 text-sm font-bold text-white shadow-brand transition-all hover:-translate-y-0.5 hover:shadow-lift">
                    Cari
                </button>
            </form>
        </div>

        @if ($categories->isNotEmpty())
            <nav aria-label="Filter kategori galeri" class="mt-6 flex flex-wrap gap-2">
                <a
                    href="{{ route('gallery.index') }}"
                    class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ $activeCategory === '' ? 'bg-primary text-white shadow-soft' : 'border border-border bg-card text-foreground hover:bg-brand-soft hover:text-brand-dark' }}"
                >
                    Semua
                </a>
                @foreach ($categories as $cat)
                    <a
                        href="{{ route('gallery.index', ['kategori' => $cat->category]) }}"
                        class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ $activeCategory === $cat->category ? 'bg-primary text-white shadow-soft' : 'border border-border bg-card text-foreground hover:bg-brand-soft hover:text-brand-dark' }}"
                    >
                        <span>{{ $cat->category }}</span>
                        <span class="rounded-full px-2 py-0.5 text-xs {{ $activeCategory === $cat->category ? 'bg-white/20 text-white' : 'bg-brand-soft text-brand-dark' }}">
                            {{ $cat->total }}
                        </span>
                    </a>
                @endforeach
            </nav>
        @endif

        @if ($galleries->isNotEmpty())
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleries as $index => $item)
                    <div data-reveal style="--reveal-delay:{{ ($index % 3) * 80 }}ms" class="min-w-0">
                        <x-gallery.card :item="$item" class="aspect-[4/3] w-full" />
                    </div>
                @endforeach
            </div>

            @if ($galleries->hasPages())
                <div class="mt-10">
                    {{ $galleries->links() }}
                </div>
            @endif
        @else
            <div class="mt-10 rounded-2xl border border-border bg-card p-10 text-center shadow-soft">
                <p class="text-base font-semibold text-brand-dark">Belum ada foto galeri yang ditemukan.</p>
                <p class="mt-2 text-sm text-muted-foreground">Coba pilih kategori lain atau reset kata kunci pencarian.</p>
                @if ($activeCategory !== '' || $search !== '')
                    <x-ui.button href="{{ route('gallery.index') }}" variant="brandOutline" size="lg" class="mt-6">
                        Lihat Semua Galeri
                    </x-ui.button>
                @endif
            </div>
        @endif
    </section>

    <x-gallery.modal />
    <x-home.cta-section />
</x-layouts.public>
