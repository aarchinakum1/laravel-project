

<?php $__env->startSection('title', 'Home - Travel Explorer'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .hero-section {
        min-height: 540px;
        display: flex;
        align-items: center;
        background:
            linear-gradient(rgba(5, 25, 55, .55), rgba(5, 25, 55, .65)),
            url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1800&q=85')
            center/cover no-repeat;
        border-radius: 0 0 25px 25px;
    }

    .hero-section h1 {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        font-weight: 800;
        letter-spacing: -1px;
    }

    .hero-section p {
        font-size: 1.2rem;
    }

    .main-btn {
        background: #5636d9;
        color: white;
        border: none;
        padding: 13px 28px;
        border-radius: 9px;
        font-weight: 600;
        transition: .3s;
    }

    .main-btn:hover {
        background: #4023b5;
        color: white;
        transform: translateY(-3px);
    }

    .section-title {
        font-weight: 800;
        color: #17233c;
    }

    .package-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: .3s;
        background: white;
    }

    .package-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 15px 35px rgba(0,0,0,.13) !important;
    }

    .package-image {
        height: 220px;
        width: 100%;
        object-fit: cover;
        background: #e9ecef;
    }

    .package-info {
        padding: 22px;
    }

    .package-price {
        color: #15945b;
        font-size: 1.35rem;
        font-weight: 800;
    }

    .feature-box {
        background: white;
        border-radius: 15px;
        padding: 28px 18px;
        height: 100%;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
    }

    .feature-icon {
        font-size: 35px;
        margin-bottom: 12px;
    }

    .welcome-section {
        background: #f4f7fc;
        border-radius: 20px;
    }

    @media(max-width: 768px) {
        .hero-section {
            min-height: 430px;
            border-radius: 0 0 15px 15px;
        }

        .package-image {
            height: 200px;
        }
    }
</style>

<!-- HERO SECTION -->

<section class="hero-section text-white text-center">
    <div class="container">

        <span class="badge bg-warning text-dark px-3 py-2 mb-3">
            ✈ YOUR JOURNEY STARTS HERE
        </span>

        <h1>Explore The World</h1>

        <p class="mt-3">
            Discover amazing destinations and plan your next adventure.
        </p>

        <a href="<?php echo e(route('packages.index')); ?>"
           class="btn main-btn btn-lg mt-3">
            Explore Packages →
        </a>

    </div>
</section>

<!-- WELCOME SECTION -->

<section class="container py-5">

    <div class="welcome-section text-center p-4 p-md-5">

        <h2 class="section-title">
            Welcome to Travel Explorer
        </h2>

        <p class="text-muted mt-3 mb-0">
            Discover beautiful destinations, explore exciting travel
            packages and enjoy unforgettable travel experiences
            with our affordable packages.
        </p>

    </div>

</section>

<!-- POPULAR PACKAGES -->

