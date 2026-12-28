

<?php $__env->startSection('title', 'Reports & Analytics'); ?>
<?php $__env->startSection('heading', 'Reports & Analytics'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $completionRate = $totalBookings > 0
        ? round(($confirmedBookings / $totalBookings) * 100, 1)
        : 0;
?>

<style>
    .report-hero {
        background: linear-gradient(120deg, #0d6efd, #084298);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .report-card {
        background: white;
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.05);
        height: 100%;
        transition: 0.2s;
    }

    .report-card:hover {
        transform: translateY(-3px);
    }

    .report-card .card-body {
        padding: 23px;
    }

    .report-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 25px;
    }

    .report-number {
        font-size: 29px;
        font-weight: 750;
        margin-bottom: 0;
        overflow-wrap: anywhere;
    }

    .report-section {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .report-section .card-header {
        background: white;
        padding: 20px 23px;
        border-bottom: 1px solid #edf0f5;
    }

    .report-section .card-body {
        padding: 24px;
    }

    .status-box {
        padding: 22px;
        border-radius: 12px;
        height: 100%;
    }

    .chart-container {
        position: relative;
        height: 320px;
        width: 100%;
    }

    .report-btn {
        border-radius: 9px;
        padding: 11px 18px;
        font-weight: 600;
    }

    .progress {
        height: 12px;
        border-radius: 20px;
    }

    @media(max-width: 576px) {
        .report-hero {
            padding: 22px;
        }

        .report-number {
            font-size: 24px;
        }

        .chart-container {
            height: 260px;
        }
    }
</style>

<div class="container-fluid">

    <!-- Page Header -->
    <div class="report-hero">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h2 class="fw-bold mb-2">
                    <i class="bi bi-bar-chart-line me-2"></i>
                    Reports & Analytics
                </h2>

                <p class="mb-0 opacity-75">
                    Travel Package Management System Statistics
                </p>
            </div>

            <a href="<?php echo e(route('admin.reports.pdf')); ?>"
               class="btn btn-light text-danger report-btn">

                <i class="bi bi-file-earmark-pdf me-2"></i>
                Download PDF

            </a>

        </div>

    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">

        <!-- Total Customers -->
        <div class="col-md-6 col-xl-4">
            <div class="card report-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Total Customers</p>
                            <h2 class="report-number text-primary">
                                <?php echo e($totalCustomers); ?>

                            </h2>
                            <small class="text-muted">Registered customers</small>
                        </div>

                        <div class="report-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Bookings -->
        <div class="col-md-6 col-xl-4">
            <div class="card report-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Total Bookings</p>
                            <h2 class="report-number text-info">
                                <?php echo e($totalBookings); ?>

                            </h2>
                            <small class="text-muted">All booking records</small>
                        </div>

                        <div class="report-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="col-md-6 col-xl-4">
            <div class="card report-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Total Revenue</p>
                            <h2 class="report-number text-success">
                                ₹<?php echo e(number_format((float) $totalRevenue, 2)); ?>

                            </h2>
                            <small class="text-muted">Confirmed bookings only</small>
                        </div>

                        <div class="report-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-currency-rupee"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Booking Status Report -->
    <div class="card report-section mb-4">

        <div class="card-header">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-pie-chart text-primary me-2"></i>
                Booking Status Report
            </h5>

            <small class="text-muted">
                Overview of all booking statuses
            </small>
        </div>

        <div class="card-body">

            <div class="row g-3">

                <!-- Confirmed -->
                <div class="col-md-4">
                    <div class="status-box bg-success bg-opacity-10">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-success fw-semibold">
                                    Confirmed Bookings
                                </h6>

                                <h2 class="fw-bold text-success mb-0">
                                    <?php echo e($confirmedBookings); ?>

                                </h2>
                            </div>

                            <i class="bi bi-check-circle text-success"
                               style="font-size: 38px;"></i>
                        </div>
                    </div>
                </div>

                <!-- Pending -->
                <div class="col-md-4">
                    <div class="status-box bg-warning bg-opacity-10">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-warning fw-semibold">
                                    Pending Bookings
                                </h6>

                                <h2 class="fw-bold text-warning mb-0">
                                    <?php echo e($pendingBookings); ?>

                                </h2>
                            </div>

                            <i class="bi bi-clock-history text-warning"
                               style="font-size: 38px;"></i>
                        </div>
                    </div>
                </div>

                <!-- Cancelled -->
                <div class="col-md-4">
                    <div class="status-box bg-danger bg-opacity-10">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-danger fw-semibold">
                                    Cancelled Bookings
                                </h6>

                                <h2 class="fw-bold text-danger mb-0">
                                    <?php echo e($cancelledBookings); ?>

                                </h2>
                            </div>

                            <i class="bi bi-x-circle text-danger"
                               style="font-size: 38px;"></i>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Booking Completion Rate -->
    <div class="card report-section mb-4">

        <div class="card-header">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-speedometer2 text-primary me-2"></i>
                Booking Completion Rate
            </h5>

            <small class="text-muted">
                Percentage of confirmed bookings
            </small>
        </div>

        <div class="card-body">

            <div class="d-flex justify-content-between mb-2">
                <span class="fw-semibold">Confirmed Bookings</span>

                <span class="fw-bold text-success">
                    <?php echo e($completionRate); ?>%
                </span>
            </div>

            <div class="progress">
                <div class="progress-bar bg-success"
                     role="progressbar"
                     style="width: <?php echo e($completionRate); ?>%"
                     aria-valuenow="<?php echo e($completionRate); ?>"
                     aria-valuemin="0"
                     aria-valuemax="100">
                </div>
            </div>

        </div>
    </div>

    <!-- Monthly Booking Chart -->
    <div class="card report-section mb-4">

        <div class="card-header">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-bar-chart text-primary me-2"></i>
                Monthly Bookings
            </h5>

            <small class="text-muted">
                Booking activity during the last 6 months
            </small>
        </div>

        <div class="card-body">
            <div class="chart-container">
                <canvas id="monthlyBookingsChart"></canvas>
            </div>
        </div>

    </div>

    <!-- Monthly Revenue Chart -->
    <div class="card report-section mb-4">

        <div class="card-header">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-graph-up-arrow text-success me-2"></i>
                Monthly Revenue
            </h5>

            <small class="text-muted">
                Revenue generated from confirmed bookings
            </small>
        </div>

        <div class="card-body">
            <div class="chart-container">
                <canvas id="monthlyRevenueChart"></canvas>
            </div>
        </div>

    </div>

    <!-- Back Button -->
    <div class="mb-4">
        <a href="<?php echo e(route('admin.dashboard')); ?>"
           class="btn btn-outline-primary report-btn">

            <i class="bi bi-arrow-left me-2"></i>
            Back to Dashboard

        </a>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Monthly Booking Chart
    const bookingLabels = <?php echo json_encode($monthlyLabels, 15, 512) ?>;
    const bookingData = <?php echo json_encode($monthlyBookings, 15, 512) ?>;

    new Chart(document.getElementById('monthlyBookingsChart'), {
        type: 'bar',

        data: {
            labels: bookingLabels,

            datasets: [{
                label: 'Total Bookings',
                data: bookingData,
                backgroundColor: 'rgba(13, 110, 253, 0.75)',
                borderColor: '#0d6efd',
                borderWidth: 1,
                borderRadius: 7,
                maxBarThickness: 55
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Monthly Revenue Chart
    const revenueLabels = <?php echo json_encode($monthlyLabels, 15, 512) ?>;
    const revenueData = <?php echo json_encode($monthlyRevenue, 15, 512) ?>;

    new Chart(document.getElementById('monthlyRevenueChart'), {
        type: 'line',

        data: {
            labels: revenueLabels,

            datasets: [{
                label: 'Monthly Revenue (₹)',
                data: revenueData,
                borderColor: '#198754',
                backgroundColor: 'rgba(25, 135, 84, 0.12)',
                borderWidth: 3,
                fill: true,
                tension: 0.35,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\travel-package-management\resources\views/admin/reports/index.blade.php ENDPATH**/ ?>