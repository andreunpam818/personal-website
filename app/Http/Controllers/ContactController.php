<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('pages.contact');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        ContactMessage::create($request->safe()->only(['nama', 'email', 'subjek', 'pesan']));

        return to_route('contact')->with('sukses', 'Terima kasih, pesan Anda sudah diterima.');
    }
}
