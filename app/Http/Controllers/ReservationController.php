<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function create()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('frontend.reservation', compact('services', 'settings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string|max:500',
            'service_id' => 'required|exists:services,id',
            'desired_date' => 'required|date|after_or_equal:today',
            'message' => 'nullable|string|max:2000',
            'honeypot' => 'nullable|max:0',
        ]);

        unset($validated['honeypot']);
        Reservation::create($validated);

        return redirect()->route('reservation.create')->with('success', 'Votre demande a été envoyée avec succès ! Nous vous contacterons bientôt.');
    }
}
