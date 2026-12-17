<div id="form-kontak" class="scroll-mt-24">
    <form
        method="POST"
        action="{{ $action ?? route('contact.store') }}"
        data-contact-form
        class="rounded-2xl border border-border bg-card p-6 shadow-soft md:p-8"
        aria-labelledby="form-kontak-title"
    >
        @csrf
        <h2 id="form-kontak-title" class="text-2xl md:text-3xl">Kirim Pesan</h2>
        <p class="mt-2 text-sm text-muted-foreground">Tim kami akan membalas pesan Anda pada hari kerja.</p>

        @if (session('contact_success'))
            <div role="status" class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
                <p class="font-bold">{{ session('contact_success') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <p class="font-bold">Pesan belum dapat dikirim. Periksa kembali isian berikut:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            <div class="grid gap-1.5">
                <label for="contact-name" class="text-sm font-semibold">
                    Nama Lengkap <span class="text-red-600" aria-hidden="true">*</span>
                </label>
                <input
                    id="contact-name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    minlength="3"
                    maxlength="150"
                    autocomplete="name"
                    placeholder="Contoh: Budi Santoso"
                    aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                    aria-describedby="contact-name-hint contact-name-error"
                    required
                    class="form-input"
                >
                <p id="contact-name-hint" class="text-xs text-muted-foreground">
                    Masukkan nama lengkap Anda (minimal 3 karakter).
                </p>
                <p id="contact-name-error" data-error-for="name" class="text-xs font-semibold text-red-600 @if (! $errors->has('name')) hidden @endif">@error('name'){{ $message }}@enderror</p>
            </div>

            <div class="grid gap-1.5">
                <label for="contact-email" class="text-sm font-semibold">
                    Email <span class="text-red-600" aria-hidden="true">*</span>
                </label>
                <input
                    id="contact-email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    maxlength="150"
                    autocomplete="email"
                    placeholder="nama@email.com"
                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                    aria-describedby="contact-email-hint contact-email-error"
                    required
                    class="form-input"
                >
                <p id="contact-email-hint" class="text-xs text-muted-foreground">
                    Balasan dari pihak sekolah akan dikirim ke email ini.
                </p>
                <p id="contact-email-error" data-error-for="email" class="text-xs font-semibold text-red-600 @if (! $errors->has('email')) hidden @endif">@error('email'){{ $message }}@enderror</p>
            </div>

            <div class="grid gap-1.5 sm:col-span-2">
                <label for="contact-phone" class="text-sm font-semibold">Nomor Telepon</label>
                <input
                    id="contact-phone"
                    name="phone"
                    type="tel"
                    value="{{ old('phone') }}"
                    minlength="8"
                    maxlength="25"
                    autocomplete="tel"
                    placeholder="Contoh: 081234567890 (opsional)"
                    aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                    aria-describedby="contact-phone-hint contact-phone-error"
                    class="form-input"
                >
                <p id="contact-phone-hint" class="text-xs text-muted-foreground">
                    Opsional. Isi nomor WhatsApp/telepon aktif (8–15 digit angka) jika ingin dihubungi lebih cepat.
                </p>
                <p id="contact-phone-error" data-error-for="phone" class="text-xs font-semibold text-red-600 @if (! $errors->has('phone')) hidden @endif">@error('phone'){{ $message }}@enderror</p>
            </div>

            <div class="grid gap-1.5 sm:col-span-2">
                <label for="contact-message" class="text-sm font-semibold">
                    Pesan <span class="text-red-600" aria-hidden="true">*</span>
                </label>
                <textarea
                    id="contact-message"
                    name="message"
                    rows="5"
                    minlength="10"
                    maxlength="2000"
                    placeholder="Tuliskan pertanyaan atau pesan Anda"
                    aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                    aria-describedby="contact-message-hint contact-message-error"
                    required
                    class="form-input"
                >{{ old('message') }}</textarea>
                <p id="contact-message-hint" class="text-xs text-muted-foreground">
                    Tuliskan pertanyaan, saran, atau keperluan Anda (minimal 10 karakter).
                </p>
                <p id="contact-message-error" data-error-for="message" class="text-xs font-semibold text-red-600 @if (! $errors->has('message')) hidden @endif">@error('message'){{ $message }}@enderror</p>
            </div>
        </div>

        <button type="submit" class="mt-6 inline-flex items-center justify-center rounded-xl bg-gradient-brand px-6 py-3.5 text-base font-bold text-white shadow-brand transition-all hover:-translate-y-0.5 hover:shadow-lift">
            Kirim Pesan
        </button>
    </form>
</div>
