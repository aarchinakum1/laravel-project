<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // Show all bookings with Search and Filters
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'travelPackage']);

        // Search Customer Name, Email or Package Name
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                })->orWhereHas('travelPackage', function ($packageQuery) use ($search) {
                    $packageQuery->where('destination', 'LIKE', "%{$search}%");
                });
            });
        }

        // Filter by Booking Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by Travel Date
        if ($request->filled('travel_date')) {
            $query->whereDate('travel_date', $request->travel_date);
        }

        $bookings = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    // Show Booking Details
    public function show(Booking $booking)
    {
        $booking->load(['user', 'travelPackage']);

        return view('admin.bookings.show', compact('booking'));
    }

    // Update booking status and manage seats
    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        DB::transaction(function () use ($booking, $data) {
            $booking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $booking->status;
            $newStatus = $data['status'];

            if ($oldStatus === $newStatus) {
                return;
            }

            $travelPackage = $booking->travelPackage()
                ->lockForUpdate()
                ->first();

            // Return seats when booking is cancelled
            if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
                if ($travelPackage) {
                    $travelPackage->increment(
                        'available_seats',
                        $booking->number_of_people
                    );
                }
            }

            // Take seats again if cancelled booking is restored
            if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                if (
                    !$travelPackage ||
                    $travelPackage->available_seats < $booking->number_of_people
                ) {
                    throw new \RuntimeException(
                        'Not enough seats available to restore this booking.'
                    );
                }

                $travelPackage->decrement(
                    'available_seats',
                    $booking->number_of_people
                );
            }

            $booking->status = $newStatus;
            $booking->save();
        });

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking status and available seats updated successfully!');
    }
}
