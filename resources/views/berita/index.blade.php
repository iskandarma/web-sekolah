@php
    $schoolName = $siteSetting?->school_name ?? config('school.name');
    $pageTitle = $activeCategory
        ? "Berita {$activeCategory->name} — {$schoolName}"
        : "Berita Sekolah — {$schoolName}";
    $pageDescription = $activeCategory?->description
        ?: "Kumpulan berita kegiatan, prestasi, dan pengumuman resmi dari {$schoolName}.";
    $breadcrumb = $activeCategory
        ? [['label' => 'Berita', 'href' => route('news.index')], ['label' => $activeCategory->name]]
        : [['label' => 'Berita']];
@endphp

<x-layouts.public :title="$pageTitle" :description="$pageDescription">
    <x-layout.page-header
        eyebrow="{{ $activeCategory ? $activeCategory->name : 'Berita' }}"
        title="{{ $activeCategory ? 'Berita ' . $activeCategory->name : 'Kabar dan Pengumuman Sekolah' }}"
        :description="$pageDescription"
        :breadcrumb="$breadcrumb"
    />

    <section aria-labelledby="semua-berita" class="container-page py-14 md:py-20">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h2 id="semua-berita" class="text-3xl md:text-4xl">
                    {{ $activeCategory ? 'Kategori: ' . $activeCategory->name : 'Semua Berita' }}
                </h2>
                @if ($search !== '')
                    <p class="mt-2 text-sm text-muted-foreground">
                        Menampilkan hasil pencarian untuk "<span class="font-semibold text-brand-dark">{{ $search }}</span>"
                    </p>
                @endif
            </div>

            <form method="GET" action="{{ $activeCategory ? route('news.category', $activeCategory->slug) : route('news.index') }}" class="flex w-full gap-2 sm:max-w-sm">
                <label for="news-search" class="sr-only">Cari berita</label>
                <input
                    id="news-search"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari berita..."
                    class="form-input"
                >
                <button type="submit" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-gradient-brand px-5 py-2.5 text-sm font-bold text-white shadow-brand transition-all hover:-translate-y-0.5 hover:shadow-lift">
                    Cari
                </button>
            </form>
        </div>

        @if ($categories->isNotEmpty())
            <nav aria-label="Filter kategori berita" class="mt-6 flex flex-wrap gap-2">
                <a
                    href="{{ route('news.index') }}"
                    class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ empty($categorySlug) ? 'bg-primary text-white shadow-soft' : 'border border-border bg-card text-foreground hover:bg-brand-soft hover:text-brand-dark' }}"
                >
                    Semua
                </a>
                @foreach ($categories as $category)
                    <a
                        href="{{ route('news.category', $category->slug) }}"
                        class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ $categorySlug === $category->slug ? 'bg-primary text-white shadow-soft' : 'border border-border bg-card text-foreground hover:bg-brand-soft hover:text-brand-dark' }}"
                    >
                        <span>{{ $category->name }}</span>
                        <span class="rounded-full px-2 py-0.5 text-xs {{ $categorySlug === $category->slug ? 'bg-white/20 text-white' : 'bg-brand-soft text-brand-dark' }}">
                            {{ $category->news_count }}
                        </span>
                    </a>
                @endforeach
            </nav>
        @endif

        @if ($newsList->isNotEmpty())
            <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($newsList as $index => $item)
                    <li class="h-full">
                        <div data-reveal style="--reveal-delay:{{ ($index % 3) * 90 }}ms" class="h-full">
                            <x-news.card :news="$item" />
                        </div>
                    </li>
                @endforeach
            </ul>

            @if ($newsList->hasPages())
                <div class="mt-10">
                    {{ $newsList->links() }}
                </div>
            @endif
        @else
            <div class="mt-10 rounded-2xl border border-border bg-card p-10 text-center shadow-soft">
                <p class="text-base font-semibold text-brand-dark">Belum ada berita yang ditemukan.</p>
                <p class="mt-2 text-sm text-muted-foreground">Coba pilih kategori lain atau reset kata kunci pencarian.</p>
                @if (! empty($categorySlug) || $search !== '')
                    <x-ui.button href="{{ route('news.index') }}" variant="brandOutline" size="lg" class="mt-6">
                        Lihat Semua Berita
                    </x-ui.button>
                @endif
            </div>
        @endif
    </section>

    <x-home.cta-section />
</x-layouts.public>
