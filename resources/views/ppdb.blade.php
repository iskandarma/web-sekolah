@php
    $schoolName = $siteSetting?->school_name ?? config('school.name');
    $steps = [
        ['id' => 1, 'title' => 'Pendaftaran Online', 'detail' => 'Isi formulir dan pastikan data kontak serta email valid.'],
        ['id' => 2, 'title' => 'Seleksi Akademik', 'detail' => 'Tes potensi akademik dan wawancara singkat.'],
        ['id' => 3, 'title' => 'Pengumuman', 'detail' => 'Hasil seleksi diumumkan melalui website dan email.'],
        ['id' => 4, 'title' => 'Daftar Ulang', 'detail' => 'Melengkapi dokumen dan administrasi sekolah.'],
    ];
    $requirements = [
        'Fotokopi ijazah / surat keterangan lulus SMP/MTs',
        'Fotokopi rapor semester 1–5',
        'Fotokopi kartu keluarga dan akta kelahiran',
        'Foto berwarna terbaru ukuran 3x4 (2 lembar)',
    ];
@endphp

<x-layouts.public
    title="PPDB 2026/2027 — {{ $schoolName }}"
    description="Alur, jadwal, dan persyaratan Penerimaan Peserta Didik Baru {{ $schoolName }} tahun ajaran 2026/2027."
