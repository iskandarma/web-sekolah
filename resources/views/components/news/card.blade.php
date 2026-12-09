@props(['news'])

@php
    $publishedAt = $news->published_at ?? $news->created_at;
    $excerpt = $news->excerpt ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $news->content)), 140);
    $imageUrl = $news->image_url;
    $categoryName = $news->category?->name ?? 'Umum';
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-soft transition-all duration-300 hover:-translate-y-1 hover:shadow-lift">
    <a href="{{ route('news.show', $news->slug) }}" class="block overflow-hidden">
        @if ($imageUrl)
            <img src="{{ $imageUrl }}" alt="{{ $news->image_alt ?: $news->title }}" loading="lazy" width="1024" height="700" class="aspect-[16/10] w-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="grid aspect-[16/10] w-full place-items-center bg-brand-soft text-primary/40">
                <x-ui.icon name="book" size="size-10" />
            </div>
        @endif
    </a>
    <div class="flex min-w-0 flex-1 flex-col p-5 md:p-6">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
            @if ($news->category)
                <a href="{{ route('news.category', $news->category->slug) }}" class="rounded-full bg-brand-soft px-3 py-1 text-xs font-bold text-brand-dark transition-colors hover:bg-primary hover:text-white">{{ $categoryName }}</a>
            @else
                <span class="rounded-full bg-brand-soft px-3 py-1 text-xs font-bold text-brand-dark">{{ $categoryName }}</span>
            @endif
            @if ($publishedAt)
                <span class="inline-flex items-center gap-1.5 text-xs text-muted-foreground">
                    <x-ui.icon name="calendar" size="size-3.5" />
                    <time datetime="{{ $publishedAt->toDateString() }}">{{ $publishedAt->translatedFormat('d F Y') }}</time>
                </span>
            @endif
        </div>
        <h3 class="mt-3 text-lg leading-snug">
            <a href="{{ route('news.show', $news->slug) }}" class="transition-colors hover:text-primary">{{ $news->title }}</a>
        </h3>
        @if ($excerpt !== '')
            <p class="mt-2 line-clamp-3 text-sm text-muted-foreground md:text-base">{{ $excerpt }}</p>
        @endif
        <a href="{{ route('news.show', $news->slug) }}" class="mt-auto inline-flex items-center gap-1.5 self-start pt-4 text-sm font-semibold text-primary hover:text-brand-dark">
            Baca Selengkapnya <x-ui.icon name="arrow-right" size="size-4" />
        </a>
    </div>
</article>
