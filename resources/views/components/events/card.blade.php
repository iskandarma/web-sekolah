@props(['event'])

@php
    $date = $event->event_date;
    $summary = $event->description ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $event->content)), 140);
    $isUpcoming = $event->isUpcoming();
@endphp

<article class="group relative h-full rounded-2xl border border-border bg-card p-5 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-lift md:p-6">
    <div class="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-4 md:gap-6">
        <time datetime="{{ $date->toDateString() }}" class="flex size-16 shrink-0 flex-col items-center justify-center rounded-xl bg-gradient-brand text-white md:size-[4.5rem]">
            <span class="text-xl leading-none font-extrabold md:text-2xl">{{ $date->format('d') }}</span>
            <span class="text-[0.65rem] font-semibold tracking-widest uppercase">{{ $date->translatedFormat('M') }}</span>
        </time>
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full px-2.5 py-0.5 text-[0.7rem] font-bold {{ $isUpcoming ? 'bg-brand-soft text-brand-dark' : 'bg-slate-100 text-muted-foreground' }}">
                    {{ $isUpcoming ? 'Akan Datang' : 'Selesai' }}
                </span>
            </div>
            <h3 class="mt-2 text-base leading-snug md:text-lg">
                <a href="{{ route('events.show', $event->slug) }}" class="transition-colors hover:text-primary">{{ $event->title }}</a>
            </h3>
            @if ($summary !== '')
                <p class="mt-2 line-clamp-2 text-sm text-muted-foreground">{{ $summary }}</p>
            @endif
            <dl class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs font-medium text-brand-dark md:text-sm">
                @if ($event->time_range)
                    <div class="inline-flex items-center gap-1.5">
                        <x-ui.icon name="clock" size="size-4" class="text-primary" />
                        <dd>{{ $event->time_range }}</dd>
                    </div>
                @endif
                @if ($event->location)
                    <div class="inline-flex min-w-0 items-center gap-1.5">
                        <x-ui.icon name="map-pin" size="size-4" class="text-primary" />
                        <dd class="truncate">{{ $event->location }}</dd>
                    </div>
                @endif
                <dd class="text-muted-foreground">{{ $date->format('Y') }}</dd>
            </dl>
        </div>
    </div>
</article>
