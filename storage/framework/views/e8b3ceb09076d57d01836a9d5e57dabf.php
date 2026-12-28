<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login - Travel Explorer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #eaf3ff, #f8fbff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            padding: 25px;
        }
        .login-card {
            width: 100%;
            max-width: 950px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0, 50, 120, .12);
        }
        .left-panel {
            background: linear-gradient(145deg, #0755bd, #1689e8);
            color: white;
            padding: 55px 40px;
            min-height: 540px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .right-panel {
            padding: 55px 45px;
        }
        .form-control {
            padding: 13px;
            border-radius: 10px;
        }
        .btn-login {
            background: #0866cf;
            color: white;
            border: none;
            padding: 13px;
            border-radius: 10px;
            font-weight: bold;
        }
        .btn-login:hover {
            background: #054fa5;
            color: white;
        }
        .brand {
            font-size: 27px;
            font-weight: bold;
        }
        @media(max-width: 767px) {
            .left-panel { min-height: auto; padding: 35px 25px; }
            .right-panel { padding: 35px 25px; }
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="row g-0">

        <div class="col-md-5">
            <div class="left-panel">
                <div class="brand mb-4">✈ Travel Explorer</div>
                <h2 class="fw-bold mb-3">Welcome Back!</h2>
                <p class="mb-4">
                    Sign in to explore amazing destinations,
                    manage your bookings and enjoy your journey.
                </p>
                <h5>Explore the world</h5>
                <p class="small">Make beautiful memories with us.</p>
            </div>
        </div>

        <div class="col-md-7">
            <div class="right-panel">

                <h2 class="fw-bold mb-2">Customer Login</h2>
                <p class="text-muted mb-4">Enter your details to continue.</p>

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

                <form action="<?php echo e(route('customer.login.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Enter your email"
                               value="<?php echo e(old('email')); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               placeholder="Enter your password"
                               required>
                    </div>

                    <div class="form-check mb-4">
                        <input type="checkbox"
                               class="form-check-input"
                               id="showPassword"
                               onclick="togglePassword()">
                        <label class="form-check-label" for="showPassword">
                            Show Password
                        </label>
                    </div>

                    <button type="submit" class="btn btn-login w-100">
                        Login
                    </button>
                </form>

                <p class="text-center mt-4 mb-2">
                    Don't have an account?
                    <a href="<?php echo e(route('customer.register')); ?>" class="fw-bold text-primary">
                        Create Account
                    </a>
                </p>

                <div class="text-center">
                    <a href="<?php echo e(route('home')); ?>" class="text-decoration-none">
                        ← Back to Home
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        password.type = password.type === 'password' ? 'text' : 'password';
    }
</script>

</body>
</html>
<?php /**PATH C:\laragon\www\travel-package-management\resources\views/customer/login.blade.php ENDPATH**/ ?>