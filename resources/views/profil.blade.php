@php
    $schoolName = $siteSetting?->school_name ?? config('school.name');
@endphp

<x-layouts.public title="Profil Sekolah — {{ $schoolName }}"
    description="Visi, misi, nilai, dan sejarah singkat SMA Cendekia Nusantara beserta sambutan kepala sekolah.">
    <x-layout.page-header eyebrow="Profil" title="Mengenal {{ $schoolName }}"
        description="{{ config('school.description') }}" :breadcrumb="[['label' => 'Profil']]" />
    <section aria-labelledby="pilar-title" class="container-page py-14 md:py-20">
        <h2 id="pilar-title" class="text-3xl md:text-4xl">Visi, Misi, dan Tujuan</h2>
        @php
            $pillars = [
                'vision' => [
                    'icon' => 'target',
                    'title' => 'Visi',
                    'body' => $siteSetting?->vision ?? 'Menjadi sekolah rujukan yang melahirkan lulusan berkarakter, berprestasi, dan siap menghadapi tantangan global.',
                ],
                'mission' => [
                    'icon' => 'compass',
                    'title' => 'Misi',
                    'body' => $siteSetting?->mission ?? 'Menyelenggarakan pembelajaran aktif berbasis proyek, memperkuat literasi digital, dan menumbuhkan budaya disiplin positif.',
                ],
                'goals' => [
                    'icon' => 'heart',
                    'title' => 'Tujuan',
                    'body' => $siteSetting?->school_values ?? 'Integritas, empati, rasa ingin tahu, dan kolaborasi menjadi dasar setiap keputusan dan kegiatan sekolah.',
                ],
            ];
        @endphp

        <div data-reveal class="mt-8">
            <article class="grid gap-5 rounded-2xl border border-border bg-card p-6 shadow-soft md:grid-cols-[auto_minmax(0,1fr)] md:gap-6 md:p-8">
                <span class="grid size-12 place-items-center rounded-xl bg-brand-soft text-primary">
                    <x-ui.icon name="{{ $pillars['vision']['icon'] }}" size="size-6" />
                </span>
                <div class="min-w-0">
                    <h3 class="text-xl">{{ $pillars['vision']['title'] }}</h3>
                    <div class="mt-3 max-w-4xl text-center text-base leading-8 text-muted-foreground md:text-lg [&_p]:mb-3 [&_p:last-child]:mb-0 [&_strong]:font-semibold [&_strong]:text-brand-dark">
                        {!! $pillars['vision']['body'] !!}
                    </div>
                </div>
            </article>
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            @foreach (['mission', 'goals'] as $index => $key)
                @php
                    $pillar = $pillars[$key];
                @endphp
                <div data-reveal style="--reveal-delay:{{ ($index + 1) * 100 }}ms">
                    <article class="h-full rounded-2xl border border-border bg-card p-6 shadow-soft md:p-8">
                        <span class="grid size-12 place-items-center rounded-xl bg-brand-soft text-primary">
                            <x-ui.icon name="{{ $pillar['icon'] }}" size="size-6" />
                        </span>
                        <h3 class="mt-5 text-xl">{{ $pillar['title'] }}</h3>
                        <div class="mt-4 text-left text-base leading-8 text-muted-foreground [&_p]:mb-4 [&_p:last-child]:mb-0 [&_ol]:my-4 [&_ol]:list-decimal [&_ol]:space-y-4 [&_ol]:pl-6 [&_ul]:my-4 [&_ul]:list-disc [&_ul]:space-y-4 [&_ul]:pl-6 [&_li]:pl-1 [&_li::marker]:font-bold [&_li::marker]:text-primary [&_strong]:font-semibold [&_strong]:text-brand-dark">
                            {!! $pillar['body'] !!}
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </section>
    <x-home.principal-message />
    <x-home.statistics />
    <x-home.cta-section />
</x-layouts.public>