<section class="container pb-5">

    <div class="text-center mb-5">

        <h2 class="section-title">
            Popular Travel Packages
        </h2>

        <p class="text-muted">
            Choose your next dream destination
        </p>

    </div>

    <div class="row g-4">

        <?php
            // Fallback images for packages without uploaded photos.

            $destinationImages = [

                'agra' => 'https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=900&q=80',

                'manali' => 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?auto=format&fit=crop&w=900&q=80',

                'goa' => 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?auto=format&fit=crop&w=900&q=80',

                'jaipur' => 'https://images.unsplash.com/photo-1599661046827-dacff0c0f09a?auto=format&fit=crop&w=900&q=80',

                'jaipar' => 'https://images.unsplash.com/photo-1599661046827-dacff0c0f09a?auto=format&fit=crop&w=900&q=80',

                'shimla' => 'https://images.unsplash.com/photo-1597074866923-dc0589150358?auto=format&fit=crop&w=900&q=80',

                'kashmir' => 'https://images.unsplash.com/photo-1595815771614-ade9d652a65d?auto=format&fit=crop&w=900&q=80',

                'dwarka' => 'https://images.unsplash.com/photo-1606293926075-69a00dbfde81?auto=format&fit=crop&w=900&q=80',

                'delhi' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?auto=format&fit=crop&w=900&q=80',

                'mumbai' => 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?auto=format&fit=crop&w=900&q=80',

                'kerala' => 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?auto=format&fit=crop&w=900&q=80',

                'udaipur' => 'https://images.unsplash.com/photo-1590050752117-23a9d7fcf0a5?auto=format&fit=crop&w=900&q=80',

                'london' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=900&q=80',

                'paris' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&w=900&q=80',

                'dubai' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=900&q=80',

            ];
        ?>

        <?php $__empty_1 = true; $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <?php

                $destinationKey = strtolower(trim($package->destination));

                // Uploaded image gets first priority.
                // Otherwise use destination fallback image.

                if (!empty($package->image)) {

                    $packageImage = asset(
                        'storage/' . ltrim($package->image, '/')
                    );

                } else {

                    $packageImage = $destinationImages[$destinationKey]
                        ?? 'https://placehold.co/900x600/e9ecef/344563?text=Destination+Photo';

                }

            ?>

            <div class="col-lg-4 col-md-6">

                <div class="card package-card h-100 shadow-sm">

                    <img
                        src="<?php echo e($packageImage); ?>"
                        class="package-image"
                        alt="<?php echo e($package->destination); ?>"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='https://placehold.co/900x600/e9ecef/344563?text=Image+Not+Available';"
                    >

                    <div class="package-info">

                        <h4 class="fw-bold text-capitalize">
                            <?php echo e($package->destination); ?>

                        </h4>

                        <p class="text-muted mb-3">
                            ✈ <?php echo e($package->duration_days); ?> Days
                        </p>

                        <div class="small text-muted mb-2">

                            <strong>Travel Date:</strong><br>

                            <?php echo e($package->travel_start_date->format('d M Y')); ?>

                            -
                            <?php echo e($package->travel_end_date->format('d M Y')); ?>


                        </div>

                        <div class="small text-muted mb-3">

                            <strong>Season:</strong>
                            <?php echo e($package->season ?? 'All Season'); ?>


                        </div>

                        <div class="d-flex justify-content-between align-items-center">

                            <div class="package-price">

                                ₹<?php echo e(number_format((float) $package->price_per_person)); ?>


                                <div class="text-muted fw-normal"
                                     style="font-size:12px;">
                                    Per Person
                                </div>

                            </div>

                        </div>

                        <a href="<?php echo e(route('packages.show', $package->id)); ?>"
                           class="btn main-btn w-100 mt-3">
                            View Details →
                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <div class="col-12 text-center py-5">

                <h5 class="text-muted">
                    No travel packages available right now.
                </h5>

            </div>

        <?php endif; ?>

    </div>

    <div class="text-center mt-5">

        <a href="<?php echo e(route('packages.index')); ?>"
           class="btn btn-outline-primary btn-lg px-4">
            View All Packages →
        </a>

    </div>

</section>

<!-- WHY CHOOSE US -->

<section class="py-5" style="background:#f4f7fc;">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Why Choose Travel Explorer?
            </h2>

            <p class="text-muted">
                Making your travel experience simple and memorable.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="feature-box text-center">

                    <div class="feature-icon">🌍</div>

                    <h5 class="fw-bold">Amazing Destinations</h5>

                    <p class="text-muted mb-0">
                        Explore beautiful destinations and exciting places.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-box text-center">

                    <div class="feature-icon">🎫</div>

                    <h5 class="fw-bold">Easy Booking</h5>

                    <p class="text-muted mb-0">
                        Browse packages and book your favourite trip easily.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-box text-center">

                    <div class="feature-icon">💳</div>

                    <h5 class="fw-bold">Affordable Packages</h5>

                    <p class="text-muted mb-0">
                        Discover travel packages at attractive prices.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FINAL CALL TO ACTION -->

<section class="container py-5">

    <div class="text-center text-white p-5"
         style="background:linear-gradient(120deg,#253b80,#6542d5);border-radius:20px;">

        <h2 class="fw-bold">
            Ready For Your Next Adventure?
        </h2>

        <p class="mt-3">
            Explore our travel packages and start planning your journey.
        </p>

        <a href="<?php echo e(route('packages.index')); ?>"
           class="btn btn-warning btn-lg mt-2 px-4">
            Book Your Trip →
        </a>

    </div>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\travel-package-management\resources\views/home.blade.php ENDPATH**/ ?>