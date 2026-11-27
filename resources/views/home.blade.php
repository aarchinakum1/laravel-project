@extends('layouts.app')

@section('title', 'Home - ' . config('app.name'))

@section('content')
<div class="hero rounded-4 mb-5">
    <div class="container text-center">
        <h1>Discover Your Next Journey</h1>
        <p class="lead mb-4">
            Browse carefully planned travel packages with clear details on destination,
            duration, price per person and available seats.
        </p>
        <a href="{{ route('packages.index') }}" class="btn btn-light btn-lg">
            <i class="bi bi-search"></i> Explore Packages
        </a>
    </div>
</div>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <h2 class="section-title mb-1">Featured Packages</h2>
            <p class="text-muted mb-0">A quick look at our active travel packages.</p>
        </div>
        <a href="{{ route('packages.index') }}" class="text-decoration-none small">View all →</a>
    </div>

    <div class="row g-4">
        @forelse ($packages as $package)
            <div class="col-md-4">
                <div class="card card-package h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-primary">{{ $package->duration_days }} Days</span>
                            <span class="badge bg-light text-dark">{{ $package->season ?: 'Fixed dates' }}</span>
                        </div>
                        <h5 class="card-title fw-bold">{{ $package->destination }}</h5>
                        <p class="card-text text-muted small">
                            {{ \Illuminate\Support\Str::limit($package->inclusions, 90) }}
                        </p>
                        <p class="fw-bold text-primary mb-1">
                            ₹{{ number_format($package->price_per_person, 2) }}
                            <small class="text-muted fw-normal">/ person</small>
                        </p>
                        <p class="small text-muted mb-3">
                            <i class="bi bi-people"></i> {{ $package->available_seats }} seats available
                        </p>
                        <a href="{{ route('packages.show', $package) }}" class="btn btn-outline-primary btn-sm w-100">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No active packages have been added yet.</div>
            </div>
        @endforelse
    </div>
</section>

<section class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card h-100 text-center p-4">
            <i class="bi bi-search display-6 text-primary"></i>
            <h6 class="mt-3 fw-bold">Easy Search</h6>
            <p class="small text-muted mb-0">Find packages by destination, duration or price range.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 text-center p-4">
            <i class="bi bi-list-check display-6 text-primary"></i>
            <h6 class="mt-3 fw-bold">Clear Details</h6>
            <p class="small text-muted mb-0">See inclusions, travel dates, season and seats at a glance.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 text-center p-4">
            <i class="bi bi-gear display-6 text-primary"></i>
            <h6 class="mt-3 fw-bold">Simple Management</h6>
            <p class="small text-muted mb-0">Staff can add, edit and delete packages from the admin panel.</p>
        </div>
    </div>
</section>
@endsection