<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    // Show Reports Page
    public function index()
    {
        $data = $this->getReportData();

        return view('admin.reports.index', $data);
    }

    // Export Reports as PDF
    public function exportPdf()
    {
        $data = $this->getReportData();

        $pdf = Pdf::loadView('admin.reports.pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('travel-reports.pdf');
    }

    // Get Report Data
    private function getReportData()
    {
        // Total Customers (Exclude Admin)
        $totalCustomers = User::where(
            'email',
            '!=',
            'admin@gmail.com'
        )->count();

        // Booking Statistics
        $totalBookings = Booking::count();

        $confirmedBookings = Booking::where(
            'status',
            'confirmed'
        )->count();

        $pendingBookings = Booking::where(
            'status',
            'pending'
        )->count();

        $cancelledBookings = Booking::where(
            'status',
            'cancelled'
        )->count();

        // Revenue from Confirmed Bookings Only
        $totalRevenue = Booking::where(
            'status',
            'confirmed'
        )->sum('total_amount');

        // Monthly Report - Last 6 Months
        $monthlyLabels = [];
        $monthlyBookings = [];
        $monthlyRevenue = [];

        $startMonth = Carbon::now()
            ->startOfMonth()
            ->subMonths(5);

        for ($i = 0; $i < 6; $i++) {

            $month = $startMonth->copy()->addMonths($i);

            $startDate = $month->copy()->startOfMonth();
            $endDate = $month->copy()->endOfMonth();

            $monthlyLabels[] = $month->format('M Y');

            // Monthly Total Bookings
            $monthlyBookings[] = Booking::whereBetween(
                'created_at',
                [$startDate, $endDate]
            )->count();

            // Monthly Confirmed Revenue
            $monthlyRevenue[] = Booking::where(
                'status',
                'confirmed'
            )
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('total_amount');
        }

        return compact(
            'totalCustomers',
            'totalBookings',
            'confirmedBookings',
            'pendingBookings',
            'cancelledBookings',
            'totalRevenue',
            'monthlyLabels',
            'monthlyBookings',
            'monthlyRevenue'
        );
    }
}
