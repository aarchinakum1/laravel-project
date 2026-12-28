<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TravelPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    // Show All Customers
    public function index(Request $request)
    {
        $query = User::query()
            ->where('email', '!=', 'admin@gmail.com')
            ->withCount('bookings');

        // Search Customer
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $customers = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $totalCustomers = User::where(
            'email',
            '!=',
            'admin@gmail.com'
        )->count();

        return view('admin.customers.index', compact(
            'customers',
            'totalCustomers'
        ));
    }

    // Show Customer Details with Booking Statistics
    public function show(User $customer)
    {
        if ($customer->email === 'admin@gmail.com') {
            abort(404);
        }

        $customer->load([
            'bookings.travelPackage'
        ]);

        $totalBookings = $customer->bookings->count();

        $confirmedBookings = $customer->bookings
            ->where('status', 'confirmed')
            ->count();

        $pendingBookings = $customer->bookings
            ->where('status', 'pending')
            ->count();

        $cancelledBookings = $customer->bookings
            ->where('status', 'cancelled')
            ->count();

        $totalSpending = $customer->bookings
            ->where('status', 'confirmed')
            ->sum('total_amount');

        return view('admin.customers.show', compact(
            'customer',
            'totalBookings',
            'confirmedBookings',
            'pendingBookings',
            'cancelledBookings',
            'totalSpending'
        ));
    }

    // Delete Customer
    public function destroy(User $customer)
    {
        // Prevent Admin Account Deletion
        if ($customer->email === 'admin@gmail.com') {
            abort(403, 'Admin account cannot be deleted.');
        }

        DB::transaction(function () use ($customer) {

            // Lock Customer Record
            $customer = User::whereKey($customer->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Get Customer Bookings
            $bookings = $customer->bookings()
                ->lockForUpdate()
                ->get();

            // Restore Seats for Non-Cancelled Bookings
            foreach ($bookings as $booking) {

                if ($booking->status !== 'cancelled') {

                    $travelPackage = TravelPackage::whereKey(
                        $booking->travel_package_id
                    )
                    ->lockForUpdate()
                    ->first();

                    if ($travelPackage) {
                        $travelPackage->increment(
                            'available_seats',
                            $booking->number_of_people
                        );
                    }
                }
            }

            // Delete Customer
            // Related bookings are deleted by database cascade
            $customer->delete();
        });

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer and related bookings deleted successfully!');
    }
}
