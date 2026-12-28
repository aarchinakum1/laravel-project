<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Receipt - Travel Explorer</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333;
            font-size: 13px;
        }

        .receipt {
            border: 2px solid #2563eb;
            padding: 30px;
            margin: 10px;
        }

        .header {
            border-bottom: 2px dashed #ddd;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
        }

        td {
            vertical-align: top;
        }

        .brand {
            color: #2563eb;
            font-size: 25px;
            font-weight: bold;
        }

        .receipt-title {
            font-size: 17px;
            font-weight: bold;
            text-align: right;
        }

        h3 {
            color: #2563eb;
            margin-top: 25px;
            margin-bottom: 12px;
        }

        .row {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .label {
            font-weight: bold;
        }

        .amount {
            color: green;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 45px;
            border-top: 1px dashed #ddd;
            padding-top: 20px;
        }
    </style>
</head>

<body>

<div class="receipt">

    <!-- Header -->
    <div class="header">
        <table>
            <tr>
                <td>
                    <div class="brand">Travel Explorer</div>
                    <p>Travel Booking Receipt</p>
                </td>

                <td>
                    <div class="receipt-title">BOOKING RECEIPT</div>
                    <p style="text-align: right;">
                        Booking #{{ $booking->id }}
                    </p>
                </td>
            </tr>
        </table>
    </div>

    <!-- Customer Information -->
    <h3>Customer Information</h3>

    <div class="row">
        <span class="label">Customer Name:</span>
        {{ $booking->user->name ?? 'Customer' }}
    </div>

    <div class="row">
        <span class="label">Email:</span>
        {{ $booking->user->email ?? 'Not available' }}
    </div>

    <!-- Package Information -->
    <h3>Package Information</h3>

    <div class="row">
        <span class="label">Destination:</span>
        {{ $booking->travelPackage->destination ?? 'Unavailable' }}
    </div>

    <div class="row">
        <span class="label">Travel Date:</span>
        {{ \Carbon\Carbon::parse($booking->travel_date)->format('d M Y') }}
    </div>

    <div class="row">
        <span class="label">Duration:</span>
        {{ $booking->travelPackage->duration_days ?? 'N/A' }} Days
    </div>

    <div class="row">
        <span class="label">Number of People:</span>
        {{ $booking->number_of_people }}
    </div>

    <div class="row">
        <span class="label">Price Per Person:</span>
        Rs. {{ number_format((float) ($booking->travelPackage->price_per_person ?? 0), 2) }}
    </div>

    <div class="row">
        <span class="label">Total Amount:</span>
        <span class="amount">
            Rs. {{ number_format((float) $booking->total_amount, 2) }}
        </span>
    </div>

    <div class="row">
        <span class="label">Booking Status:</span>
        {{ ucfirst($booking->status) }}
    </div>

    <!-- Footer -->
    <div class="footer">
        <h3>Thank You for Choosing Travel Explorer!</h3>
        <p>We wish you a wonderful journey.</p>
    </div>

</div>

</body>
</html>
