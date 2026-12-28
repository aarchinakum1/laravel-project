@extends('layouts.admin')

@section('title', 'Booking Details')
@section('heading', 'Booking Details')

@section('content')

<style>
    .booking-hero {
        background: linear-gradient(135deg, #0d6efd, #084298);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .detail-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.07);
        margin-bottom: 25px;
        overflow: hidden;
    }

    .detail-card .card-header {
        background: #f8f9fa;
        font-weight: 600;
        padding: 16px 20px;
        border-bottom: 1px solid #eee;
    }

    .detail-card .card-body {
        padding: 22px;
    }

    .detail-label {
        color: #6c757d;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .detail-value {
        font-size: 16px;
        font-weight: 600;
        color: #212529;
        margin-bottom: 18px;
        overflow-wrap: anywhere;
    }

    .amount-box {
        background: #eaf2ff;
        padding: 18px;
        border-radius: 12px;
        text-align: center;
    }

    .amount-box h3 {
        color: #0d6efd;
        font-weight: 700;
        margin: 5px 0 0;
    }
</style>

<div class="container-fluid">

    <!-- Header -->
    <div class="booking-hero">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h2 class="mb-2">Booking Details</h2>
                <p class="mb-0">
                    Booking #{{ $booking->id }} information
                </p>
            </div>

            <a href="{{ route('admin.bookings.index') }}"
               class="btn btn-light mt-3 mt-md-0">
                <i class="bi bi-arrow-left"></i> Back to Bookings
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        <!-- Booking Information -->
        <div class="col-lg-6">

            <div class="card detail-card">
                <div class="card-header">
                    <i class="bi bi-calendar-check me-2"></i>
                    Booking Information
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6">
                            <div class="detail-label">Booking ID</div>
                            <div class="detail-value">
                                #{{ $booking->id }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-label">Booking Status</div>
                            <div class="detail-value">
                                @if($booking->status == 'confirmed')
                                    <span class="badge bg-success">Confirmed</span>
                                @elseif($booking->status == 'cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-label">Travel Date</div>
                            <div class="detail-value">
                                {{ $booking->travel_date ? $booking->travel_date->format('d M Y') : 'N/A' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-label">Number of People</div>
                            <div class="detail-value">
                                {{ $booking->number_of_people }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-label">Booking Created</div>
                            <div class="detail-value">
                                {{ $booking->created_at ? $booking->created_at->format('d M Y') : 'N/A' }}
                            </div>
                        </div>

                    </div>

                    <div class="amount-box">
                        <div class="detail-label">Total Booking Amount</div>
                        <h3>₹{{ number_format((float) $booking->total_amount, 2) }}</h3>
                    </div>

                </div>
            </div>

        </div>

        <!-- Customer Information -->
        <div class="col-lg-6">

            <div class="card detail-card">
                <div class="card-header">
                    <i class="bi bi-person-circle me-2"></i>
                    Customer Information
                </div>

                <div class="card-body">

                    @if($booking->user)

                        <div class="detail-label">Customer Name</div>
                        <div class="detail-value">
                            {{ $booking->user->name }}
                        </div>

                        <div class="detail-label">Email Address</div>
                        <div class="detail-value">
                            {{ $booking->user->email }}
                        </div>

                        <div class="detail-label">Customer ID</div>
                        <div class="detail-value">
                            {{ $booking->user->id }}
                        </div>

                    @else

                        <div class="alert alert-warning mb-0">
                            Customer information not available.
                        </div>

                    @endif

                </div>
            </div>

        </div>

        <!-- Travel Package Information -->
        <div class="col-lg-6">

            <div class="card detail-card">
                <div class="card-header">
                    <i class="bi bi-globe me-2"></i>
                    Travel Package Information
                </div>

                <div class="card-body">

                    @if($booking->travelPackage)

                        <div class="detail-label">Destination</div>
                        <div class="detail-value">
                            {{ $booking->travelPackage->destination }}
                        </div>

                        <div class="detail-label">Duration</div>
                        <div class="detail-value">
                            {{ $booking->travelPackage->duration_days }} Days
                        </div>

                        <div class="detail-label">Season</div>
                        <div class="detail-value">
                            {{ $booking->travelPackage->season }}
                        </div>

                        <div class="detail-label">Price Per Person</div>
                        <div class="detail-value">
                            ₹{{ number_format((float) $booking->travelPackage->price_per_person, 2) }}
                        </div>

                    @else

                        <div class="alert alert-warning mb-0">
                            Travel package information not available.
                        </div>

                    @endif

                </div>
            </div>

        </div>

        <!-- Update Booking Status -->
        <div class="col-lg-6">

            <div class="card detail-card">
                <div class="card-header">
                    <i class="bi bi-pencil-square me-2"></i>
                    Update Booking Status
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Select Booking Status
                            </label>

                            <select name="status" class="form-select" required>

                                <option value="pending"
                                    {{ $booking->status == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="confirmed"
                                    {{ $booking->status == 'confirmed' ? 'selected' : '' }}>
                                    Confirmed
                                </option>

                                <option value="cancelled"
                                    {{ $booking->status == 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>

                            </select>

                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle me-1"></i>
                            Update Status
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection
