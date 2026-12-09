@php
    $schoolName = $siteSetting?->school_name ?? config('school.name');
    $publishedAt = $news->published_at ?? $news->created_at;
    $categoryName = $news->category?->name ?? 'Berita';
    $metaDescription = $news->excerpt ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $news->content)), 160);
    $breadcrumb = [['label' => 'Berita', 'href' => route('news.index')]];
    if ($news->category) {
        $breadcrumb[] = ['label' => $news->category->name, 'href' => route('news.category', $news->category->slug)];
    }
    $breadcrumb[] = ['label' => $news->title];
    $isPlainText = strip_tags((string) $news->content) === (string) $news->content;
@endphp

<x-layouts.public :title="$news->title . ' — ' . $schoolName" :description="$metaDescription">
    <x-layout.page-header :eyebrow="$categoryName" :title="$news->title" :breadcrumb="$breadcrumb" />

    <article class="container-page py-12 md:py-16">
        <div class="flex flex-wrap items-center gap-4 text-sm text-muted-foreground">
            @if ($news->category)
                <a href="{{ route('news.category', $news->category->slug) }}" class="rounded-full bg-brand-soft px-3 py-1 text-xs font-bold text-brand-dark transition-colors hover:bg-primary hover:text-white">
                    {{ $news->category->name }}
                </a>
            @endif
            @if ($publishedAt)
                <p class="inline-flex items-center gap-2">
                    <x-ui.icon name="calendar" size="size-4" />
                    <time datetime="{{ $publishedAt->toDateString() }}">{{ $publishedAt->translatedFormat('d F Y') }}</time>
                </p>
            @endif
        </div>

        @if ($news->image_url)
            <img
                src="{{ $news->image_url }}"
                alt="{{ $news->image_alt ?: $news->title }}"
                width="1024"
                height="700"
                class="mt-6 aspect-[16/9] w-full rounded-2xl object-cover shadow-lift"
            >
        @endif

        <div class="mx-auto mt-8 max-w-3xl space-y-5 text-base leading-relaxed md:text-lg">
            @if ($news->excerpt)
                <p class="font-semibold text-brand-dark">{{ $news->excerpt }}</p>
            @endif

            <div class="space-y-4 [&_a]:text-primary [&_a]:underline [&_blockquote]:border-l-4 [&_blockquote]:border-primary [&_blockquote]:pl-4 [&_blockquote]:italic [&_h2]:mt-6 [&_h2]:text-2xl [&_h3]:mt-5 [&_h3]:text-xl [&_ol]:my-4 [&_ol]:list-decimal [&_ol]:space-y-2 [&_ol]:pl-6 [&_p]:mb-4 [&_p:last-child]:mb-0 [&_ul]:my-4 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-6">
                @if ($isPlainText)
                    {!! nl2br(e($news->content)) !!}
                @else
                    {!! $news->content !!}
                @endif
            </div>

            <div class="border-t border-border pt-6">
                <x-ui.button href="{{ route('news.index') }}" variant="brandOutline" size="lg">
                    Kembali ke Semua Berita
                </x-ui.button>
            </div>
        </div>
    </article>

    @if ($relatedNews->isNotEmpty())
        <section aria-labelledby="berita-terkait" class="border-t border-border bg-brand-soft/40 py-14 md:py-16">
            <div class="container-page">
                <h2 id="berita-terkait" class="text-2xl md:text-3xl">Berita Terkait</h2>
                <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedNews as $item)
                        <li class="h-full">
                            <x-news.card :news="$item" />
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
</x-layouts.public>
