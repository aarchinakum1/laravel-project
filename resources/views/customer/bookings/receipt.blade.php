<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking Receipt - Travel Explorer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #eef4fc;
            font-family: Arial, sans-serif;
        }

        .receipt {
            max-width: 850px;
            margin: 45px auto;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0, 50, 120, .12);
        }

        .receipt-header {
            background: linear-gradient(120deg, #0755bd, #1689e8);
            color: white;
            padding: 35px 40px;
        }

        .receipt-body {
            padding: 35px 40px;
        }

        .section-title {
            color: #0755bd;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #e9eef5;
        }

        .receipt-row strong {
            color: #34445a;
        }

        .receipt-row span {
            text-align: right;
        }

        .total-box {
            background: #edf6ff;
            border: 1px solid #d4e8ff;
            border-radius: 12px;
            padding: 20px;
            margin-top: 22px;
        }

        .total-amount {
            color: #087b43;
            font-size: 28px;
            font-weight: bold;
        }

        .thank-you {
            background: #f5f9ff;
            border-radius: 12px;
            padding: 25px;
            margin-top: 30px;
        }

        .btn {
            border-radius: 9px;
            padding: 10px 18px;
        }

        @media(max-width: 576px) {
            .receipt-header, .receipt-body {
                padding: 25px 20px;
            }

            .receipt-row {
                flex-direction: column;
                gap: 5px;
            }

            .receipt-row span {
                text-align: left;
            }
        }

        @media print {
            body {
                background: white;
            }

            .receipt {
                margin: 0 auto;
                box-shadow: none;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

<div class="receipt">

    <!-- Header -->
    <div class="receipt-header d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>
            <h2 class="fw-bold mb-2">✈ Travel Explorer</h2>
            <p class="mb-0">Explore the world and make beautiful memories.</p>
        </div>

        <div class="text-md-end">
            <h5 class="fw-bold mb-2">BOOKING RECEIPT</h5>
            <div>Booking #{{ $booking->id }}</div>
        </div>

    </div>

    <!-- Receipt Body -->
    <div class="receipt-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Customer Information -->
        <h5 class="section-title">Customer Information</h5>

        <div class="receipt-row">
            <strong>Customer Name</strong>
            <span>{{ $booking->user->name ?? 'Customer' }}</span>
        </div>

        <div class="receipt-row">
            <strong>Email Address</strong>
            <span>{{ $booking->user->email ?? 'Not available' }}</span>
        </div>

        <!-- Package Information -->
        <h5 class="section-title mt-4">Package Information</h5>

        <div class="receipt-row">
            <strong>Destination</strong>
            <span>{{ $booking->travelPackage->destination ?? 'Unavailable' }}</span>
        </div>

        <div class="receipt-row">
            <strong>Travel Date</strong>
            <span>
                {{ \Carbon\Carbon::parse($booking->travel_date)->format('d M Y') }}
            </span>
        </div>

        <div class="receipt-row">
            <strong>Duration</strong>
            <span>{{ $booking->travelPackage->duration_days ?? 'N/A' }} Days</span>
        </div>

        <div class="receipt-row">
            <strong>Number of People</strong>
            <span>{{ $booking->number_of_people }}</span>
        </div>

        <div class="receipt-row">
            <strong>Price Per Person</strong>
            <span>
                ₹{{ number_format((float) ($booking->travelPackage->price_per_person ?? 0), 2) }}
            </span>
        </div>

        <!-- Total -->
        <div class="total-box">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <div class="fw-bold">Total Booking Amount</div>
                    <small class="text-muted">For {{ $booking->number_of_people }} person(s)</small>
                </div>

                <div class="total-amount">
                    ₹{{ number_format((float) $booking->total_amount, 2) }}
                </div>
            </div>
        </div>

        <!-- Status -->
        <div class="receipt-row mt-3">
            <strong>Booking Status</strong>

            <span>
                @if($booking->status == 'confirmed')
                    <span class="badge bg-success px-3 py-2">Confirmed</span>
                @elseif($booking->status == 'cancelled')
                    <span class="badge bg-danger px-3 py-2">Cancelled</span>
                @else
                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                @endif
            </span>
        </div>

        <!-- Thank You -->
        <div class="thank-you text-center">
            <h5 class="text-primary fw-bold">
                Thank You for Choosing Travel Explorer!
            </h5>

            <p class="text-muted mb-0">
                We wish you a wonderful and memorable journey.
            </p>
        </div>

        <!-- Buttons -->
        <div class="d-flex justify-content-between flex-wrap gap-2 mt-4 no-print">

            <a href="{{ route('customer.dashboard') }}"
               class="btn btn-outline-secondary">
                ← Dashboard
            </a>

            <div class="d-flex gap-2 flex-wrap">

                <a href="{{ route('customer.bookings.download-pdf', $booking->id) }}"
                   class="btn btn-success">
                    Download PDF
                </a>

                <button onclick="window.print()" class="btn btn-primary">
                    Print Receipt
                </button>

            </div>

        </div>

    </div>
</div>

</body>
</html>
