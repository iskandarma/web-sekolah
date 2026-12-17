<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('kontak');
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::create($request->validated());

        return redirect(route('contact') . '#form-kontak')
            ->with('contact_success', 'Pesan Anda berhasil dikirim. Tim kami akan segera menindaklanjuti pada hari kerja.');
    }
}
