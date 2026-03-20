<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:2000',
            'honeypot' => 'nullable|max:0',
        ]);

        unset($validated['honeypot']);
        Contact::create($validated);

        return redirect()->route('contact')->with('success', 'Votre message a été envoyé avec succès !');
    }
}
