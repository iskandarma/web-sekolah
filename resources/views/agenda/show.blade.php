@php
    $schoolName = $siteSetting?->school_name ?? config('school.name');
    $date = $event->event_date;
    $metaDescription = $event->description ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $event->content)), 160);
    $isPlainText = filled($event->content) && strip_tags((string) $event->content) === (string) $event->content;
@endphp

<x-layouts.public :title="$event->title . ' — Agenda ' . $schoolName" :description="$metaDescription">
    <x-layout.page-header
        eyebrow="Agenda"
        :title="$event->title"
        :breadcrumb="[['label' => 'Agenda', 'href' => route('events.index')], ['label' => $event->title]]"
    />

    <article class="container-page py-12 md:py-16">
        <dl class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-border bg-card p-5 shadow-soft">
                <dt class="text-xs font-bold tracking-widest text-muted-foreground uppercase">Tanggal</dt>
                <dd class="mt-2 font-semibold text-brand-dark">
                    <time datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat('d F Y') }}</time>
                </dd>
            </div>
            <div class="rounded-2xl border border-border bg-card p-5 shadow-soft">
                <dt class="text-xs font-bold tracking-widest text-muted-foreground uppercase">Waktu</dt>
                <dd class="mt-2 inline-flex items-center gap-2 font-semibold text-brand-dark">
                    <x-ui.icon name="clock" size="size-4" class="text-primary" />
                    {{ $event->time_range ?: 'Sesuai jadwal sekolah' }}
                </dd>
            </div>
            <div class="rounded-2xl border border-border bg-card p-5 shadow-soft">
                <dt class="text-xs font-bold tracking-widest text-muted-foreground uppercase">Lokasi</dt>
                <dd class="mt-2 inline-flex items-center gap-2 font-semibold text-brand-dark">
                    <x-ui.icon name="map-pin" size="size-4" class="text-primary" />
                    {{ $event->location ?: $schoolName }}
                </dd>
            </div>
        </dl>

        <div class="mx-auto mt-8 max-w-3xl space-y-5 text-base leading-relaxed md:text-lg">
            @if ($event->description)
                <p class="font-semibold text-brand-dark">{{ $event->description }}</p>
            @endif

            @if (filled($event->content))
                <div class="space-y-4 [&_a]:text-primary [&_a]:underline [&_blockquote]:border-l-4 [&_blockquote]:border-primary [&_blockquote]:pl-4 [&_blockquote]:italic [&_h2]:mt-6 [&_h2]:text-2xl [&_h3]:mt-5 [&_h3]:text-xl [&_ol]:my-4 [&_ol]:list-decimal [&_ol]:space-y-2 [&_ol]:pl-6 [&_p]:mb-4 [&_p:last-child]:mb-0 [&_ul]:my-4 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-6">
                    @if ($isPlainText)
                        {!! nl2br(e($event->content)) !!}
                    @else
                        {!! $event->content !!}
                    @endif
                </div>
            @endif

            <div class="border-t border-border pt-6">
                <x-ui.button href="{{ route('events.index') }}" variant="brandOutline" size="lg">
                    Kembali ke Semua Agenda
                </x-ui.button>
            </div>
        </div>
    </article>

    @if ($otherEvents->isNotEmpty())
        <section aria-labelledby="agenda-lainnya" class="border-t border-border bg-brand-soft/40 py-14 md:py-16">
            <div class="container-page">
                <h2 id="agenda-lainnya" class="text-2xl md:text-3xl">Agenda Lainnya</h2>
                <ol class="mt-8 grid gap-4 lg:grid-cols-2">
                    @foreach ($otherEvents as $item)
                        <li>
                            <x-events.card :event="$item" />
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif
</x-layouts.public>
