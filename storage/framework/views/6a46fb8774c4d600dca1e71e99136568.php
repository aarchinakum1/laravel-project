

<?php $__env->startSection('title', 'Travel Packages - Travel Explorer'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .packages-hero {
        background: linear-gradient(120deg, #102a56, #2864b8);
        color: white;
        padding: 60px 25px;
        border-radius: 18px;
        text-align: center;
        margin-bottom: 35px;
    }

    .packages-hero h1 {
        font-size: 40px;
        font-weight: 700;
    }

    .packages-hero p {
        color: #e5edff;
        font-size: 17px;
        margin-bottom: 0;
    }

    .search-box {
        background: white;
        padding: 22px;
        border-radius: 14px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        margin-bottom: 35px;
    }

    .package-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: 0.3s;
        height: 100%;
    }

    .package-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.13);
    }

    .package-image {
        width: 100%;
        height: 220px;
        object-fit: cover;
        background: #e9ecef;
    }

    .package-card .card-body {
        padding: 22px;
    }

    .package-title {
        font-size: 23px;
        font-weight: 700;
        text-transform: capitalize;
        color: #172b4d;
    }

    .package-info {
        color: #667085;
        font-size: 14px;
    }

    .package-price {
        font-size: 23px;
        font-weight: 700;
        color: #1769e0;
    }

    .package-btn {
        background: #1769e0;
        color: white;
        border-radius: 8px;
        padding: 10px 18px;
        text-decoration: none;
        display: inline-block;
    }

    .package-btn:hover {
        background: #104fae;
        color: white;
    }

    .section-heading {
        font-weight: 700;
        color: #172b4d;
    }

    @media (max-width: 768px) {
        .packages-hero h1 {
            font-size: 29px;
        }

        .package-image {
            height: 200px;
        }
    }
</style>

<div class="container py-4">

    <!-- Hero Section -->
    <div class="packages-hero">
        <h1>Explore Our Travel Packages</h1>
        <p>Discover amazing destinations and plan your next unforgettable journey.</p>
    </div>

    <!-- Search Form -->
    <div class="search-box">

        <h4 class="fw-bold mb-3">Find Your Perfect Destination</h4>

        <form action="<?php echo e(route('packages.index')); ?>" method="GET">

            <div class="row align-items-center">

                <div class="col-md-9 mb-2 mb-md-0">
                    <input
                        type="text"
                        name="destination"
                        class="form-control form-control-lg"
                        value="<?php echo e(request('destination')); ?>"
                        placeholder="Search destination (Goa, Manali, Agra...)"
                    >
                </div>

                <div class="col-md-3 d-flex gap-2">

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        Search
                    </button>

                    <a href="<?php echo e(route('packages.index')); ?>"
                       class="btn btn-outline-secondary btn-lg">
                        Reset
                    </a>

                </div>

            </div>

        </form>

    </div>

    <!-- Package Heading -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

        <div>
            <h2 class="section-heading mb-1">Available Travel Packages</h2>

            <p class="text-muted mb-0">
                Choose your destination and start your journey.
            </p>
        </div>

        <span class="badge bg-primary fs-6 mt-2">
            <?php echo e($packages->total()); ?> Packages
        </span>

    </div>

    <!-- Package Cards -->
    <div class="row">

        <?php $__empty_1 = true; $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <?php

                // Fallback images for older packages
                // that do not have an uploaded image.

                $destination = strtolower(trim($package->destination));

                $fallbackImages = [
                    'agra' => 'https://images.unsplash.com/photo-1564507592333-c60657eea523?w=900',

                    'manali' => 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?w=900',

                    'goa' => 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?w=900',

                    'jaipur' => 'https://images.unsplash.com/photo-1599661046827-dacff0c0f09a?w=900',

                    'shimla' => 'https://images.unsplash.com/photo-1597074866923-dc0589150358?w=900',

                    'kashmir' => 'https://images.unsplash.com/photo-1595815771614-ade9d652a65d?w=900',

                    'dwarka' => 'https://images.unsplash.com/photo-1606293926075-69a00dbfde81?w=900',

                    'delhi' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?w=900',

                    'mumbai' => 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?w=900',

                    'kerala' => 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?w=900',

                    'udaipur' => 'https://images.unsplash.com/photo-1590050752117-23a9d7fcf0a5?w=900',

                    'london' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=900',

                    'paris' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?w=900',

                    'dubai' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=900',
                ];

                // Uploaded image has priority.
                // Otherwise use the fallback image.

                $image = $package->image
                    ? asset('storage/' . ltrim($package->image, '/'))
                    : ($fallbackImages[$destination] ?? 'https://placehold.co/900x600/e9ecef/344563?text=Upload+Destination+Photo');

            ?>

            <div class="col-lg-4 col-md-6 mb-4">

                <div class="card package-card">

                    <img
                        src="<?php echo e($image); ?>"
                        class="package-image"
                        alt="<?php echo e($package->destination); ?> Travel Photo"
                        loading="lazy"
                    >

                    <div class="card-body">

                        <h3 class="package-title">
                            <?php echo e($package->destination); ?>

                        </h3>

                        <p class="package-info mb-3">
                            <i class="bi bi-airplane"></i>
                            <?php echo e($package->duration_days); ?> Days
                        </p>

                        <hr>

                        <p class="mb-2">
                            <strong>Travel Dates:</strong><br>

                            <span class="package-info">
                                <?php echo e($package->travel_start_date->format('d M Y')); ?>

                                -
                                <?php echo e($package->travel_end_date->format('d M Y')); ?>

                            </span>
                        </p>

                        <p class="mb-2">
                            <strong>Season:</strong>
                            <?php echo e($package->season ?? 'Any Season'); ?>

                        </p>

                        <p class="mb-3">
                            <strong>Available Seats:</strong>
                            <?php echo e($package->available_seats); ?>

                        </p>

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <div class="package-price">

                                ₹<?php echo e(number_format($package->price_per_person, 0)); ?>


                                <div class="package-info">
                                    Per Person
                                </div>

                            </div>

                            <a href="<?php echo e(route('packages.show', $package->id)); ?>"
                               class="package-btn">

                                View Details →

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <div class="col-12">

                <div class="alert alert-info text-center p-4">

                    <h5>No Travel Packages Found</h5>

                    <p class="mb-0">
                        Try searching with another destination.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-3">
        <?php echo e($packages->appends(request()->query())->links()); ?>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\travel-package-management\resources\views/packages/index.blade.php ENDPATH**/ ?>