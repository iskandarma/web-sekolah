<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePpdbRegistrationRequest;
use App\Models\PpdbRegistration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PpdbController extends Controller
{
    public function index(): View
    {
        return view('ppdb');
    }

    public function store(StorePpdbRegistrationRequest $request): RedirectResponse
    {
        $registration = PpdbRegistration::create($request->validated());

        return redirect(route('ppdb') . '#form-ppdb')
            ->with('ppdb_success', 'Pendaftaran PPDB berhasil dikirim. Tim panitia akan menghubungi Anda melalui email atau telepon yang terdaftar.')
            ->with('ppdb_registration_number', $registration->registration_number);
    }
}
