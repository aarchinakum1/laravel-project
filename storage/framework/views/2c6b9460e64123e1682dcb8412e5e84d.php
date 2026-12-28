

<?php $__env->startSection('title', 'Booking Details'); ?>
<?php $__env->startSection('heading', 'Booking Details'); ?>

<?php $__env->startSection('content'); ?>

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
                    Booking #<?php echo e($booking->id); ?> information
                </p>
            </div>

            <a href="<?php echo e(route('admin.bookings.index')); ?>"
               class="btn btn-light mt-3 mt-md-0">
                <i class="bi bi-arrow-left"></i> Back to Bookings
            </a>
        </div>
    </div>

    <!-- Alerts -->
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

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
                                #<?php echo e($booking->id); ?>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-label">Booking Status</div>
                            <div class="detail-value">
                                <?php if($booking->status == 'confirmed'): ?>
                                    <span class="badge bg-success">Confirmed</span>
                                <?php elseif($booking->status == 'cancelled'): ?>
                                    <span class="badge bg-danger">Cancelled</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-label">Travel Date</div>
                            <div class="detail-value">
                                <?php echo e($booking->travel_date ? $booking->travel_date->format('d M Y') : 'N/A'); ?>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-label">Number of People</div>
                            <div class="detail-value">
                                <?php echo e($booking->number_of_people); ?>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-label">Booking Created</div>
                            <div class="detail-value">
                                <?php echo e($booking->created_at ? $booking->created_at->format('d M Y') : 'N/A'); ?>

                            </div>
                        </div>

                    </div>

                    <div class="amount-box">
                        <div class="detail-label">Total Booking Amount</div>
                        <h3>₹<?php echo e(number_format((float) $booking->total_amount, 2)); ?></h3>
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

                    <?php if($booking->user): ?>

                        <div class="detail-label">Customer Name</div>
                        <div class="detail-value">
                            <?php echo e($booking->user->name); ?>

                        </div>

                        <div class="detail-label">Email Address</div>
                        <div class="detail-value">
                            <?php echo e($booking->user->email); ?>

                        </div>

                        <div class="detail-label">Customer ID</div>
                        <div class="detail-value">
                            <?php echo e($booking->user->id); ?>

                        </div>

                    <?php else: ?>

                        <div class="alert alert-warning mb-0">
                            Customer information not available.
                        </div>

                    <?php endif; ?>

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

                    <?php if($booking->travelPackage): ?>

                        <div class="detail-label">Destination</div>
                        <div class="detail-value">
                            <?php echo e($booking->travelPackage->destination); ?>

                        </div>

                        <div class="detail-label">Duration</div>
                        <div class="detail-value">
                            <?php echo e($booking->travelPackage->duration_days); ?> Days
                        </div>

                        <div class="detail-label">Season</div>
                        <div class="detail-value">
                            <?php echo e($booking->travelPackage->season); ?>

                        </div>

                        <div class="detail-label">Price Per Person</div>
                        <div class="detail-value">
                            ₹<?php echo e(number_format((float) $booking->travelPackage->price_per_person, 2)); ?>

                        </div>

                    <?php else: ?>

                        <div class="alert alert-warning mb-0">
                            Travel package information not available.
                        </div>

                    <?php endif; ?>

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

                    <form action="<?php echo e(route('admin.bookings.updateStatus', $booking->id)); ?>"
                          method="POST">

                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Select Booking Status
                            </label>

                            <select name="status" class="form-select" required>

                                <option value="pending"
                                    <?php echo e($booking->status == 'pending' ? 'selected' : ''); ?>>
                                    Pending
                                </option>

                                <option value="confirmed"
                                    <?php echo e($booking->status == 'confirmed' ? 'selected' : ''); ?>>
                                    Confirmed
                                </option>

                                <option value="cancelled"
                                    <?php echo e($booking->status == 'cancelled' ? 'selected' : ''); ?>>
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

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\travel-package-management\resources\views/admin/bookings/show.blade.php ENDPATH**/ ?>