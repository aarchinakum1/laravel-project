@extends('layouts.app')

@section('title', $travelPackage->destination . ' - Package Details')

@section('content')

@php
    $destination = strtolower(trim($travelPackage->destination));

    // Destination-wise images
    $destinationImages = [

        'agra' => 'https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=1200&q=85',

        'manali' => 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?auto=format&fit=crop&w=1200&q=85',

        'goa' => 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?auto=format&fit=crop&w=1200&q=85',

        'jaipur' => 'https://images.unsplash.com/photo-1599661046827-dacff0c0f09a?auto=format&fit=crop&w=1200&q=85',

        'jaipar' => 'https://images.unsplash.com/photo-1599661046827-dacff0c0f09a?auto=format&fit=crop&w=1200&q=85',

        'shimla' => 'https://images.unsplash.com/photo-1597074866923-dc0589150358?auto=format&fit=crop&w=1200&q=85',

        'kashmir' => 'https://images.unsplash.com/photo-1595815771614-ade9d652a65d?auto=format&fit=crop&w=1200&q=85',

        'dwarka' => 'https://images.unsplash.com/photo-1606293926075-69a00dbfde81?auto=format&fit=crop&w=1200&q=85',

        'delhi' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?auto=format&fit=crop&w=1200&q=85',

        'mumbai' => 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?auto=format&fit=crop&w=1200&q=85',

        'kerala' => 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?auto=format&fit=crop&w=1200&q=85',

        'udaipur' => 'https://images.unsplash.com/photo-1590050752117-23a9d7fcf0a5?auto=format&fit=crop&w=1200&q=85',

        'london' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=1200&q=85',

        'paris' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&w=1200&q=85',

        'dubai' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=1200&q=85',
    ];

    // Known destination image first.
    // New destinations use their uploaded image.
    $packageImage = $destinationImages[$destination]
        ?? ($travelPackage->image
            ? asset('storage/' . ltrim($travelPackage->image, '/'))
            : null);
@endphp

<style>
    .details-page {
        max-width: 1050px;
        margin: auto;
    }

    .details-header {
        background: linear-gradient(120deg, #102a56, #2864b8);
        color: white;
        padding: 35px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .details-header h1 {
        font-size: 36px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .destination-image {
        width: 100%;
        height: 430px;
        object-fit: cover;
        border-radius: 16px;
        display: block;
    }

    .image-placeholder {
        width: 100%;
        height: 350px;
        border-radius: 16px;
        background: #e9eff8;
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #344563;
        text-align: center;
        font-size: 18px;
        font-weight: 600;
    }

    .image-placeholder i {
        font-size: 55px;
        margin-bottom: 12px;
    }

    .details-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 5px 22px rgba(0,0,0,.07);
        overflow: hidden;
    }

    .details-card .card-body {
        padding: 30px;
    }

    .info-box {
        background: #f5f8fd;
        padding: 18px;
        border-radius: 12px;
        height: 100%;
    }

    .info-box h6 {
        color: #667085;
        font-size: 14px;
        margin-bottom: 9px;
    }

    .info-box h5 {
        color: #183153;
        font-weight: 700;
        margin-bottom: 0;
    }

    .price-section {
        background: #f0faf5;
        padding: 22px;
        border-radius: 12px;
    }

    .package-price {
        color: #15945b;
        font-size: 30px;
        font-weight: 800;
    }

    .book-btn {
        background: #15945b;
        color: white;
        border: none;
        padding: 13px 30px;
        border-radius: 9px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
    }

    .book-btn:hover {
        background: #107447;
        color: white;
    }

    @media(max-width: 768px) {
        .details-header {
            padding: 25px;
        }

        .details-header h1 {
            font-size: 28px;
        }

        .destination-image {
            height: 250px;
        }

        .details-card .card-body {
            padding: 20px;
        }
    }
</style>

<div class="container py-4 details-page">

    <!-- Back Button -->
    <a href="{{ route('packages.index') }}"
       class="btn btn-outline-primary mb-4">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Packages
    </a>

    <!-- Destination Header -->
    <div class="details-header">

        <h1>{{ $travelPackage->destination }}</h1>

        <p class="mb-0">
            Discover your next amazing destination with Travel Explorer.
        </p>

    </div>

    <!-- Destination Image -->
    <div class="mb-4">

        @if($packageImage)

            <img
                src="{{ $packageImage }}"
                class="destination-image"
                alt="{{ $travelPackage->destination }}"
                onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
            >

            <div class="image-placeholder">
                <i class="bi bi-image"></i>
                Destination Photo Not Available
            </div>

        @else

            <div class="image-placeholder" style="display:flex;">
                <i class="bi bi-image"></i>
                Destination Photo Not Uploaded
            </div>

        @endif

    </div>

    <!-- Package Information -->
    <div class="card details-card">

        <div class="card-body">

            <h3 class="fw-bold mb-4">
                Package Information
            </h3>

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="info-box">
                        <h6>Duration</h6>
                        <h5>{{ $travelPackage->duration_days }} Days</h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <h6>Season</h6>
                        <h5>{{ $travelPackage->season ?? 'All Season' }}</h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <h6>Travel Start Date</h6>
                        <h5>{{ $travelPackage->travel_start_date->format('d M Y') }}</h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <h6>Travel End Date</h6>
                        <h5>{{ $travelPackage->travel_end_date->format('d M Y') }}</h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <h6>Available Seats</h6>
                        <h5>{{ $travelPackage->available_seats }}</h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <h6>Package Status</h6>

                        @if($travelPackage->status == 'active')
                            <span class="badge bg-success fs-6">Active</span>
                        @else
                            <span class="badge bg-secondary fs-6">Inactive</span>
                        @endif

                    </div>
                </div>

            </div>

            <hr class="my-4">

            <!-- Inclusions -->
            <h4 class="fw-bold mb-3">
                <i class="bi bi-check-circle text-success me-2"></i>
                Package Inclusions
            </h4>

            <p class="text-muted">
                {{ $travelPackage->inclusions ?? 'No inclusions added.' }}
            </p>

            <hr class="my-4">

            <!-- Price -->
            <div class="price-section">

                <h6 class="text-muted fw-bold mb-2">
                    Package Price
                </h6>

                <div class="package-price">
                    ₹{{ number_format((float) $travelPackage->price_per_person) }}

                    <small class="text-muted fs-6 fw-normal">
                        / Person
                    </small>
                </div>

            </div>

            <!-- Booking -->
            <div class="mt-4">

                @if($travelPackage->status == 'active' && $travelPackage->available_seats > 0)

                    @if(session()->has('customer_id'))

                        <a href="{{ route('customer.bookings.create', $travelPackage->id) }}"
                           class="book-btn">
                            <i class="bi bi-calendar-check me-2"></i>
                            Book Now
                        </a>

                    @else

                        <a href="{{ route('customer.login') }}"
                           class="btn btn-primary btn-lg">
                            Login to Book
                        </a>

                    @endif

                @elseif($travelPackage->status != 'active')

                    <button class="btn btn-secondary btn-lg" disabled>
                        Package Currently Unavailable
                    </button>

                @else

                    <button class="btn btn-secondary btn-lg" disabled>
                        No Seats Available
                    </button>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection
