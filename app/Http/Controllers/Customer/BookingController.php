<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TravelPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // Show Booking Form
    public function create(TravelPackage $travelPackage)
    {
        if (
            $travelPackage->status !== 'active' ||
            $travelPackage->available_seats < 1
        ) {
            abort(404);
        }

        return view('customer.bookings.create', compact('travelPackage'));
    }

    // Store Booking
    public function store(Request $request, TravelPackage $travelPackage)
    {
        $data = $request->validate([
            'travel_date' => 'required|date|after_or_equal:today',
            'number_of_people' => 'required|integer|min:1|max:20',
        ]);

        if (
            $travelPackage->status !== 'active' ||
            $data['number_of_people'] > $travelPackage->available_seats
        ) {
            return back()->withErrors([
                'number_of_people' => 'Not enough seats available.',
            ])->withInput();
        }

        // Get logged-in customer ID
        $customerId = session('customer_id');

        if (!$customerId) {
            return redirect()->route('customer.login')
                ->with('error', 'Please login before booking.');
        }

        // Calculate Total Amount
        $totalAmount = $travelPackage->price_per_person
            * $data['number_of_people'];

        // Create Booking
        Booking::create([
            'user_id' => $customerId,
            'travel_package_id' => $travelPackage->id,
            'travel_date' => $data['travel_date'],
            'number_of_people' => $data['number_of_people'],
            'total_amount' => $totalAmount,
            'status' => 'pending',
        ]);

        // Reduce Available Seats
        $travelPackage->decrement(
            'available_seats',
            $data['number_of_people']
        );

        return redirect()->route('customer.dashboard')
            ->with(
                'success',
                'Your booking has been submitted successfully!'
            );
    }

    // Cancel Booking
    public function cancel(Booking $booking)
    {
        if ($booking->user_id != session('customer_id')) {
            abort(403);
        }

        if ($booking->status !== 'pending') {
            return back()->with(
                'error',
                'Only pending bookings can be cancelled.'
            );
        }

        DB::transaction(function () use ($booking) {

            $booking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($booking->status !== 'pending') {
                throw new \RuntimeException(
                    'This booking cannot be cancelled.'
                );
            }

            $travelPackage = TravelPackage::whereKey(
                $booking->travel_package_id
            )->lockForUpdate()->first();

            if ($travelPackage) {
                $travelPackage->increment(
                    'available_seats',
                    $booking->number_of_people
                );
            }

            $booking->status = 'cancelled';
            $booking->save();
        });

        return redirect()->route('customer.dashboard')
            ->with(
                'success',
                'Your booking has been cancelled successfully!'
            );
    }
}
