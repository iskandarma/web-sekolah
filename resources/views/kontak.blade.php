@php
    $schoolName = $siteSetting?->school_name ?? config('school.name');
    $address = filled($siteSetting?->address) ? $siteSetting->address : config('school.address');
    $phone = filled($siteSetting?->phone) ? $siteSetting->phone : config('school.phone');
    $email = filled($siteSetting?->email) ? $siteSetting->email : config('school.email');
    $settingSocialLinks = $siteSetting?->socialLinks() ?? [];
    $socialLinks = ! empty($settingSocialLinks) ? $settingSocialLinks : config('school.social_links');
    $mapEmbedUrl = $siteSetting?->mapEmbedUrl();
    $mapLinkUrl = $siteSetting?->mapLinkUrl();
    $details = [
        ['icon' => 'map-pin', 'label' => 'Alamat', 'value' => $address, 'href' => $mapLinkUrl],
        ['icon' => 'phone', 'label' => 'Telepon', 'value' => $phone, 'href' => 'tel:' . preg_replace('/[^\d+]/', '', $phone)],
        ['icon' => 'mail', 'label' => 'Email', 'value' => $email, 'href' => 'mailto:' . $email],
        ['icon' => 'clock', 'label' => 'Jam Layanan', 'value' => 'Senin – Jumat, 07.00 – 15.00 WIB', 'href' => null],
    ];
@endphp

<x-layouts.public
    title="Kontak Sekolah — {{ $schoolName }}"
    description="Alamat, telepon, email, dan jam layanan {{ $schoolName }} beserta formulir pesan online."
>
    <x-layout.page-header
        eyebrow="Kontak"
        title="Hubungi Kami"
        description="Alamat, telepon, email, dan jam layanan {{ $schoolName }} beserta formulir pesan online."
        :breadcrumb="[['label' => 'Kontak']]"
    />

    <section class="container-page grid gap-8 py-14 md:py-20 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1fr)]">
        <div data-reveal>
            <h2 class="text-2xl md:text-3xl">Informasi Sekolah</h2>
            <ul class="mt-6 space-y-4">
                @foreach ($details as $detail)
                    <li class="flex gap-4 rounded-2xl border border-border bg-card p-5 shadow-soft">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-brand-soft text-primary">
                            <x-ui.icon name="{{ $detail['icon'] }}" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold tracking-widest text-muted-foreground uppercase">{{ $detail['label'] }}</p>
                            @if ($detail['href'])
                                <a
                                    href="{{ $detail['href'] }}"
                                    @if (str_starts_with($detail['href'], 'http')) target="_blank" rel="noopener noreferrer" @endif
                                    class="mt-1 inline-block font-semibold break-words text-brand-dark transition-colors hover:text-primary"
                                >
                                    {{ $detail['value'] }}
                                </a>
                            @else
                                <p class="mt-1 font-semibold break-words text-brand-dark">{{ $detail['value'] }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-6 rounded-2xl border border-border bg-card p-5 shadow-soft">
                <p class="text-xs font-bold tracking-widest text-muted-foreground uppercase">Media Sosial</p>
                <ul class="mt-3 flex flex-wrap gap-3">
                    @foreach ($socialLinks as $social)
                        <li>
                            <a
                                href="{{ $social['url'] }}"
                                aria-label="{{ $social['label'] }}"
                                @if (($social['url'] ?? '#') !== '#') target="_blank" rel="noopener noreferrer" @endif
                                class="inline-flex items-center gap-2 rounded-xl border border-border bg-background px-3.5 py-2.5 text-sm font-semibold text-brand-dark transition-colors hover:bg-brand-soft hover:text-primary"
                            >
                                <x-ui.icon name="{{ $social['icon'] }}" size="size-4" />
                                <span>{{ $social['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div data-reveal style="--reveal-delay:120ms">
            <x-forms.contact-form />
        </div>
    </section>

    @if ($mapEmbedUrl)
        <section aria-labelledby="peta-lokasi-title" class="container-page pb-16 md:pb-20">
            <div data-reveal class="overflow-hidden rounded-2xl border border-border bg-card p-4 shadow-soft md:p-6">
                <h2 id="peta-lokasi-title" class="text-xl md:text-2xl">Lokasi Sekolah</h2>
                <p class="mt-1 text-sm text-muted-foreground">{{ $address }}</p>
                <div class="mt-4 overflow-hidden rounded-xl border border-border">
                    <iframe
                        src="{{ $mapEmbedUrl }}"
                        title="Peta Lokasi {{ $schoolName }}"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                        class="aspect-[16/9] w-full border-0 md:aspect-[21/9]"
                    ></iframe>
                </div>
            </div>
        </section>
    @elseif ($mapLinkUrl)
        <section aria-labelledby="peta-lokasi-title" class="container-page pb-16 md:pb-20">
            <div data-reveal class="flex flex-col gap-4 rounded-2xl border border-border bg-card p-6 shadow-soft sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 id="peta-lokasi-title" class="text-xl md:text-2xl">Lokasi Sekolah</h2>
                    <p class="mt-1 text-sm text-muted-foreground">{{ $address }}</p>
                </div>
                <x-ui.button href="{{ $mapLinkUrl }}" target="_blank" rel="noopener noreferrer" variant="brandOutline" size="lg">
                    Buka di Google Maps <x-ui.icon name="arrow-right" />
                </x-ui.button>
            </div>
        </section>
    @endif
</x-layouts.public>
