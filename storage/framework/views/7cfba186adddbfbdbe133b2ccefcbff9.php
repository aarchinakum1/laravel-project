

<?php $__env->startSection('title', $travelPackage->destination . ' - Package Details'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $destination = strtolower(trim($travelPackage->destination));

    // Destination fallback images for older packages.
    $destinationImages = [
        'dwarka' => 'https://images.unsplash.com/photo-1606293926075-69a00dbfde81?w=1200',

        'jaipur' => 'https://images.unsplash.com/photo-1599661046827-dacff0c0f09a?w=1200',
        'jaipar' => 'https://images.unsplash.com/photo-1599661046827-dacff0c0f09a?w=1200',

        'shimla' => 'https://images.unsplash.com/photo-1597074866923-dc0589150358?w=1200',

        'kashmir' => 'https://images.unsplash.com/photo-1595815771614-ade9d652a65d?w=1200',

        'agra' => 'https://images.unsplash.com/photo-1564507592333-c60657eea523?w=1200',

        'manali' => 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?w=1200',

        'goa' => 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=1200',

        'delhi' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?w=1200',

        'mumbai' => 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?w=1200',

        'kerala' => 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=1200',

        'udaipur' => 'https://images.unsplash.com/photo-1590050752117-23a9d7fcf0a5?w=1200',

        'london' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=1200',

        'paris' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?w=1200',

        'dubai' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=1200',
    ];

    // First priority: Admin uploaded image.
    // Second priority: Known destination image.
    $packageImage = $travelPackage->image
        ? asset('storage/' . ltrim($travelPackage->image, '/'))
        : ($destinationImages[$destination] ?? null);

    // Image for fallback display if the uploaded image is unavailable.
    $fallbackImage = $destinationImages[$destination] ?? null;
?>

<style>
    .details-page {
        max-width: 1050px;
        margin: auto;
    }

    .details-header {
        background: linear-gradient(120deg, #102a56, #2864b8);
        color: white;
        padding: 35px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .details-header h1 {
        font-size: 36px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .destination-image {
        width: 100%;
        height: 430px;
        object-fit: cover;
        border-radius: 16px;
        display: block;
        background: #e9eff8;
    }

    .image-placeholder {
        width: 100%;
        height: 350px;
        border-radius: 16px;
        background: #e9eff8;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #344563;
        text-align: center;
        font-size: 18px;
        font-weight: 600;
    }

    .details-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 5px 22px rgba(0,0,0,.07);
        overflow: hidden;
    }

    .details-card .card-body {
        padding: 30px;
    }

    .info-box {
        background: #f5f8fd;
        padding: 18px;
        border-radius: 12px;
        height: 100%;
    }

    .info-box h6 {
        color: #667085;
        font-size: 14px;
        margin-bottom: 9px;
    }

    .info-box h5 {
        color: #183153;
        font-weight: 700;
        margin-bottom: 0;
    }

    .price-section {
        background: #f0faf5;
        padding: 22px;
        border-radius: 12px;
    }

    .package-price {
        color: #15945b;
        font-size: 30px;
        font-weight: 800;
    }

    .book-btn {
        background: #15945b;
        color: white;
        padding: 13px 30px;
        border-radius: 9px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
    }

    .book-btn:hover {
        background: #107447;
        color: white;
    }

    @media(max-width: 768px) {
        .details-header {
            padding: 25px;
        }

        .details-header h1 {
            font-size: 28px;
        }

        .destination-image {
            height: 250px;
        }

        .details-card .card-body {
            padding: 20px;
        }
    }
</style>

<div class="container py-4 details-page">

    <!-- Back Button -->
    <a href="<?php echo e(route('packages.index')); ?>"
       class="btn btn-outline-primary mb-4">

        <i class="bi bi-arrow-left me-1"></i>
        Back to Packages

    </a>

    <!-- Header -->
    <div class="details-header">

        <h1><?php echo e($travelPackage->destination); ?></h1>

        <p class="mb-0">
            Discover your next amazing destination with Travel Explorer.
        </p>

    </div>

    <!-- Destination Image -->
    <div class="mb-4">

        <?php if($packageImage): ?>

            <img
                src="<?php echo e($packageImage); ?>"
                class="destination-image"
                alt="<?php echo e($travelPackage->destination); ?>">

        <?php else: ?>

            <div class="image-placeholder">

                <i class="bi bi-image fs-1 mb-3"></i>

                <span>Destination Photo Not Uploaded</span>

                <small class="text-muted mt-2">
                    Please upload a destination photo from Admin.
                </small>

            </div>

        <?php endif; ?>

    </div>

    <!-- Package Information -->
    <div class="card details-card">

        <div class="card-body">

            <h3 class="fw-bold mb-4">
                Package Information
            </h3>

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="info-box">
                        <h6>Duration</h6>
                        <h5><?php echo e($travelPackage->duration_days); ?> Days</h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <h6>Season</h6>
                        <h5><?php echo e($travelPackage->season ?? 'All Season'); ?></h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <h6>Travel Start Date</h6>
                        <h5>
                            <?php echo e($travelPackage->travel_start_date->format('d M Y')); ?>

                        </h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <h6>Travel End Date</h6>
                        <h5>
                            <?php echo e($travelPackage->travel_end_date->format('d M Y')); ?>

                        </h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <h6>Available Seats</h6>
                        <h5><?php echo e($travelPackage->available_seats); ?></h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <h6>Package Status</h6>

                        <?php if($travelPackage->status == 'active'): ?>

                            <span class="badge bg-success">Active</span>

                        <?php else: ?>

                            <span class="badge bg-secondary">Inactive</span>

                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <hr class="my-4">

            <!-- Inclusions -->
            <h4 class="fw-bold mb-3">
                <i class="bi bi-check-circle text-success me-2"></i>
                Package Inclusions
            </h4>

            <p class="text-muted">
                <?php echo e($travelPackage->inclusions ?? 'No inclusions added.'); ?>

            </p>

            <hr class="my-4">

            <!-- Price -->
            <div class="price-section">

                <h6 class="text-muted fw-bold mb-2">
                    Package Price
                </h6>

                <div class="package-price">

                    ₹<?php echo e(number_format((float) $travelPackage->price_per_person)); ?>


                    <small class="text-muted fs-6 fw-normal">
                        / Person
                    </small>

                </div>

            </div>

            <!-- Booking -->
            <div class="mt-4">

                <?php if($travelPackage->status == 'active' && $travelPackage->available_seats > 0): ?>

                    <?php if(session()->has('customer_id')): ?>

                        <a href="<?php echo e(route('customer.bookings.create', $travelPackage->id)); ?>"
                           class="book-btn">

                            <i class="bi bi-calendar-check me-2"></i>
                            Book Now

                        </a>

                    <?php else: ?>

                        <a href="<?php echo e(route('customer.login')); ?>"
                           class="btn btn-primary btn-lg">

                            Login to Book

                        </a>

                    <?php endif; ?>

                <?php elseif($travelPackage->status != 'active'): ?>

                    <button class="btn btn-secondary btn-lg" disabled>
                        Package Currently Unavailable
                    </button>

                <?php else: ?>

                    <button class="btn btn-secondary btn-lg" disabled>
                        No Seats Available
                    </button>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\travel-package-management\resources\views/packages/show.blade.php ENDPATH**/ ?>