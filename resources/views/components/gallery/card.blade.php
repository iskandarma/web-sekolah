@props(['item', 'class' => ''])

@php
    $imageUrl = $item->image_url;
    $imageAlt = $item->image_alt ?: $item->title;
    $category = $item->category ?: 'Kegiatan';
    $date = $item->taken_at ?? $item->created_at;
    $formattedDate = $date ? $date->translatedFormat('d F Y') : '';
@endphp

<figure class="group relative overflow-hidden rounded-2xl bg-navy/10 shadow-soft {{ $class }}">
    @if ($imageUrl)
        <img src="{{ $imageUrl }}" alt="{{ $imageAlt }}" loading="lazy" width="1024" height="768" class="size-full object-cover transition-transform duration-700 group-hover:scale-110">
    @endif
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-navy/85 via-navy/25 to-transparent opacity-70 transition-opacity duration-300 group-hover:opacity-95"></div>
    <figcaption class="absolute inset-x-0 bottom-0 p-4 text-left md:p-5">
        <span class="inline-flex rounded-full bg-white/20 px-2.5 py-1 text-[0.7rem] font-bold tracking-wide text-white backdrop-blur-sm">{{ $category }}</span>
        <h3 class="mt-2 line-clamp-2 text-sm font-bold text-white md:text-base">{{ $item->title }}</h3>
        @if ($date)
            <time datetime="{{ $date->toDateString() }}" class="text-xs text-white/75">{{ $formattedDate }}</time>
        @endif
    </figcaption>
    <button
        type="button"
        data-gallery-open
        data-image="{{ $imageUrl ?? '' }}"
        data-alt="{{ $imageAlt }}"
        data-title="{{ $item->title }}"
        data-category="{{ $category }}"
        data-date="{{ $formattedDate }}"
        data-description="{{ $item->description ?? '' }}"
        aria-label="Perbesar foto: {{ $item->title }}"
        class="absolute inset-0 flex cursor-pointer items-start justify-end p-4 focus-visible:outline-none"
    >
        <span class="flex size-10 items-center justify-center rounded-full bg-white/90 text-brand-dark opacity-0 transition-opacity duration-300 group-hover:opacity-100">
            <x-ui.icon name="expand" size="size-4" />
        </span>
    </button>
</figure>
