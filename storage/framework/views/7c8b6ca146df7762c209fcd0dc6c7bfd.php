

<?php $__env->startSection('title', 'Admin Dashboard'); ?>
<?php $__env->startSection('heading', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    <style>
        .welcome-card {
            background: linear-gradient(135deg, #0d6efd, #084298);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            border: none;
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            height: 100%;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 15px;
        }

        .section-card {
            border: none;
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            margin-bottom: 25px;
        }

        .action-card {
            border: none;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            transition: 0.3s;
            height: 100%;
        }

        .action-card:hover {
            transform: translateY(-5px);
        }

        .action-card a {
            text-decoration: none;
        }

        .table th {
            background: #f8f9fa;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }
    </style>

    <!-- Welcome Section -->
    <div class="welcome-card">

        <h2 class="fw-bold">
            Welcome, <?php echo e(session('admin_name', 'Admin')); ?>!
        </h2>

        <p class="mb-2">
            Here's what's happening with your Travel Explorer today.
        </p>

        <h6 class="mb-0">
            <i class="bi bi-calendar3"></i>
            <?php echo e(now()->format('d M Y')); ?>

        </h6>

    </div>

    <h4 class="fw-bold mb-4">Travel Management Dashboard</h4>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="stat-card bg-white">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>

                <p class="text-muted mb-1">Total Customers</p>

                <h3 class="fw-bold mb-0">
                    <?php echo e($totalCustomers ?? 0); ?>

                </h3>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card bg-white">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>

                <p class="text-muted mb-1">Total Bookings</p>

                <h3 class="fw-bold mb-0">
                    <?php echo e($totalBookings ?? 0); ?>

                </h3>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card bg-white">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-box-seam-fill"></i>
                </div>

                <p class="text-muted mb-1">Total Packages</p>

                <h3 class="fw-bold mb-0">
                    <?php echo e($totalPackages ?? 0); ?>

                </h3>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card bg-white">
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-currency-rupee"></i>
                </div>

                <p class="text-muted mb-1">Total Revenue</p>

                <h3 class="fw-bold mb-0">
                    ₹<?php echo e(number_format($totalRevenue ?? 0, 2)); ?>

                </h3>

                <small class="text-muted">Confirmed bookings only</small>
            </div>
        </div>

    </div>

    <!-- Booking Overview -->
    <div class="section-card bg-white">

        <h5 class="fw-bold mb-4">
            <i class="bi bi-bar-chart-fill text-primary"></i>
            Booking Overview
        </h5>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="p-3 rounded bg-success bg-opacity-10">
                    <p class="text-muted mb-1">Confirmed Bookings</p>
                    <h3 class="fw-bold text-success">
                        <?php echo e($confirmedBookings ?? 0); ?>

                    </h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 rounded bg-warning bg-opacity-10">
                    <p class="text-muted mb-1">Pending Bookings</p>
                    <h3 class="fw-bold text-warning">
                        <?php echo e($pendingBookings ?? 0); ?>

                    </h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 rounded bg-danger bg-opacity-10">
                    <p class="text-muted mb-1">Cancelled Bookings</p>
                    <h3 class="fw-bold text-danger">
                        <?php echo e($cancelledBookings ?? 0); ?>

                    </h3>
                </div>
            </div>

        </div>

    </div>

    <!-- Booking Completion Rate -->
    <div class="section-card bg-white">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-graph-up-arrow text-primary"></i>
            Booking Completion Rate
        </h5>

        <p class="text-muted">
            Confirmed bookings compared to all bookings
        </p>

        <?php
            $completionRate = ($totalBookings ?? 0) > 0
                ? round((($confirmedBookings ?? 0) / $totalBookings) * 100)
                : 0;
        ?>

        <h3 class="fw-bold text-success">
            <?php echo e($completionRate); ?>%
        </h3>

        <div class="progress" style="height: 12px;">
            <div class="progress-bar bg-success"
                 role="progressbar"
                 style="width: <?php echo e($completionRate); ?>%;"
                 aria-valuenow="<?php echo e($completionRate); ?>"
                 aria-valuemin="0"
                 aria-valuemax="100">
            </div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="mb-4">

        <h5 class="fw-bold mb-4">Quick Actions</h5>

        <div class="row g-4">

            <div class="col-md-6 col-lg">
                <div class="action-card bg-white">
                    <div class="text-primary fs-2 mb-3">
                        <i class="bi bi-plus-circle-fill"></i>
                    </div>

                    <a href="<?php echo e(route('admin.packages.create')); ?>"
                       class="text-dark fw-bold">
                        Add Package
                    </a>

                    <p class="text-muted small mb-0 mt-2">
                        Create a new package
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg">
                <div class="action-card bg-white">
                    <div class="text-success fs-2 mb-3">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>

                    <a href="<?php echo e(route('admin.bookings.index')); ?>"
                       class="text-dark fw-bold">
                        Manage Bookings
                    </a>

                    <p class="text-muted small mb-0 mt-2">
                        View customer bookings
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg">
                <div class="action-card bg-white">
                    <div class="text-info fs-2 mb-3">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <a href="<?php echo e(route('admin.customers.index')); ?>"
                       class="text-dark fw-bold">
                        Manage Customers
                    </a>

                    <p class="text-muted small mb-0 mt-2">
                        View all customers
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg">
                <div class="action-card bg-white">
                    <div class="text-warning fs-2 mb-3">
                        <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    </div>

                    <a href="<?php echo e(route('admin.reports.index')); ?>"
                       class="text-dark fw-bold">
                        View Reports
                    </a>

                    <p class="text-muted small mb-0 mt-2">
                        Reports and analytics
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg">
                <div class="action-card bg-white">
                    <div class="text-danger fs-2 mb-3">
                        <i class="bi bi-person-circle"></i>
                    </div>

                    <a href="<?php echo e(route('admin.profile.edit')); ?>"
                       class="text-dark fw-bold">
                        My Profile
                    </a>

                    <p class="text-muted small mb-0 mt-2">
                        Update admin details
                    </p>
                </div>
            </div>

        </div>

    </div>

    <!-- Recent Bookings -->
    <div class="section-card bg-white">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h5 class="fw-bold mb-1">Recent Bookings</h5>
                <p class="text-muted small mb-0">
                    Latest five customer bookings
                </p>
            </div>

            <a href="<?php echo e(route('admin.bookings.index')); ?>"
               class="btn btn-primary btn-sm">
                View All
            </a>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Customer</th>
                        <th>Destination</th>
                        <th>Travel Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $__empty_1 = true; $__currentLoopData = $recentBookings ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <tr>

                            <td class="fw-bold">
                                #<?php echo e($booking->id); ?>

                            </td>

                            <td>
                                <strong>
                                    <?php echo e($booking->user->name ?? 'N/A'); ?>

                                </strong>
                                <br>
                                <small class="text-muted">
                                    <?php echo e($booking->user->email ?? 'N/A'); ?>

                                </small>
                            </td>

                            <td>
                                <?php echo e($booking->travelPackage->destination ?? 'N/A'); ?>

                            </td>

                            <td>
                                <?php echo e($booking->travel_date
                                    ? \Carbon\Carbon::parse($booking->travel_date)->format('d M Y')
                                    : 'N/A'); ?>

                            </td>

                            <td class="fw-bold">
                                ₹<?php echo e(number_format($booking->total_amount, 2)); ?>

                            </td>

                            <td>

                                <?php if($booking->status == 'confirmed'): ?>

                                    <span class="badge bg-success">
                                        Confirmed
                                    </span>

                                <?php elseif($booking->status == 'pending'): ?>

                                    <span class="badge bg-warning text-dark">
                                        Pending
                                    </span>

                                <?php elseif($booking->status == 'cancelled'): ?>

                                    <span class="badge bg-danger">
                                        Cancelled
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-secondary">
                                        <?php echo e(ucfirst($booking->status)); ?>

                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No bookings found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\travel-package-management\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>