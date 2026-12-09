<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePpdbRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => strtolower(trim((string) $this->input('email'))),
            'phone' => trim((string) $this->input('phone')),
            'origin_school' => trim((string) $this->input('origin_school')),
            'message' => filled($this->input('message')) ? trim((string) $this->input('message')) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'email' => ['required', 'string', 'email:rfc', 'max:150', 'unique:ppdb_registrations,email'],
            'phone' => ['required', 'string', 'min:8', 'max:25', 'regex:/^(?=(?:.*\d){8,15})[0-9+\-\s()]+$/'],
            'origin_school' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama calon siswa wajib diisi.',
            'name.min' => 'Nama calon siswa minimal 3 karakter.',
            'name.max' => 'Nama calon siswa maksimal 150 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 150 karakter.',
            'email.unique' => 'Email ini sudah terdaftar pada PPDB. Gunakan email lain atau hubungi panitia sekolah.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.min' => 'Nomor telepon minimal 8 karakter.',
            'phone.max' => 'Nomor telepon maksimal 25 karakter.',
            'phone.regex' => 'Nomor telepon harus berisi 8–15 digit angka yang valid.',
            'origin_school.required' => 'Asal sekolah wajib diisi.',
            'origin_school.min' => 'Asal sekolah minimal 3 karakter.',
            'origin_school.max' => 'Asal sekolah maksimal 150 karakter.',
            'message.max' => 'Catatan tambahan maksimal 2000 karakter.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('ppdb') . '#form-ppdb';
    }
}
