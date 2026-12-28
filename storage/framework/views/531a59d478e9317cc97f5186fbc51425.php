<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Travel Explorer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f0f5fc;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: linear-gradient(90deg, #0755bd, #1689e8);
            padding: 15px 0;
        }

        .profile-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0, 50, 120, .10);
        }

        .profile-header {
            background: linear-gradient(90deg, #0755bd, #1689e8);
            color: white;
            padding: 25px;
        }

        .profile-avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: white;
            color: #0866cf;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #dce4ef;
        }

        .form-control:focus {
            border-color: #1689e8;
            box-shadow: 0 0 0 .2rem rgba(22, 137, 232, .12);
        }

        .section-title {
            color: #0755bd;
            font-weight: bold;
        }

        .btn-primary {
            background: #0866cf;
            border: none;
            padding: 11px 22px;
            border-radius: 9px;
        }

        .btn-primary:hover {
            background: #054fa5;
        }

        .password-section {
            background: #f5f9ff;
            padding: 22px;
            border-radius: 12px;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark">
    <div class="container">

        <a class="navbar-brand fw-bold fs-4" href="<?php echo e(route('home')); ?>">
            ✈ Travel Explorer
        </a>

        <a href="<?php echo e(route('customer.dashboard')); ?>" class="btn btn-light btn-sm fw-semibold">
            ← Dashboard
        </a>

    </div>
</nav>

<!-- Profile Section -->
<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8 col-md-10">

            <div class="card profile-card">

                <!-- Header -->
                <div class="profile-header">

                    <div class="profile-avatar">
                        <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                    </div>

                    <h3 class="fw-bold mb-1">My Profile</h3>

                    <p class="mb-0">
                        Manage your personal information and account settings.
                    </p>

                </div>

                <div class="card-body p-4 p-md-5">

                    <?php if(session('success')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div><?php echo e($error); ?></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('customer.profile.update')); ?>"
                          method="POST">

                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Personal Information -->
                        <h5 class="section-title mb-4">
                            Personal Information
                        </h5>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Full Name
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   placeholder="Enter your full name"
                                   value="<?php echo e(old('name', $user->name)); ?>"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="Enter your email"
                                   value="<?php echo e(old('email', $user->email)); ?>"
                                   required>
                        </div>

                        <hr class="my-4">

                        <!-- Password -->
                        <div class="password-section">

                            <h5 class="section-title mb-2">
                                🔒 Change Password
                            </h5>

                            <p class="text-muted small mb-4">
                                Leave password fields empty if you do not want to change your password.
                            </p>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    New Password
                                </label>

                                <input type="password"
                                       name="password"
                                       id="newPassword"
                                       class="form-control"
                                       placeholder="Enter new password"
                                       minlength="8">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Confirm New Password
                                </label>

                                <input type="password"
                                       name="password_confirmation"
                                       id="confirmPassword"
                                       class="form-control"
                                       placeholder="Confirm new password"
                                       minlength="8">
                            </div>

                            <div class="form-check">
                                <input type="checkbox"
                                       class="form-check-input"
                                       id="showPassword"
                                       onclick="togglePassword()">

                                <label class="form-check-label" for="showPassword">
                                    Show Password
                                </label>
                            </div>

                        </div>

                        <!-- Buttons -->
                        <div class="mt-4 d-flex flex-wrap gap-2">

                            <button type="submit" class="btn btn-primary fw-semibold">
                                Update Profile
                            </button>

                            <a href="<?php echo e(route('customer.dashboard')); ?>"
                               class="btn btn-outline-secondary">
                                Cancel
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
    function togglePassword() {
        const newPassword = document.getElementById('newPassword');
        const confirmPassword = document.getElementById('confirmPassword');

        const type = newPassword.type === 'password' ? 'text' : 'password';

        newPassword.type = type;
        confirmPassword.type = type;
    }
</script>

</body>
</html>
<?php /**PATH C:\laragon\www\travel-package-management\resources\views/customer/profile.blade.php ENDPATH**/ ?>