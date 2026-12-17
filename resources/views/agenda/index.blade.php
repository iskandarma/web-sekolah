@php
    $schoolName = $siteSetting?->school_name ?? config('school.name');
    $statusLabels = [
        '' => 'Semua Agenda',
        'upcoming' => 'Kegiatan Mendatang',
        'past' => 'Kegiatan Terlaksana',
    ];
    $headingTitle = $statusLabels[$filter] ?? 'Semua Agenda';
@endphp

<x-layouts.public
    title="Agenda Kegiatan — {{ $schoolName }}"
    description="Jadwal kegiatan sekolah {{ $schoolName }}: open house, pentas seni, workshop, dan agenda resmi lainnya."
>
    <x-layout.page-header
        eyebrow="Agenda"
        title="Jadwal Kegiatan Sekolah"
        description="Jadwal kegiatan sekolah {{ $schoolName }}: open house, pentas seni, workshop, dan agenda resmi lainnya."
        :breadcrumb="[['label' => 'Agenda']]"
    />

    <section aria-labelledby="semua-agenda" class="container-page py-14 md:py-20">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h2 id="semua-agenda" class="text-3xl md:text-4xl">{{ $headingTitle }}</h2>
                @if ($search !== '')
                    <p class="mt-2 text-sm text-muted-foreground">
                        Menampilkan hasil pencarian untuk "<span class="font-semibold text-brand-dark">{{ $search }}</span>"
                    </p>
                @endif
            </div>

            <form method="GET" action="{{ route('events.index') }}" class="flex w-full gap-2 sm:max-w-sm">
                @if ($filter !== '')
                    <input type="hidden" name="status" value="{{ $filter }}">
                @endif
                <label for="event-search" class="sr-only">Cari agenda kegiatan</label>
                <input
                    id="event-search"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari agenda atau lokasi..."
                    class="form-input"
                >
                <button type="submit" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-gradient-brand px-5 py-2.5 text-sm font-bold text-white shadow-brand transition-all hover:-translate-y-0.5 hover:shadow-lift">
                    Cari
                </button>
            </form>
        </div>

        <nav aria-label="Filter status agenda" class="mt-6 flex flex-wrap gap-2">
            <a
                href="{{ route('events.index') }}"
                class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ $filter === '' ? 'bg-primary text-white shadow-soft' : 'border border-border bg-card text-foreground hover:bg-brand-soft hover:text-brand-dark' }}"
            >
                <span>Semua</span>
                <span class="rounded-full px-2 py-0.5 text-xs {{ $filter === '' ? 'bg-white/20 text-white' : 'bg-brand-soft text-brand-dark' }}">{{ $totalCount }}</span>
            </a>
            <a
                href="{{ route('events.index', ['status' => 'upcoming']) }}"
                class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ $filter === 'upcoming' ? 'bg-primary text-white shadow-soft' : 'border border-border bg-card text-foreground hover:bg-brand-soft hover:text-brand-dark' }}"
            >
                <span>Akan Datang</span>
                <span class="rounded-full px-2 py-0.5 text-xs {{ $filter === 'upcoming' ? 'bg-white/20 text-white' : 'bg-brand-soft text-brand-dark' }}">{{ $upcomingCount }}</span>
            </a>
            <a
                href="{{ route('events.index', ['status' => 'past']) }}"
                class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ $filter === 'past' ? 'bg-primary text-white shadow-soft' : 'border border-border bg-card text-foreground hover:bg-brand-soft hover:text-brand-dark' }}"
            >
                <span>Sudah Berlalu</span>
                <span class="rounded-full px-2 py-0.5 text-xs {{ $filter === 'past' ? 'bg-white/20 text-white' : 'bg-brand-soft text-brand-dark' }}">{{ $pastCount }}</span>
            </a>
        </nav>

        @if ($events->isNotEmpty())
            <ol class="mt-8 grid gap-4 lg:grid-cols-2">
                @foreach ($events as $index => $event)
                    <li>
                        <div data-reveal style="--reveal-delay:{{ ($index % 2) * 80 }}ms" class="h-full">
                            <x-events.card :event="$event" />
                        </div>
                    </li>
                @endforeach
            </ol>

            @if ($events->hasPages())
                <div class="mt-10">
                    {{ $events->links() }}
                </div>
            @endif
        @else
            <div class="mt-10 rounded-2xl border border-border bg-card p-10 text-center shadow-soft">
                <p class="text-base font-semibold text-brand-dark">Belum ada agenda kegiatan yang ditemukan.</p>
                <p class="mt-2 text-sm text-muted-foreground">Coba pilih filter lain atau reset kata kunci pencarian.</p>
                @if ($filter !== '' || $search !== '')
                    <x-ui.button href="{{ route('events.index') }}" variant="brandOutline" size="lg" class="mt-6">
                        Lihat Semua Agenda
                    </x-ui.button>
                @endif
            </div>
        @endif
    </section>

    <x-home.cta-section />
</x-layouts.public>
