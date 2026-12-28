<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Your Trip - Travel Explorer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f8fc;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: white;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            padding: 16px 0;
        }

        .navbar-brand {
            color: #1769e0;
            font-size: 25px;
            font-weight: 700;
        }

        .navbar-brand:hover {
            color: #104fae;
        }

        .page-hero {
            background: linear-gradient(120deg, #102a56, #2864b8);
            color: white;
            padding: 38px 25px;
            border-radius: 16px;
            margin: 35px 0;
        }

        .page-hero h1 {
            font-size: 34px;
            font-weight: 700;
        }

        .page-hero p {
            color: #e5edff;
            margin-bottom: 0;
        }

        .booking-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(0,0,0,0.08);
            background: white;
        }

        .booking-card .card-body {
            padding: 30px;
        }

        .section-title {
            color: #172b4d;
            font-weight: 700;
        }

        .package-info {
            background: #f4f7fc;
            border-radius: 12px;
            padding: 18px;
            height: 100%;
        }

        .info-label {
            color: #667085;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .info-value {
            color: #172b4d;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 0;
        }

        .price {
            color: #1769e0;
            font-size: 25px;
            font-weight: 700;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
        }

        .form-label {
            font-weight: 600;
            color: #344054;
        }

        .booking-note {
            background: #eef5ff;
            color: #24528c;
            border: 1px solid #d6e6ff;
            border-radius: 10px;
            padding: 15px;
        }

        .confirm-btn {
            background: #1769e0;
            color: white;
            padding: 13px;
            border: none;
            border-radius: 9px;
            font-weight: 600;
            font-size: 17px;
        }

        .confirm-btn:hover {
            background: #104fae;
            color: white;
        }

        .back-btn {
            display: block;
            text-align: center;
            text-decoration: none;
            background: #eef1f5;
            color: #344054;
            padding: 12px;
            border-radius: 9px;
            margin-top: 12px;
            font-weight: 600;
        }

        .back-btn:hover {
            background: #dfe5ed;
            color: #172b4d;
        }

        .total-box {
            background: #f0f7ff;
            border-radius: 12px;
            padding: 18px;
            margin-top: 18px;
        }

        .total-amount {
            color: #1769e0;
            font-size: 27px;
            font-weight: 700;
        }

        @media(max-width: 768px) {
            .page-hero h1 {
                font-size: 27px;
            }

            .booking-card .card-body {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">

    <div class="container">

        <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
            Travel Explorer
        </a>

        <a href="<?php echo e(route('customer.dashboard')); ?>"
           class="btn btn-outline-primary">
            My Dashboard
        </a>

    </div>

</nav>


<div class="container pb-5">

    <!-- Hero Section -->
    <div class="page-hero">

        <h1>Book Your Travel Package</h1>

        <p>
            Complete your booking details and get ready for an unforgettable journey.
        </p>

    </div>


    <div class="row justify-content-center">

        <div class="col-lg-9">

            <div class="booking-card">

                <div class="card-body">

                    <!-- Error Messages -->
                    <?php if($errors->any()): ?>

                        <div class="alert alert-danger">

                            <strong>Please check the following errors:</strong>

                            <ul class="mb-0 mt-2">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>

                        </div>

                    <?php endif; ?>


                    <!-- Package Details -->
                    <h3 class="section-title mb-4">
                        Selected Travel Package
                    </h3>

                    <h2 class="fw-bold text-capitalize mb-4">
                        <?php echo e($travelPackage->destination); ?>

                    </h2>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="package-info">
                                <p class="info-label">Duration</p>
                                <p class="info-value">
                                    <?php echo e($travelPackage->duration_days); ?> Days
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="package-info">
                                <p class="info-label">Season</p>
                                <p class="info-value">
                                    <?php echo e($travelPackage->season ?? 'All Season'); ?>

                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="package-info">
                                <p class="info-label">Travel Start Date</p>
                                <p class="info-value">
                                    <?php echo e($travelPackage->travel_start_date->format('d M Y')); ?>

                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="package-info">
                                <p class="info-label">Travel End Date</p>
                                <p class="info-value">
                                    <?php echo e($travelPackage->travel_end_date->format('d M Y')); ?>

                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="package-info">
                                <p class="info-label">Price Per Person</p>
                                <p class="price">
                                    ₹<?php echo e(number_format((float) $travelPackage->price_per_person, 2)); ?>

                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="package-info">
                                <p class="info-label">Available Seats</p>
                                <p class="info-value">
                                    <?php echo e($travelPackage->available_seats); ?>

                                </p>
                            </div>
                        </div>

                    </div>


                    <hr class="my-4">


                    <!-- Booking Form -->
                    <h3 class="section-title mb-3">
                        Your Booking Details
                    </h3>

                    <form action="<?php echo e(route('customer.bookings.store', $travelPackage->id)); ?>"
                          method="POST">

                        <?php echo csrf_field(); ?>

                        <input type="hidden"
                               name="travel_date"
                               value="<?php echo e($travelPackage->travel_start_date->format('Y-m-d')); ?>">


                        <div class="mb-3">

                            <label class="form-label">
                                Number of People
                            </label>

                            <input
                                type="number"
                                id="number_of_people"
                                name="number_of_people"
                                class="form-control"
                                min="1"
                                max="<?php echo e(min(20, $travelPackage->available_seats)); ?>"
                                value="<?php echo e(old('number_of_people', 1)); ?>"
                                required
                            >

                            <small class="text-muted">
                                Maximum <?php echo e(min(20, $travelPackage->available_seats)); ?> people can book.
                            </small>

                        </div>


                        <!-- Total Amount -->
                        <div class="total-box">

                            <p class="text-muted mb-1">
                                Estimated Total Amount
                            </p>

                            <div class="total-amount" id="totalAmount">
                                ₹<?php echo e(number_format((float) $travelPackage->price_per_person, 2)); ?>

                            </div>

                            <small class="text-muted">
                                Price Per Person × Number of People
                            </small>

                        </div>


                        <!-- Booking Status -->
                        <div class="booking-note mt-4 mb-4">

                            <strong>Booking Information</strong>

                            <p class="mb-0 mt-1">
                                Your booking will be submitted with Pending status.
                                The admin will review and confirm your booking.
                            </p>

                        </div>


                        <!-- Buttons -->
                        <button type="submit"
                                class="confirm-btn w-100">
                            Confirm Booking
                        </button>

                        <a href="<?php echo e(route('packages.show', $travelPackage->id)); ?>"
                           class="back-btn">
                            Back to Package
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- Total Amount Calculation -->
<script>
    const peopleInput = document.getElementById('number_of_people');

    const totalAmount = document.getElementById('totalAmount');

    const pricePerPerson = <?php echo e((float) $travelPackage->price_per_person); ?>;

    function calculateTotal() {

        let people = parseInt(peopleInput.value) || 1;

        if (people < 1) {
            people = 1;
        }

        totalAmount.innerText = '₹' + (pricePerPerson * people).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    peopleInput.addEventListener('input', calculateTotal);

    calculateTotal();
</script>

</body>
</html>
<?php /**PATH C:\laragon\www\travel-package-management\resources\views/customer/bookings/create.blade.php ENDPATH**/ ?>