>
    <x-layout.page-header
        eyebrow="PPDB 2026/2027"
        title="Penerimaan Peserta Didik Baru"
        description="Alur, jadwal, dan persyaratan Penerimaan Peserta Didik Baru {{ $schoolName }} tahun ajaran 2026/2027."
        :breadcrumb="[['label' => 'PPDB']]"
    />

    <section aria-labelledby="alur-ppdb" class="container-page py-14 md:py-20">
        <h2 id="alur-ppdb" class="text-3xl md:text-4xl">Alur Pendaftaran</h2>
        <ol class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $index => $step)
                <li>
                    <div data-reveal style="--reveal-delay:{{ $index * 90 }}ms">
                        <article class="h-full rounded-2xl border border-border bg-card p-5 shadow-soft">
                            <span class="grid size-10 place-items-center rounded-xl bg-gradient-brand text-sm font-extrabold text-white">{{ $step['id'] }}</span>
                            <h3 class="mt-4 text-base md:text-lg">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-sm text-muted-foreground">{{ $step['detail'] }}</p>
                        </article>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="container-page grid gap-8 pb-16 md:pb-20 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1fr)]">
        <div data-reveal>
            <h2 class="text-2xl md:text-3xl">Persyaratan</h2>
            <ul class="mt-6 space-y-3">
                @foreach ($requirements as $item)
                    <li class="flex gap-3 text-sm md:text-base">
                        <x-ui.icon name="check" size="size-5" class="mt-0.5 text-primary" />
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div id="form-ppdb" data-reveal style="--reveal-delay:120ms" class="scroll-mt-24">
            <form
                method="POST"
                action="{{ route('ppdb.store') }}"
                data-ppdb-form
                class="rounded-2xl border border-border bg-card p-6 shadow-soft md:p-8"
                aria-labelledby="form-ppdb-title"
            >
                @csrf
                <h2 id="form-ppdb-title" class="text-2xl md:text-3xl">Formulir Pendaftaran</h2>
                <p class="mt-2 text-sm text-muted-foreground">
                    Lengkapi data calon siswa dengan benar. Setiap alamat email hanya dapat digunakan untuk satu kali pendaftaran.
                </p>

                @if (session('ppdb_success'))
                    <div role="status" class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
                        <p class="font-bold">{{ session('ppdb_success') }}</p>
                        @if (session('ppdb_registration_number'))
                            <p class="mt-1">
                                Nomor Pendaftaran Anda:
                                <span class="font-extrabold tracking-wide">{{ session('ppdb_registration_number') }}</span>
                            </p>
                        @endif
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                        <p class="font-bold">Pendaftaran belum dapat diproses. Periksa kembali isian berikut:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    <div class="grid gap-1.5">
                        <label for="ppdb-name" class="text-sm font-semibold">
                            Nama Calon Siswa <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="ppdb-name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            minlength="3"
                            maxlength="150"
                            placeholder="Contoh: Ahmad Fauzan"
                            autocomplete="name"
                            aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                            aria-describedby="ppdb-name-hint ppdb-name-error"
                            required
                            class="form-input"
                        >
                        <p id="ppdb-name-hint" class="text-xs text-muted-foreground">
                            Tulis nama lengkap sesuai ijazah atau akta kelahiran (minimal 3 karakter).
                        </p>
                        <p id="ppdb-name-error" data-error-for="name" class="text-xs font-semibold text-red-600 @if (! $errors->has('name')) hidden @endif">@error('name'){{ $message }}@enderror</p>
                    </div>

                    <div class="grid gap-1.5">
                        <label for="ppdb-email" class="text-sm font-semibold">
                            Email <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="ppdb-email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            maxlength="150"
                            placeholder="Contoh: calon.siswa@email.com"
                            autocomplete="email"
                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                            aria-describedby="ppdb-email-hint ppdb-email-error"
                            required
                            class="form-input"
                        >
                        <p id="ppdb-email-hint" class="text-xs text-muted-foreground">
                            Gunakan email aktif yang belum pernah didaftarkan.
                        </p>
                        <p id="ppdb-email-error" data-error-for="email" class="text-xs font-semibold text-red-600 @if (! $errors->has('email')) hidden @endif">@error('email'){{ $message }}@enderror</p>
                    </div>

                    <div class="grid gap-1.5">
                        <label for="ppdb-phone" class="text-sm font-semibold">
                            Nomor Telepon <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="ppdb-phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            minlength="8"
                            maxlength="25"
                            placeholder="Contoh: 081234567890"
                            autocomplete="tel"
                            aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                            aria-describedby="ppdb-phone-hint ppdb-phone-error"
                            required
                            class="form-input"
                        >
                        <p id="ppdb-phone-hint" class="text-xs text-muted-foreground">
                            Nomor WhatsApp atau telepon aktif (8–15 digit angka).
                        </p>
                        <p id="ppdb-phone-error" data-error-for="phone" class="text-xs font-semibold text-red-600 @if (! $errors->has('phone')) hidden @endif">@error('phone'){{ $message }}@enderror</p>
                    </div>

                    <div class="grid gap-1.5">
                        <label for="ppdb-school" class="text-sm font-semibold">
                            Asal Sekolah <span class="text-red-600" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="ppdb-school"
                            name="origin_school"
                            type="text"
                            value="{{ old('origin_school') }}"
                            minlength="3"
                            maxlength="150"
                            placeholder="Contoh: SMP Negeri 1 Bandung"
                            aria-invalid="{{ $errors->has('origin_school') ? 'true' : 'false' }}"
                            aria-describedby="ppdb-school-hint ppdb-school-error"
                            required
                            class="form-input"
                        >
                        <p id="ppdb-school-hint" class="text-xs text-muted-foreground">
                            Masukkan nama lengkap SMP/MTs asal calon siswa (minimal 3 karakter).
                        </p>
                        <p id="ppdb-school-error" data-error-for="origin_school" class="text-xs font-semibold text-red-600 @if (! $errors->has('origin_school')) hidden @endif">@error('origin_school'){{ $message }}@enderror</p>
                    </div>

                    <div class="grid gap-1.5 sm:col-span-2">
                        <label for="ppdb-message" class="text-sm font-semibold">Catatan Tambahan</label>
                        <textarea
                            id="ppdb-message"
                            name="message"
                            rows="4"
                            maxlength="2000"
                            placeholder="Contoh: Minat peminatan Robotika & AI atau prestasi yang pernah diraih (opsional)"
                            aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                            aria-describedby="ppdb-message-hint ppdb-message-error"
                            class="form-input"
                        >{{ old('message') }}</textarea>
                        <p id="ppdb-message-hint" class="text-xs text-muted-foreground">
                            Opsional. Tuliskan informasi prestasi, minat program, atau catatan khusus untuk panitia PPDB (maksimal 2000 karakter).
                        </p>
                        <p id="ppdb-message-error" data-error-for="message" class="text-xs font-semibold text-red-600 @if (! $errors->has('message')) hidden @endif">@error('message'){{ $message }}@enderror</p>
                    </div>
                </div>

                <button type="submit" class="mt-6 inline-flex items-center justify-center rounded-xl bg-gradient-brand px-6 py-3.5 text-base font-bold text-white shadow-brand transition-all hover:-translate-y-0.5 hover:shadow-lift">
                    Kirim Pendaftaran
                </button>
            </form>
        </div>
    </section>
</x-layouts.public>
