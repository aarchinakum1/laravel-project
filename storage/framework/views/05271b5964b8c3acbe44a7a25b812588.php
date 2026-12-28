

<?php $__env->startSection('title', 'Manage Bookings'); ?>
<?php $__env->startSection('heading', 'Manage Bookings'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .booking-header {
        background: linear-gradient(135deg, #0d6efd, #084298);
        color: white;
        padding: 28px;
        border-radius: 15px;
        margin-bottom: 25px;
    }

    .booking-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
    }

    .booking-card .card-body {
        padding: 22px;
    }

    .stat-number {
        font-size: 30px;
        font-weight: 700;
    }

    .table th {
        background: #eef2ff;
        color: #334155;
        font-size: 13px;
        white-space: nowrap;
        padding: 14px;
    }

    .table td {
        vertical-align: middle;
        font-size: 14px;
        padding: 14px;
    }

    .status-badge {
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .pending {
        background: #fff3cd;
        color: #856404;
    }

    .confirmed {
        background: #d1e7dd;
        color: #0f5132;
    }

    .cancelled {
        background: #f8d7da;
        color: #842029;
    }

    .filter-input {
        border-radius: 8px;
        padding: 10px;
    }

    .table-action {
        border-radius: 7px;
    }
</style>

<div class="container-fluid">

    <!-- Header -->
    <div class="booking-header">

        <h3 class="fw-bold mb-2">
            <i class="bi bi-calendar-check"></i>
            Manage Bookings
        </h3>

        <p class="mb-0">
            View, manage and update customer travel bookings.
        </p>

    </div>

    <!-- Statistics -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card booking-card">
                <div class="card-body">
                    <div class="text-muted small">
                        Total Bookings
                    </div>

                    <div class="stat-number text-primary">
                        <?php echo e($bookings->total()); ?>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card booking-card">
                <div class="card-body">
                    <div class="text-muted small">
                        Current Page Records
                    </div>

                    <div class="stat-number text-success">
                        <?php echo e($bookings->count()); ?>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card booking-card">
                <div class="card-body">
                    <div class="text-muted small">
                        Total Pages
                    </div>

                    <div class="stat-number text-dark">
                        <?php echo e($bookings->lastPage()); ?>

                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Search and Filters -->
    <div class="card booking-card mb-4">

        <div class="card-body">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-funnel text-primary"></i>
                Search & Filter Bookings
            </h5>

            <form action="<?php echo e(route('admin.bookings.index')); ?>"
                  method="GET">

                <div class="row g-3">

                    <div class="col-md-4">

                        <label class="form-label">
                            Search
                        </label>

                        <input type="text"
                               name="search"
                               class="form-control filter-input"
                               placeholder="Customer, email or package..."
                               value="<?php echo e(request('search')); ?>">

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Booking Status
                        </label>

                        <select name="status"
                                class="form-select filter-input">

                            <option value="">
                                All Status
                            </option>

                            <option value="pending"
                                <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>
                                Pending
                            </option>

                            <option value="confirmed"
                                <?php echo e(request('status') == 'confirmed' ? 'selected' : ''); ?>>
                                Confirmed
                            </option>

                            <option value="cancelled"
                                <?php echo e(request('status') == 'cancelled' ? 'selected' : ''); ?>>
                                Cancelled
                            </option>

                        </select>

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Travel Date
                        </label>

                        <input type="date"
                               name="travel_date"
                               class="form-control filter-input"
                               value="<?php echo e(request('travel_date')); ?>">

                    </div>

                    <div class="col-md-2 d-flex align-items-end">

                        <button type="submit"
                                class="btn btn-primary w-100">

                            <i class="bi bi-search"></i>
                            Search

                        </button>

                    </div>

                </div>

                <div class="mt-3">

                    <a href="<?php echo e(route('admin.bookings.index')); ?>"
                       class="btn btn-outline-secondary btn-sm">

                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset Filters

                    </a>

                </div>

            </form>

        </div>

    </div>

    <!-- All Bookings -->
    <div class="card booking-card">

        <div class="card-header bg-white border-0 p-3">

            <h5 class="fw-bold mb-0">

                <i class="bi bi-list-ul text-primary"></i>
                All Customer Bookings

            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>
                            <th>Booking ID</th>
                            <th>Customer</th>
                            <th>Package</th>
                            <th>Travel Date</th>
                            <th>People</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                            <tr>

                                <!-- Booking ID -->
                                <td>
                                    <strong>
                                        #<?php echo e($booking->id); ?>

                                    </strong>
                                </td>

                                <!-- Customer Details -->
                                <td>

                                    <strong>
                                        <?php echo e($booking->user?->name ?? 'N/A'); ?>

                                    </strong>

                                    <br>

                                    <small class="text-muted">
                                        <?php echo e($booking->user?->email ?? 'N/A'); ?>

                                    </small>

                                </td>

                                <!-- Package -->
                                <td>
                                    <strong>
                                        <?php echo e($booking->travelPackage?->destination ?? 'N/A'); ?>

                                    </strong>
                                </td>

                                <!-- Travel Date -->
                                <td>
                                    <?php echo e($booking->travel_date
                                        ? $booking->travel_date->format('d M Y')
                                        : 'N/A'); ?>

                                </td>

                                <!-- People -->
                                <td>
                                    <?php echo e($booking->number_of_people); ?>

                                </td>

                                <!-- Amount -->
                                <td class="fw-bold">
                                    ₹<?php echo e(number_format((float) $booking->total_amount, 2)); ?>

                                </td>

                                <!-- Status -->
                                <td>

                                    <?php
                                        $status = strtolower($booking->status ?? 'pending');
                                    ?>

                                    <span class="status-badge <?php echo e(in_array($status, ['pending', 'confirmed', 'cancelled']) ? $status : 'pending'); ?>">

                                        <?php echo e(ucfirst($status)); ?>


                                    </span>

                                </td>

                                <!-- Action -->
                                <td>

                                    <a href="<?php echo e(route('admin.bookings.show', $booking->id)); ?>"
                                       class="btn btn-sm btn-primary table-action">

                                        <i class="bi bi-eye"></i>
                                        View

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr>

                                <td colspan="8"
                                    class="text-center py-5">

                                    <i class="bi bi-calendar-x fs-1 text-muted"></i>

                                    <h5 class="mt-3">
                                        No Bookings Found
                                    </h5>

                                    <p class="text-muted mb-0">
                                        No customer bookings match your search.
                                    </p>

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">

                <small class="text-muted mb-2">

                    Showing <?php echo e($bookings->firstItem() ?? 0); ?>

                    to <?php echo e($bookings->lastItem() ?? 0); ?>

                    of <?php echo e($bookings->total()); ?> bookings

                </small>

                <?php echo e($bookings->links('pagination::bootstrap-5')); ?>


            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\travel-package-management\resources\views/admin/bookings/index.blade.php ENDPATH**/ ?>