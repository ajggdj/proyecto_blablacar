<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Trip;

class DashboardController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('trip')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('dashboard', compact('bookings'));
    }

    public function driver()
    {
        $trips = Trip::with('bookings')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('driver', compact('trips'));
    }
}
