@php
    $schoolName = $siteSetting?->school_name ?? config('school.name');
    $pageTitle = $activeCategory !== ''
        ? "Program {$activeCategory} — {$schoolName}"
        : "Program Akademik — {$schoolName}";
    $pageDescription = "Peminatan, kurikulum, dan program unggulan di {$schoolName} beserta pendampingan belajar siswa.";
    $breadcrumb = $activeCategory !== ''
        ? [['label' => 'Akademik', 'href' => route('academic')], ['label' => $activeCategory]]
        : [['label' => 'Akademik']];
@endphp

<x-layouts.public :title="$pageTitle" :description="$pageDescription">
    <x-layout.page-header
        eyebrow="Akademik"
        title="Program Belajar yang Relevan dan Menantang"
        :description="$pageDescription"
        :breadcrumb="$breadcrumb"
    />

    <section aria-labelledby="peminatan-title" class="container-page py-14 md:py-20">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h2 id="peminatan-title" class="text-3xl md:text-4xl">
                    {{ $activeCategory !== '' ? $activeCategory : 'Program & Peminatan' }}
                </h2>
                @if ($search !== '')
                    <p class="mt-2 text-sm text-muted-foreground">
                        Menampilkan hasil pencarian untuk "<span class="font-semibold text-brand-dark">{{ $search }}</span>"
                    </p>
                @endif
            </div>

            <form method="GET" action="{{ route('academic') }}" class="flex w-full gap-2 sm:max-w-sm">
                @if ($activeCategory !== '')
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                <label for="academic-search" class="sr-only">Cari program akademik</label>
                <input
                    id="academic-search"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari program atau peminatan..."
                    class="form-input"
                >
                <button type="submit" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-gradient-brand px-5 py-2.5 text-sm font-bold text-white shadow-brand transition-all hover:-translate-y-0.5 hover:shadow-lift">
                    Cari
                </button>
            </form>
        </div>

        @if ($categories->isNotEmpty())
            <nav aria-label="Filter kategori akademik" class="mt-6 flex flex-wrap gap-2">
                <a
                    href="{{ route('academic') }}"
                    class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ $activeCategory === '' ? 'bg-primary text-white shadow-soft' : 'border border-border bg-card text-foreground hover:bg-brand-soft hover:text-brand-dark' }}"
                >
                    Semua
                </a>
                @foreach ($categories as $cat)
                    <a
                        href="{{ route('academic', ['kategori' => $cat->category]) }}"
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

        @if ($programs->isNotEmpty())
            <ul class="mt-8 grid gap-6 sm:grid-cols-2">
                @foreach ($programs as $index => $program)
                    <li>
                        <div data-reveal style="--reveal-delay:{{ ($index % 2) * 90 }}ms" class="h-full">
                            <article class="flex h-full flex-col rounded-2xl border border-border bg-card p-6 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:shadow-lift">
                                <div class="flex items-start justify-between gap-4">
                                    <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-brand-soft text-primary">
                                        <x-ui.icon name="{{ $program->icon ?: 'book' }}" size="size-6" />
                                    </span>
                                    @if ($program->category)
                                        <span class="rounded-full bg-brand-soft px-3 py-1 text-xs font-bold text-brand-dark">
                                            {{ $program->category }}
                                        </span>
                                    @endif
                                </div>
                                <h3 class="mt-4 text-lg">
                                    <a href="{{ route('academic.show', $program->slug) }}" class="transition-colors hover:text-primary">
                                        {{ $program->name }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-sm text-muted-foreground md:text-base">{{ $program->description }}</p>
                                <a href="{{ route('academic.show', $program->slug) }}" class="mt-auto inline-flex items-center gap-1.5 self-start pt-4 text-sm font-semibold text-primary hover:text-brand-dark">
                                    Selengkapnya <x-ui.icon name="arrow-right" size="size-4" />
                                </a>
                            </article>
                        </div>
                    </li>
                @endforeach
            </ul>

            @if ($programs->hasPages())
                <div class="mt-10">
                    {{ $programs->links() }}
                </div>
            @endif
        @else
            <div class="mt-10 rounded-2xl border border-border bg-card p-10 text-center shadow-soft">
                <p class="text-base font-semibold text-brand-dark">Belum ada program akademik yang ditemukan.</p>
                <p class="mt-2 text-sm text-muted-foreground">Coba pilih kategori lain atau reset kata kunci pencarian.</p>
                @if ($activeCategory !== '' || $search !== '')
                    <x-ui.button href="{{ route('academic') }}" variant="brandOutline" size="lg" class="mt-6">
                        Lihat Semua Program
                    </x-ui.button>
                @endif
            </div>
        @endif
    </section>

    <x-home.cta-section />
</x-layouts.public>
