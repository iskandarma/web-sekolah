@php
    $schoolName = $siteSetting?->school_name ?? config('school.name');
    $isPlainText = filled($program->content) && strip_tags((string) $program->content) === (string) $program->content;
@endphp

<x-layouts.public :title="$program->name . ' — Akademik ' . $schoolName" :description="$program->description">
    <x-layout.page-header
        eyebrow="{{ $program->category ?: 'Akademik' }}"
        :title="$program->name"
        :description="$program->description"
        :breadcrumb="[['label' => 'Akademik', 'href' => route('academic')], ['label' => $program->name]]"
    />

    <article class="container-page py-12 md:py-16">
        <div class="mx-auto max-w-3xl space-y-6 text-base leading-relaxed md:text-lg">
            @if (filled($program->content))
                <div class="space-y-4 [&_a]:text-primary [&_a]:underline [&_blockquote]:border-l-4 [&_blockquote]:border-primary [&_blockquote]:pl-4 [&_blockquote]:italic [&_h2]:mt-6 [&_h2]:text-2xl [&_h3]:mt-5 [&_h3]:text-xl [&_ol]:my-4 [&_ol]:list-decimal [&_ol]:space-y-2 [&_ol]:pl-6 [&_p]:mb-4 [&_p:last-child]:mb-0 [&_ul]:my-4 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-6">
                    @if ($isPlainText)
                        {!! nl2br(e($program->content)) !!}
                    @else
                        {!! $program->content !!}
                    @endif
                </div>
            @else
                <p>{{ $program->description }}</p>
            @endif

            <div class="border-t border-border pt-6">
                <x-ui.button href="{{ route('academic') }}" variant="brandOutline" size="lg">
                    Kembali ke Semua Program
                </x-ui.button>
            </div>
        </div>
    </article>

    @if ($otherPrograms->isNotEmpty())
        <section aria-labelledby="program-lainnya" class="border-t border-border bg-brand-soft/40 py-14 md:py-16">
            <div class="container-page">
                <h2 id="program-lainnya" class="text-2xl md:text-3xl">Program Akademik Lainnya</h2>
                <ul class="mt-8 grid gap-6 sm:grid-cols-2">
                    @foreach ($otherPrograms as $item)
                        <li>
                            <article class="flex h-full flex-col rounded-2xl border border-border bg-card p-6 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:shadow-lift">
                                <span class="grid size-11 place-items-center rounded-xl bg-brand-soft text-primary">
                                    <x-ui.icon name="{{ $item->icon ?: 'book' }}" size="size-5" />
                                </span>
                                <h3 class="mt-4 text-lg">
                                    <a href="{{ route('academic.show', $item->slug) }}" class="transition-colors hover:text-primary">
                                        {{ $item->name }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-sm text-muted-foreground">{{ $item->description }}</p>
                            </article>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
</x-layouts.public>
