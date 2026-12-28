
@extends('layouts.admin')

@section('title', 'Admin Dashboard - ' . config('app.name'))
@section('heading', 'Admin Dashboard')

@section('content')

<!-- Dashboard Statistics -->
<div class="row mb-4">

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Customers</h6>
                <h2 class="fw-bold text-primary">{{ $totalCustomers }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Bookings</h6>
                <h2 class="fw-bold text-info">{{ $totalBookings }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Revenue</h6>
                <h2 class="fw-bold text-success">
                    ₹{{ number_format((float) $totalRevenue, 2) }}
                </h2>
                <small class="text-muted">Confirmed bookings only</small>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-muted">Pending Bookings</h6>
                <h2 class="fw-bold text-warning">{{ $pendingBookings }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-muted">Confirmed Bookings</h6>
                <h2 class="fw-bold text-success">{{ $confirmedBookings }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-muted">Cancelled Bookings</h6>
                <h2 class="fw-bold text-danger">{{ $cancelledBookings }}</h2>
            </div>
        </div>
    </div>

</div>

<hr class="my-4">

<!-- Booking Report Chart -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">

        <h4 class="fw-bold mb-3">Monthly Booking Report</h4>

        <canvas id="bookingChart" height="100"></canvas>

    </div>
</div>

<!-- Chart Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const bookingLabels = @json($monthlyBookingLabels);
    const bookingCounts = @json($monthlyBookingCounts);

    const chartContext = document.getElementById('bookingChart');

    new Chart(chartContext, {
        type: 'bar',

        data: {
            labels: bookingLabels,

            datasets: [{
                label: 'Total Bookings',
                data: bookingCounts,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgb(54, 162, 235)',
                borderWidth: 1,
                borderRadius: 6
            }]
        },

        options: {
            responsive: true,

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            },

            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });
</script>

<hr class="my-4">

<!-- Package Management -->
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">

    <div>
        <h4 class="fw-bold mb-3">Manage Travel Packages</h4>

        <a href="{{ route('admin.packages.create') }}"
           class="btn btn-primary">
            Add Package
        </a>

        <a href="{{ route('admin.bookings.index') }}"
           class="btn btn-success ms-2">
            Manage Bookings
        </a>
    </div>

    <span class="text-muted small">
        Total packages:
        <strong>{{ $packages->total() }}</strong>
    </span>

</div>

<!-- Packages Table -->
<div class="card shadow-sm border-0">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Destination</th>
                    <th>Duration</th>
                    <th>Dates / Season</th>
                    <th>Price</th>
                    <th>Seats</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($packages as $package)

                    <tr>
                        <td>#{{ $package->id }}</td>

                        <td class="fw-semibold">
                            {{ $package->destination }}
                        </td>

                        <td>
                            {{ $package->duration_days }} Days
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($package->travel_start_date)->format('d M Y') }}
                            -
                            {{ \Carbon\Carbon::parse($package->travel_end_date)->format('d M Y') }}

                            @if($package->season)
                                <br>
                                <span class="badge bg-light text-dark">
                                    {{ $package->season }}
                                </span>
                            @endif
                        </td>

                        <td class="fw-bold text-primary">
                            ₹{{ number_format((float) $package->price_per_person, 2) }}
                        </td>

                        <td>{{ $package->available_seats }}</td>

                        <td>
                            <span class="badge {{ $package->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($package->status) }}
                            </span>
                        </td>

                        <td class="text-end">

                            <a href="{{ route('admin.packages.edit', $package->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.packages.destroy', $package->id) }}"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to delete this package?')">
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            No packages found. Click Add Package to create your first package.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<div class="mt-3">
    {{ $packages->links('pagination::bootstrap-5') }}
</div>

@endsection
