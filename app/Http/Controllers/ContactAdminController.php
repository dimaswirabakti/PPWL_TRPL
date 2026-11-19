<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\View\View;

class ContactAdminController extends Controller
{
    /**
     * Latihan 3: daftar pesan masuk, terbaru di atas, 10 per halaman.
     */
    public function index(): View
    {
        $contacts = Contact::latest()->orderByDesc('id')->paginate(10);

        return view('contacts.index', compact('contacts'));
    }

    /**
     * Tampilkan satu pesan dan tandai sudah dibaca.
     * Update hanya dijalankan jika pesan belum dibaca, jadi pembukaan kedua tidak mengubah apa pun.
     */
    public function show(Contact $contact): View
    {
        if (! $contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('contacts.show', compact('contact'));
    }
}
