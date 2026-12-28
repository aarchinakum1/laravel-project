

<?php $__env->startSection('title', 'Manage Customers'); ?>
<?php $__env->startSection('heading', 'Manage Customers'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .customer-header {
        background: linear-gradient(135deg, #0d6efd, #084298);
        color: white;
        padding: 28px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .customer-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
    }

    .customer-card .card-body {
        padding: 22px;
    }

    .table thead th {
        background: #f1f5fb;
        color: #344767;
        font-size: 13px;
        white-space: nowrap;
        padding: 15px;
    }

    .table tbody td {
        padding: 15px;
        font-size: 14px;
    }

    .filter-label {
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .form-control {
        border-radius: 9px;
        padding: 10px 12px;
    }

    .btn {
        border-radius: 8px;
    }

    .customer-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #e7f0ff;
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 17px;
    }
</style>

<div class="container-fluid">

    <!-- Header -->
    <div class="customer-header">
        <h3 class="fw-bold mb-2">Manage Customers</h3>
        <p class="mb-0 opacity-75">
            View, search and manage registered customers.
        </p>
    </div>

    <!-- Success Message -->
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Search Card -->
    <div class="card customer-card mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-search text-primary me-2"></i>
                Search Customers
            </h5>

            <form action="<?php echo e(route('admin.customers.index')); ?>" method="GET">

                <div class="row align-items-end">

                    <div class="col-md-9 mb-3">
                        <label class="filter-label">Customer Name / Email</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Enter customer name or email"
                            value="<?php echo e(request('search')); ?>">
                    </div>

                    <div class="col-md-3 mb-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i>
                            Search
                        </button>
                    </div>

                </div>

                <a href="<?php echo e(route('admin.customers.index')); ?>"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Reset Search
                </a>

            </form>

        </div>
    </div>

    <!-- Customer Count -->
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card customer-card">
                <div class="card-body d-flex align-items-center">

                    <div class="rounded-3 bg-primary bg-opacity-10 p-3 me-3">
                        <i class="bi bi-people-fill text-primary fs-3"></i>
                    </div>

                    <div>
                        <p class="text-muted mb-1">Total Customers</p>
                        <h3 class="fw-bold mb-0">
                            <?php echo e($customers->total()); ?>

                        </h3>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- Customers Table -->
    <div class="card customer-card">

        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-1">All Customers</h5>
            <p class="text-muted small mb-0">
                Customer details and booking information.
            </p>
        </div>

        <div class="card-body pt-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Email Address</th>
                            <th>Total Bookings</th>
                            <th>Registered Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                            <tr>

                                <td>
                                    <div class="d-flex align-items-center gap-3">

                                        <div class="customer-avatar">
                                            <?php echo e(strtoupper(substr($customer->name, 0, 1))); ?>

                                        </div>

                                        <div>
                                            <div class="fw-bold">
                                                <?php echo e($customer->name); ?>

                                            </div>
                                            <small class="text-muted">
                                                Customer #<?php echo e($customer->id); ?>

                                            </small>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <?php echo e($customer->email); ?>

                                </td>

                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                        <?php echo e($customer->bookings_count ?? $customer->bookings->count()); ?>

                                        Bookings
                                    </span>
                                </td>

                                <td>
                                    <?php echo e($customer->created_at
                                        ? $customer->created_at->format('d M Y')
                                        : 'N/A'); ?>

                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="<?php echo e(route('admin.customers.show', $customer->id)); ?>"
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-eye me-1"></i>
                                            View
                                        </a>

                                        <form
                                            action="<?php echo e(route('admin.customers.destroy', $customer->id)); ?>"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this customer?')">

                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>

                                            <button type="submit"
                                                    class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-trash me-1"></i>
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr>
                                <td colspan="5" class="text-center py-5">

                                    <i class="bi bi-people text-muted fs-1"></i>

                                    <h6 class="fw-bold mt-3">
                                        No Customers Found
                                    </h6>

                                    <p class="text-muted mb-0">
                                        No customers match your search.
                                    </p>

                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="mt-3">
                <?php echo e($customers->appends(request()->query())->links()); ?>

            </div>

        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\travel-package-management\resources\views/admin/customers/index.blade.php ENDPATH**/ ?>