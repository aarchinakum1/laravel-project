<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::where('user_id', session('customer_id'))
            ->with('travelPackage')
            ->latest()
            ->get();

        // Dashboard Statistics
        $totalBookings = $bookings->count();

        $totalSpending = $bookings
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        $pendingBookings = $bookings
            ->where('status', 'pending')
            ->count();

        $confirmedBookings = $bookings
            ->where('status', 'confirmed')
            ->count();

        $cancelledBookings = $bookings
            ->where('status', 'cancelled')
            ->count();

        return view('customer.dashboard', compact(
            'bookings',
            'totalBookings',
            'totalSpending',
            'pendingBookings',
            'confirmedBookings',
            'cancelledBookings'
        ));
    }
}
