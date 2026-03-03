<?php

namespace App\Http\Controllers;

use App\Models\BookingRequest;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $doctorsCount = Doctor::count();
        $bookingsCount = BookingRequest::count();
        $pendingBookings = BookingRequest::where('status', 'pending')->count();
        $latestBookings = BookingRequest::latest()->take(5)->get(); // آخر 5 حجز

        return view('admin.dash', compact('doctorsCount', 'bookingsCount', 'pendingBookings','latestBookings'));
    }
}
