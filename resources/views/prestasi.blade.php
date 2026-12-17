@php
    $schoolName = $siteSetting?->school_name ?? config('school.name');
    $pageTitle = $activeLevel !== ''
        ? "Prestasi Tingkat {$activeLevel} — {$schoolName}"
        : "Prestasi Siswa — {$schoolName}";
    $pageDescription = "Daftar prestasi akademik dan non-akademik siswa {$schoolName} di tingkat kota, provinsi, nasional, dan internasional.";
    $breadcrumb = $activeLevel !== ''
        ? [['label' => 'Prestasi', 'href' => route('achievements')], ['label' => $activeLevel]]
        : [['label' => 'Prestasi']];
@endphp

<x-layouts.public :title="$pageTitle" :description="$pageDescription">
    <x-layout.page-header
        eyebrow="Prestasi"
        title="Capaian yang Kami Rayakan Bersama"
        :description="$pageDescription"
        :breadcrumb="$breadcrumb"
    />

    <section aria-labelledby="daftar-prestasi" class="container-page py-14 md:py-20">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h2 id="daftar-prestasi" class="text-3xl md:text-4xl">
                    {{ $activeLevel !== '' ? 'Prestasi Tingkat ' . $activeLevel : 'Daftar Prestasi Terbaru' }}
                </h2>
                @if ($search !== '' || $activeYear !== null)
                    <p class="mt-2 text-sm text-muted-foreground">
                        @if ($activeYear !== null)
                            Tahun <span class="font-semibold text-brand-dark">{{ $activeYear }}</span>
                        @endif
                        @if ($search !== '')
                            {{ $activeYear !== null ? ' • ' : '' }}Pencarian "<span class="font-semibold text-brand-dark">{{ $search }}</span>"
                        @endif
                    </p>
                @endif
            </div>

            <form method="GET" action="{{ route('achievements') }}" class="flex w-full flex-wrap gap-2 sm:flex-nowrap lg:w-auto">
                @if ($activeLevel !== '')
                    <input type="hidden" name="tingkat" value="{{ $activeLevel }}">
                @endif
                @if ($years->isNotEmpty())
                    <label for="achievement-year" class="sr-only">Filter tahun</label>
                    <select id="achievement-year" name="tahun" class="form-input w-full sm:w-32">
                        <option value="">Semua Tahun</option>
                        @foreach ($years as $year)
                            <option value="{{ $year }}" @selected($activeYear === (int) $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                @endif
                <label for="achievement-search" class="sr-only">Cari prestasi</label>
                <input
                    id="achievement-search"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari prestasi atau siswa..."
                    class="form-input w-full sm:w-56"
                >
                <button type="submit" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-gradient-brand px-5 py-2.5 text-sm font-bold text-white shadow-brand transition-all hover:-translate-y-0.5 hover:shadow-lift">
                    Filter
                </button>
            </form>
        </div>

        @if ($levels->isNotEmpty())
            <nav aria-label="Filter tingkat prestasi" class="mt-6 flex flex-wrap gap-2">
                <a
                    href="{{ route('achievements', array_filter(['tahun' => $activeYear, 'q' => $search ?: null])) }}"
                    class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ $activeLevel === '' ? 'bg-primary text-white shadow-soft' : 'border border-border bg-card text-foreground hover:bg-brand-soft hover:text-brand-dark' }}"
                >
                    Semua
                </a>
                @foreach ($levels as $lvl)
                    <a
                        href="{{ route('achievements', array_filter(['tingkat' => $lvl->level, 'tahun' => $activeYear, 'q' => $search ?: null])) }}"
                        class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ $activeLevel === $lvl->level ? 'bg-primary text-white shadow-soft' : 'border border-border bg-card text-foreground hover:bg-brand-soft hover:text-brand-dark' }}"
                    >
                        <span>{{ $lvl->level }}</span>
                        <span class="rounded-full px-2 py-0.5 text-xs {{ $activeLevel === $lvl->level ? 'bg-white/20 text-white' : 'bg-brand-soft text-brand-dark' }}">
                            {{ $lvl->total }}
                        </span>
                    </a>
                @endforeach
            </nav>
        @endif

        @if ($achievements->isNotEmpty())
            <ul class="mt-8 grid gap-4 md:grid-cols-2">
                @foreach ($achievements as $index => $item)
                    <li>
                        <div data-reveal style="--reveal-delay:{{ ($index % 2) * 70 }}ms" class="h-full">
                            <article class="flex h-full gap-4 rounded-2xl border border-border bg-card p-5 shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lift">
                                @if ($item->image_url)
                                    <img
                                        src="{{ $item->image_url }}"
                                        alt="{{ $item->title }}"
                                        loading="lazy"
                                        class="size-16 shrink-0 rounded-xl object-cover"
                                    >
                                @else
                                    <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-gradient-brand text-white">
                                        <x-ui.icon name="trophy" size="size-6" />
                                    </span>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-full bg-brand-soft px-2.5 py-0.5 text-xs font-bold text-brand-dark">{{ $item->level }}</span>
                                        @if ($item->category)
                                            <span class="text-xs font-semibold text-muted-foreground">{{ $item->category }}</span>
                                        @endif
                                    </div>
                                    <h3 class="mt-2 text-base leading-snug md:text-lg">{{ $item->title }}</h3>
                                    <p class="mt-1 text-sm font-medium text-brand-dark">
                                        {{ $item->student_name }} • {{ $item->year }}
                                    </p>
                                    @if ($item->organizer)
                                        <p class="mt-1 text-xs text-muted-foreground">Penyelenggara: {{ $item->organizer }}</p>
                                    @endif
                                    @if ($item->description)
                                        <p class="mt-2 text-sm text-muted-foreground">{{ $item->description }}</p>
                                    @endif
                                </div>
                            </article>
                        </div>
                    </li>
                @endforeach
            </ul>

            @if ($achievements->hasPages())
                <div class="mt-10">
                    {{ $achievements->links() }}
                </div>
            @endif
        @else
            <div class="mt-10 rounded-2xl border border-border bg-card p-10 text-center shadow-soft">
                <p class="text-base font-semibold text-brand-dark">Belum ada data prestasi yang ditemukan.</p>
                <p class="mt-2 text-sm text-muted-foreground">Coba ubah filter tingkat, tahun, atau kata kunci pencarian.</p>
                @if ($activeLevel !== '' || $activeYear !== null || $search !== '')
                    <x-ui.button href="{{ route('achievements') }}" variant="brandOutline" size="lg" class="mt-6">
                        Lihat Semua Prestasi
                    </x-ui.button>
                @endif
            </div>
        @endif
    </section>

    <x-home.cta-section />
</x-layouts.public>
