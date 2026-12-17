@props(['items' => collect()])

<section aria-labelledby="galeri-title" class="relative overflow-hidden py-14 md:py-20">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
        <div data-parallax data-speed="0.2" class="absolute -right-20 top-10">
            <div class="size-72 rounded-full bg-brand-light/20 blur-3xl"></div>
        </div>
    </div>
    <div class="container-page">
        <div data-reveal>
            <x-ui.section-heading id="galeri-title" eyebrow="Galeri" title="Potret Kehidupan Sekolah" description="Momen belajar, berkarya, dan berkegiatan bersama di lingkungan sekolah." />
        </div>

        @if ($items->isNotEmpty())
            <div class="mt-10 grid auto-rows-[190px] grid-cols-1 gap-4 sm:grid-cols-3 md:auto-rows-[220px]">
                @php($spans = ['sm:col-span-2 sm:row-span-2', '', '', '', 'sm:col-span-2', ''])
                @foreach ($items as $index => $item)
                    <div data-reveal style="--reveal-delay:{{ $index * 80 }}ms" class="min-w-0 {{ $spans[$index % count($spans)] }}">
                        <x-gallery.card :item="$item" class="h-full" />
                    </div>
                @endforeach
            </div>
        @else
            <div class="mt-10 rounded-2xl border border-border bg-card p-8 text-center shadow-soft">
                <p class="text-sm text-muted-foreground md:text-base">Belum ada dokumentasi foto yang dipublikasikan.</p>
            </div>
        @endif

        <div class="mt-10 flex justify-center">
            <x-ui.button href="{{ route('gallery.index') }}" variant="brandOutline" size="lg">
                Lihat Galeri Lengkap <x-ui.icon name="arrow-right" />
            </x-ui.button>
        </div>
    </div>
</section>

<x-gallery.modal />
