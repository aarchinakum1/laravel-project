<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceiptController extends Controller
{
    public function show(Booking $booking)
    {
        if ($booking->user_id != session('customer_id')) {
            abort(403);
        }

        $booking->load(['user', 'travelPackage']);

        return view('customer.bookings.receipt', compact('booking'));
    }

    public function downloadPdf(Booking $booking)
    {
        if ($booking->user_id != session('customer_id')) {
            abort(403);
        }

        $booking->load(['user', 'travelPackage']);

        $pdf = Pdf::loadView(
            'customer.bookings.receipt-pdf',
            compact('booking')
        );

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download(
            'Travel-Receipt-' . $booking->id . '.pdf'
        );
    }
}
