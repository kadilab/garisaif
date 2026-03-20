<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Reservation;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_reservations' => Reservation::count(),
            'pending_reservations' => Reservation::where('status', 'en_attente')->count(),
            'confirmed_reservations' => Reservation::where('status', 'confirme')->count(),
            'completed_reservations' => Reservation::where('status', 'termine')->count(),
            'total_services' => Service::count(),
            'total_contacts' => Contact::count(),
            'unread_contacts' => Contact::where('is_read', false)->count(),
        ];

        $latestReservations = Reservation::with('service')->latest()->take(5)->get();
        $popularServices = Service::withCount('reservations')->orderByDesc('reservations_count')->take(5)->get();
        $latestContacts = Contact::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestReservations', 'popularServices', 'latestContacts'));
    }
}
