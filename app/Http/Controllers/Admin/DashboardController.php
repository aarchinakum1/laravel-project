<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;
use App\Models\TravelPackage;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = User::where('email', '!=', 'admin@gmail.com')->count();

        $totalBookings = Booking::count();

        $totalPackages = TravelPackage::count();

        $confirmedBookings = Booking::where('status', 'confirmed')->count();

        $pendingBookings = Booking::where('status', 'pending')->count();

        $cancelledBookings = Booking::where('status', 'cancelled')->count();

        $totalRevenue = Booking::where('status', 'confirmed')->sum('total_amount');

        $recentBookings = Booking::with(['user', 'travelPackage'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalBookings',
            'totalPackages',
            'confirmedBookings',
            'pendingBookings',
            'cancelledBookings',
            'totalRevenue',
            'recentBookings'
        ));
    }
}
