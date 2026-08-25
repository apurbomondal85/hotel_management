<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Booking widgets remain placeholders until the Booking module (Phase 5) exists.
        $stats = [
            'total_admins' => User::admins()->count(),
            'total_guests' => User::guests()->count(),
            'rooms_occupied' => Room::where('status', 'occupied')->count(),
            'total_rooms' => Room::count(),
            'bookings_today' => Booking::whereDate('check_in_date', today())->count(),
            'arrivals_today' => Booking::whereDate('check_in_date', today())->where('status', Booking::STATUS_CONFIRMED)->count(),
            'departures_today' => Booking::whereDate('check_out_date', today())->where('status', Booking::STATUS_CHECKED_IN)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
