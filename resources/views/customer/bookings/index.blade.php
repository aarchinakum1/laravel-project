@extends('layouts.admin')

@section('title', 'Manage Customers')
@section('heading', 'Manage Customers')

@section('content')

<div class="container-fluid">

    <!-- Customer Statistics -->
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Registered Customers</h6>
                    <h2 class="fw-bold text-primary">
                        {{ $totalCustomers }}
                    </h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Customer List -->
    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                <h4 class="fw-bold mb-2">Customer List</h4>

                <a href="{{ route('admin.dashboard') }}"
                   class="btn btn-secondary btn-sm">
                    Back to Dashboard
                </a>

            </div>

            <!-- Search Customer -->
            <form action="{{ route('admin.customers.index') }}"
                  method="GET"
                  class="mb-3">

                <div class="input-group">

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search by customer name or email..."
                           value="{{ request('search') }}">

                    <button type="submit" class="btn btn-primary">
                        Search
                    </button>

                    <a href="{{ route('admin.customers.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>

                </div>

            </form>

            <!-- Customers Table -->
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Customer Name</th>
                            <th>Email Address</th>
                            <th>Total Bookings</th>
                            <th>Registered Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($customers as $customer)

                            <tr>

                                <td>#{{ $customer->id }}</td>

                                <td class="fw-semibold">
                                    {{ $customer->name }}
                                </td>

                                <td>
                                    {{ $customer->email }}
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $customer->bookings_count }}
                                    </span>
                                </td>

                                <td>
                                    {{ $customer->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <!-- View Details -->
                                        <a href="{{ route('admin.customers.show', $customer->id) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            View Details
                                        </a>

                                        <!-- Delete Customer -->
                                        <form action="{{ route('admin.customers.destroy', $customer->id) }}"
                                              method="POST"
                                              class="delete-customer-form">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-4">
                                    No customers found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $customers->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.delete-customer-form').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            if (!confirm('Are you sure you want to delete this customer and all related bookings?')) {
                event.preventDefault();
            }

        });

    });
</script>
@endpush
