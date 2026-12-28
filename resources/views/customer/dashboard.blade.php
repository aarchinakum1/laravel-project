<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Dashboard - Travel Explorer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fc;
            font-family: Arial, sans-serif;
            color: #24324a;
        }

        .navbar {
            background: linear-gradient(90deg, #123b72, #2878c7);
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 23px;
        }

        .welcome-banner {
            background: linear-gradient(120deg, #123b72, #398bd5);
            color: white;
            padding: 38px;
            border-radius: 18px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(18, 59, 114, .15);
        }

        .welcome-banner p {
            color: #e3efff;
        }

        .welcome-icon {
            font-size: 75px;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 4px 18px rgba(30, 60, 100, .07);
            transition: .25s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 22px;
            margin-bottom: 15px;
        }

        .icon-blue {
            background: #e7f1ff;
            color: #1769bd;
        }

        .icon-yellow {
            background: #fff5d9;
            color: #d69b00;
        }

        .icon-green {
            background: #e1f7eb;
            color: #159653;
        }

        .icon-red {
            background: #ffe7e7;
            color: #dc3545;
        }

        .stat-number {
            font-size: 29px;
            font-weight: 800;
            margin-top: 5px;
        }

        .spending-card {
            background: linear-gradient(120deg, #eaf4ff, #f4f8ff);
            border: 1px solid #dcecff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 18px rgba(30, 60, 100, .04);
        }

        .section-card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(30, 60, 100, .07);
            overflow: hidden;
        }

        .section-heading {
            padding: 22px 25px;
            border-bottom: 1px solid #edf0f5;
        }

        .booking-card {
            border: 1px solid #e9eef5;
            border-radius: 13px;
            padding: 22px;
            margin: 20px 22px;
            transition: .2s;
        }

        .booking-card:hover {
            border-color: #a9cbed;
            box-shadow: 0 4px 15px rgba(30, 60, 100, .06);
        }

        .booking-destination {
            color: #1769bd;
            font-weight: 700;
        }

        .detail-label {
            color: #8491a5;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .detail-value {
            font-weight: 600;
            color: #26364d;
        }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
        }

        .btn-primary {
            background: #1769bd;
            border-color: #1769bd;
        }

        .btn-primary:hover {
            background: #10569d;
            border-color: #10569d;
        }

        footer {
            color: #8290a3;
            text-align: center;
            padding: 25px 10px;
        }

        @media (max-width: 576px) {
            .welcome-banner {
                padding: 25px;
            }

            .welcome-icon {
                font-size: 48px;
            }

            .stat-number {
                font-size: 24px;
            }

            .booking-card {
                margin: 15px 10px;
                padding: 16px;
            }

            .section-heading {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="bi bi-airplane-fill"></i>
            Travel Explorer
        </a>

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('packages.index') }}" class="btn btn-light btn-sm">
                <i class="bi bi-globe"></i> Explore Packages
            </a>

            <a href="{{ route('customer.profile.edit') }}" class="btn btn-warning btn-sm">
                <i class="bi bi-person-circle"></i> My Profile
            </a>

            <form action="{{ route('customer.logout') }}" method="POST">
                @csrf

                <button class="btn btn-outline-light btn-sm" type="submit">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>

        </div>
    </div>
</nav>

<div class="container py-5">

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>

            @foreach($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Welcome Banner -->
    <div class="welcome-banner">

        <div class="row align-items-center">

            <div class="col-md-8">

                <h2 class="fw-bold mb-2">
                    Welcome to Your Dashboard!
                </h2>

                <p class="mb-3">
                    Manage your bookings, track your travel plans
                    and explore exciting destinations around the world.
                </p>

                <a href="{{ route('packages.index') }}" class="btn btn-light fw-semibold">
                    <i class="bi bi-globe"></i>
                    Explore Destinations
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="col-md-4 text-md-end text-center mt-4 mt-md-0">
                <div class="welcome-icon">🌍 ✈️</div>
            </div>

        </div>

    </div>

    <!-- Booking Overview -->
    <h4 class="fw-bold mb-3">
        <i class="bi bi-bar-chart-fill text-primary"></i>
        Booking Overview
    </h4>

    <div class="row g-3 mb-4">

        <!-- Total Bookings -->
        <div class="col-md-3 col-6">
            <div class="stat-card">

                <div class="stat-icon icon-blue">
                    <i class="bi bi-clipboard-check"></i>
                </div>

                <div class="text-muted small">Total Bookings</div>

                <div class="stat-number text-primary">
                    {{ $totalBookings }}
                </div>

            </div>
        </div>

        <!-- Pending -->
        <div class="col-md-3 col-6">
            <div class="stat-card">

                <div class="stat-icon icon-yellow">
                    <i class="bi bi-clock-history"></i>
                </div>

                <div class="text-muted small">Pending Bookings</div>

                <div class="stat-number text-warning">
                    {{ $pendingBookings }}
                </div>

            </div>
        </div>

        <!-- Confirmed -->
        <div class="col-md-3 col-6">
            <div class="stat-card">

                <div class="stat-icon icon-green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <div class="text-muted small">Confirmed Bookings</div>

                <div class="stat-number text-success">
                    {{ $confirmedBookings }}
                </div>

            </div>
        </div>

        <!-- Cancelled -->
        <div class="col-md-3 col-6">
            <div class="stat-card">

                <div class="stat-icon icon-red">
                    <i class="bi bi-x-circle-fill"></i>
                </div>

                <div class="text-muted small">Cancelled Bookings</div>

                <div class="stat-number text-danger">
                    {{ $cancelledBookings }}
                </div>

            </div>
        </div>

    </div>

    <!-- Total Spending -->
    <div class="spending-card mb-5">

        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <p class="text-muted mb-1">
                    <i class="bi bi-wallet2"></i>
                    Your Total Travel Spending
                </p>

                <h2 class="fw-bold text-success mb-1">
                    ₹{{ number_format((float) $totalSpending, 2) }}
                </h2>

                <small class="text-muted">
                    Cancelled bookings are excluded
                </small>

            </div>

            <div style="font-size: 48px;">
                💰
            </div>

        </div>

    </div>

    <!-- Booking History -->
    <div class="section-card">

        <div class="section-heading d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>

                <h4 class="fw-bold mb-1">
                    <i class="bi bi-journal-check text-primary"></i>
                    My Booking History
                </h4>

                <p class="text-muted small mb-0">
                    View and manage your travel bookings.
                </p>

            </div>

            <a href="{{ route('packages.index') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i>
                Book New Package
            </a>

        </div>

        @forelse($bookings as $booking)

            <div class="booking-card">

                <!-- Destination and Status -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <h5 class="booking-destination mb-0">
                        <i class="bi bi-geo-alt-fill"></i>
                        {{ $booking->travelPackage->destination ?? 'Package unavailable' }}
                    </h5>

                    @if($booking->status == 'confirmed')

                        <span class="badge bg-success px-3 py-2">
                            <i class="bi bi-check-circle"></i> Confirmed
                        </span>

                    @elseif($booking->status == 'cancelled')

                        <span class="badge bg-danger px-3 py-2">
                            <i class="bi bi-x-circle"></i> Cancelled
                        </span>

                    @else

                        <span class="badge bg-warning text-dark px-3 py-2">
                            <i class="bi bi-clock"></i> Pending
                        </span>

                    @endif

                </div>

                <hr>

                <!-- Booking Details -->
                <div class="row g-3">

                    <div class="col-md-3 col-6">

                        <div class="detail-label">Booking ID</div>

                        <div class="detail-value">
                            #{{ $booking->id }}
                        </div>

                    </div>

                    <div class="col-md-3 col-6">

                        <div class="detail-label">Travel Date</div>

                        <div class="detail-value">
                            {{ $booking->travel_date ? $booking->travel_date->format('d M Y') : 'N/A' }}
                        </div>

                    </div>

                    <div class="col-md-3 col-6">

                        <div class="detail-label">Number of People</div>

                        <div class="detail-value">
                            {{ $booking->number_of_people }} Person(s)
                        </div>

                    </div>

                    <div class="col-md-3 col-6">

                        <div class="detail-label">Total Amount</div>

                        <div class="detail-value text-success">
                            ₹{{ number_format((float) $booking->total_amount, 2) }}
                        </div>

                    </div>

                </div>

                <!-- Booking Actions -->
                <div class="mt-4 d-flex flex-wrap gap-2">

                    <a href="{{ route('customer.bookings.receipt', $booking->id) }}"
                       class="btn btn-primary btn-sm">

                        <i class="bi bi-receipt"></i>
                        View Receipt

                    </a>

                    @if($booking->status == 'pending')

                        <form
                            action="{{ route('customer.bookings.cancel', $booking->id) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Are you sure you want to cancel this booking?')">

                            @csrf

                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-x-circle"></i>
                                Cancel Booking
                            </button>

                        </form>

                    @endif

                </div>

            </div>

        @empty

            <!-- Empty Booking Message -->
            <div class="empty-state">

                <div style="font-size: 55px;">
                    🧳
                </div>

                <h5 class="fw-bold mt-3">
                    No Bookings Yet!
                </h5>

                <p class="text-muted">
                    You have not booked any travel packages yet.
                    Start exploring and plan your next journey.
                </p>

                <a href="{{ route('packages.index') }}" class="btn btn-primary">
                    <i class="bi bi-globe"></i>
                    Explore Packages
                </a>

            </div>

        @endforelse

    </div>

</div>

<!-- Footer -->
<footer>

    <div class="container">

        <p class="mb-1">
            © {{ date('Y') }} Travel Explorer.
        </p>

        <small>
            Explore the world and make beautiful memories.
        </small>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
