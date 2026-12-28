<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $__env->yieldContent('title', 'Travel Explorer'); ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f8fafc;
            color: #333;
        }

        /* Navbar */
        .navbar {
            background: #ffffff;
            padding: 18px 0;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: bold;
            color: #0d6efd !important;
        }

        .navbar .nav-link {
            color: #333;
            font-weight: 600;
            margin-left: 15px;
        }

        .navbar .nav-link:hover {
            color: #0d6efd;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(120deg, #075985, #0d6efd);
            color: white;
            padding: 100px 30px;
            border-radius: 15px;
            text-align: center;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: bold;
        }

        .hero p {
            font-size: 19px;
            margin-top: 15px;
        }

        /* Package Cards */
        .package-card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            transition: 0.3s;
            height: 100%;
        }

        .package-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .package-card .card-body {
            padding: 25px;
        }

        .package-price {
            color: #0d6efd;
            font-size: 23px;
            font-weight: bold;
        }

        /* Buttons */
        .btn-primary {
            background-color: #0d6efd;
            border: none;
            padding: 10px 22px;
        }

        .btn-primary:hover {
            background-color: #084298;
        }

        /* Footer */
        footer {
            background: #172554;
            color: white;
            padding: 35px 0;
            margin-top: 60px;
        }

        footer p {
            color: #dbeafe;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero {
                padding: 60px 20px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 16px;
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>

</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg shadow-sm">

        <div class="container">

            <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
                Travel Explorer
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('home')); ?>">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('packages.index')); ?>">
                            Packages
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('admin.login')); ?>">
                            Admin Login
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- Main Content -->
    <main class="container py-4">

        <?php echo $__env->yieldContent('content'); ?>

    </main>

    <!-- Footer -->
    <footer>

        <div class="container text-center">

            <h4 class="fw-bold">Travel Explorer</h4>

            <p class="mt-3">
                Explore the world and make beautiful memories.
            </p>

            <hr>

            <small>
                © <?php echo e(date('Y')); ?> Travel Explorer.
                All Rights Reserved.
            </small>

        </div>

    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>

</body>
</html>
<?php /**PATH C:\laragon\www\travel-package-management\resources\views/layouts/app.blade.php ENDPATH**/ ?>