

<?php $__env->startSection('title', 'Manage Travel Packages - Travel Explorer'); ?>
<?php $__env->startSection('heading', 'Manage Travel Packages'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .packages-page {
        color: #183153;
    }

    .page-banner {
        background: linear-gradient(120deg, #0d6efd, #174ea6);
        border-radius: 16px;
        padding: 25px;
        color: white;
        margin-bottom: 25px;
    }

    .package-summary {
        background: white;
        border: 1px solid #e8eef7;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 22px;
        box-shadow: 0 4px 15px rgba(20, 50, 90, 0.05);
    }

    .package-table-card {
        background: white;
        border: 1px solid #e8eef7;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(20, 50, 90, 0.05);
    }

    .package-table-card .card-header {
        background: white;
        padding: 20px;
        border-bottom: 1px solid #edf1f7;
    }

    .package-table thead th {
        background: #f3f7fd;
        color: #60728b;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 16px 14px;
        white-space: nowrap;
    }

    .package-table tbody td {
        padding: 16px 14px;
        vertical-align: middle;
        font-size: 14px;
    }

    .package-table tbody tr:hover {
        background: #f8fbff;
    }

    .package-name {
        font-weight: 700;
        color: #183153;
        text-transform: capitalize;
    }

    .package-id {
        color: #718096;
        font-weight: 600;
    }

    .price-text {
        color: #0d6efd;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-active,
    .status-inactive {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-active {
        background: #e5f7ee;
        color: #198754;
    }

    .status-inactive {
        background: #ffe9e9;
        color: #dc3545;
    }

    .add-package-btn {
        background: white;
        color: #0d6efd;
        border: none;
        padding: 11px 18px;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 700;
        display: inline-block;
    }

    .add-package-btn:hover {
        background: #edf4ff;
        color: #084298;
    }

    .action-btn {
        border-radius: 7px;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: 600;
    }

    .section-title {
        color: #183153;
        font-weight: 700;
    }

    @media(max-width: 768px) {
        .page-banner {
            padding: 20px;
        }

        .package-table thead th,
        .package-table tbody td {
            padding: 12px;
        }
    }
</style>

<div class="packages-page">

    <!-- Page Banner -->
    <div class="page-banner d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>
            <h3 class="fw-bold mb-2">
                <i class="bi bi-globe-asia-australia me-2"></i>
                Manage Travel Packages
            </h3>

            <p class="mb-0 opacity-75">
                Add, update and manage all your travel destinations.
            </p>
        </div>

        <a href="<?php echo e(route('admin.packages.create')); ?>"
           class="add-package-btn">
            <i class="bi bi-plus-circle me-1"></i>
            Add New Package
        </a>

    </div>


    <!-- Success Message -->
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php echo e(session('success')); ?>


            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    <?php endif; ?>


    <!-- Error Message -->
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            <?php echo e(session('error')); ?>


            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    <?php endif; ?>


    <!-- Total Packages -->
    <div class="package-summary d-flex align-items-center gap-3">

        <div class="rounded-3 p-3"
             style="background:#e8f1ff;color:#0d6efd;font-size:25px;">
            <i class="bi bi-briefcase-fill"></i>
        </div>

        <div>
            <div class="text-muted small">
                Total Travel Packages
            </div>

            <h3 class="fw-bold mb-0">
                <?php echo e($packages->total()); ?>

            </h3>
        </div>

    </div>


    <!-- Packages Table -->
    <div class="package-table-card">

        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>
                <h5 class="section-title mb-1">
                    All Travel Packages
                </h5>

                <small class="text-muted">
                    Manage your available travel destinations and prices.
                </small>
            </div>

            <span class="badge bg-primary rounded-pill px-3 py-2">
                <?php echo e($packages->count()); ?> Showing
            </span>

        </div>


        <div class="table-responsive">

            <table class="table table-hover package-table mb-0">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Destination</th>
                        <th>Duration</th>
                        <th>Travel Dates</th>
                        <th>Season</th>
                        <th>Price / Person</th>
                        <th>Available Seats</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>


                <tbody>

                    <?php $__empty_1 = true; $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <tr>

                            <td>
                                <span class="package-id">
                                    #<?php echo e($package->id); ?>

                                </span>
                            </td>


                            <td>
                                <span class="package-name">
                                    <?php echo e($package->destination); ?>

                                </span>
                            </td>


                            <td>
                                <i class="bi bi-clock text-primary me-1"></i>
                                <?php echo e($package->duration_days); ?> Days
                            </td>


                            <td>
                                <div class="fw-semibold">
                                    <?php echo e($package->travel_start_date->format('d M Y')); ?>

                                </div>

                                <small class="text-muted">
                                    to
                                    <?php echo e($package->travel_end_date->format('d M Y')); ?>

                                </small>
                            </td>


                            <td>
                                <span class="badge bg-light text-dark border">
                                    <?php echo e($package->season ?? 'Any Season'); ?>

                                </span>
                            </td>


                            <td>
                                <span class="price-text">
                                    ₹<?php echo e(number_format($package->price_per_person, 2)); ?>

                                </span>
                            </td>


                            <td>
                                <i class="bi bi-people text-primary me-1"></i>
                                <?php echo e($package->available_seats); ?>

                            </td>


                            <td>
                                <?php if($package->status === 'active'): ?>

                                    <span class="status-active">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        Active
                                    </span>

                                <?php else: ?>

                                    <span class="status-inactive">
                                        <i class="bi bi-x-circle-fill me-1"></i>
                                        Inactive
                                    </span>

                                <?php endif; ?>
                            </td>


                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-2">

                                    <a href="<?php echo e(route('admin.packages.edit', $package->id)); ?>"
                                       class="btn btn-sm btn-outline-primary action-btn">

                                        <i class="bi bi-pencil-square"></i>
                                        Edit

                                    </a>


                                    <form action="<?php echo e(route('admin.packages.destroy', $package->id)); ?>"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this package?');">

                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger action-btn">

                                            <i class="bi bi-trash"></i>
                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>

                            <td colspan="9" class="text-center py-5">

                                <i class="bi bi-globe2 text-muted"
                                   style="font-size:45px;">
                                </i>

                                <h5 class="fw-bold mt-3">
                                    No Travel Packages Found
                                </h5>

                                <p class="text-muted">
                                    Start by adding your first travel package.
                                </p>

                                <a href="<?php echo e(route('admin.packages.create')); ?>"
                                   class="btn btn-primary">

                                    <i class="bi bi-plus-circle me-1"></i>
                                    Add Package

                                </a>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- Pagination -->
        <?php if($packages->hasPages()): ?>

            <div class="card-footer bg-white border-0 p-3">

                <?php echo e($packages->links('pagination::bootstrap-5')); ?>


            </div>

        <?php endif; ?>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\travel-package-management\resources\views/admin/packages/index.blade.php ENDPATH**/ ?>