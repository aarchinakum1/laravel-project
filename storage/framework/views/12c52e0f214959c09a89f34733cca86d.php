

<?php $__env->startSection('title', 'Customer Details'); ?>
<?php $__env->startSection('heading', 'Customer Details'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .customer-header {
        background: linear-gradient(135deg, #0d6efd, #084298);
        color: white;
        padding: 28px;
        border-radius: 15px;
        margin-bottom: 25px;
    }

    .detail-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,.06);
        height: 100%;
    }

    .detail-label {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .detail-value {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 18px;
        overflow-wrap: anywhere;
    }

    .customer-avatar {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: white;
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: bold;
    }

    .booking-table th {
        background: #f1f5fb;
        white-space: nowrap;
    }
</style>

<div class="container-fluid">

    <div class="customer-header">
        <div class="d-flex align-items-center gap-3">
            <div class="customer-avatar">
                <?php echo e(strtoupper(substr($customer->name, 0, 1))); ?>

            </div>

            <div>
                <h3 class="mb-1"><?php echo e($customer->name); ?></h3>
                <p class="mb-0">Customer ID: #<?php echo e($customer->id); ?></p>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="detail-card">
                <h5 class="mb-4">Personal Information</h5>

                <div class="detail-label">Customer Name</div>
                <div class="detail-value"><?php echo e($customer->name); ?></div>

                <div class="detail-label">Email Address</div>
                <div class="detail-value"><?php echo e($customer->email); ?></div>

                <div class="detail-label">Registered Date</div>
                <div class="detail-value">
                    <?php echo e($customer->created_at->format('d M Y')); ?>

                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="detail-card">
                <h5 class="mb-4">Booking Summary</h5>

                <div class="detail-label">Total Bookings</div>
                <div class="detail-value">
                    <?php echo e($customer->bookings->count()); ?>

                </div>

                <div class="detail-label">Confirmed Bookings</div>
                <div class="detail-value">
                    <?php echo e($customer->bookings->where('status', 'confirmed')->count()); ?>

                </div>

                <div class="detail-label">Pending Bookings</div>
                <div class="detail-value">
                    <?php echo e($customer->bookings->where('status', 'pending')->count()); ?>

                </div>

                <div class="detail-label">Cancelled Bookings</div>
                <div class="detail-value">
                    <?php echo e($customer->bookings->where('status', 'cancelled')->count()); ?>

                </div>
            </div>
        </div>

    </div>

    <div class="detail-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="mb-1">Booking History</h5>
                <p class="text-muted mb-0">
                    All bookings made by this customer.
                </p>
            </div>

            <a href="<?php echo e(route('admin.customers.index')); ?>"
               class="btn btn-outline-primary">
                Back to Customers
            </a>
        </div>

        <div class="table-responsive">
            <table class="table booking-table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Package</th>
                        <th>Travel Date</th>
                        <th>People</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $customer->bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>#<?php echo e($booking->id); ?></td>

                            <td>
                                <?php echo e($booking->travelPackage->destination ?? 'N/A'); ?>

                            </td>

                            <td>
                                <?php echo e($booking->travel_date
                                    ? \Carbon\Carbon::parse($booking->travel_date)->format('d M Y')
                                    : 'N/A'); ?>

                            </td>

                            <td><?php echo e($booking->number_of_people); ?></td>

                            <td>
                                ₹<?php echo e(number_format($booking->total_amount, 2)); ?>

                            </td>

                            <td>
                                <?php if($booking->status == 'confirmed'): ?>
                                    <span class="badge bg-success">Confirmed</span>
                                <?php elseif($booking->status == 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Cancelled</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No bookings found for this customer.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\travel-package-management\resources\views/admin/customers/show.blade.php ENDPATH**/ ?>