@extends('layouts.admin')

@section('title', 'Admin Dashboard - ' . config('app.name'))
@section('heading', 'Package Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.packages.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Package
    </a>
    <span class="text-muted small">
        Total packages:
        <strong>
            @if (method_exists($packages, 'total'))
                {{ $packages->total() }}
            @else
                {{ $packages->count() }}
            @endif
        </strong>
    </span>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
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
                @forelse ($packages as $package)
                    <tr>
                        <td>#{{ $package->id }}</td>
                        <td class="fw-semibold">{{ $package->destination }}</td>
                        <td>{{ $package->duration_days }} days</td>
                        <td>
                            @if ($package->season)
                                <span class="badge bg-light text-dark">{{ $package->season }}</span>
                            @elseif ($package->travel_start_date)
                                <small>{{ \Carbon\Carbon::parse($package->travel_start_date)->format('d M Y') }}</small>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="fw-bold text-primary">₹{{ number_format($package->price_per_person, 2) }}</td>
                        <td>{{ $package->available_seats }}</td>
                        <td>
                            <span class="badge {{ $package->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($package->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form method="POST" action="{{ route('admin.packages.destroy', $package->id) }}" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            No packages found. Click “Add Package” to create the first one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if (method_exists($packages, 'links'))
    <div class="mt-3">{{ $packages->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
