<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration - Travel Explorer</title>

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

        .register-card {
            width: 100%;
            max-width: 1000px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0, 50, 120, .12);
        }

        .left-panel {
            background: linear-gradient(145deg, #0755bd, #1689e8);
            color: white;
            padding: 55px 40px;
            min-height: 650px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-panel {
            padding: 45px;
        }

        .brand {
            font-size: 27px;
            font-weight: bold;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
        }

        .btn-register {
            background: #0866cf;
            color: white;
            border: none;
            padding: 13px;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-register:hover {
            background: #054fa5;
            color: white;
        }

        @media(max-width: 767px) {
            .left-panel {
                min-height: auto;
                padding: 35px 25px;
            }

            .right-panel {
                padding: 30px 25px;
            }
        }
    </style>
</head>

<body>

<div class="register-card">
    <div class="row g-0">

        <!-- Left Side -->
        <div class="col-md-5">
            <div class="left-panel">

                <div class="brand mb-4">✈ Travel Explorer</div>

                <h2 class="fw-bold mb-3">Start Your Journey!</h2>

                <p class="mb-4">
                    Create your account and discover beautiful
                    destinations around the world.
                </p>

                <h5>Travel More, Explore More</h5>

                <p class="small">
                    Explore the world and make beautiful memories.
                </p>

                <div class="mt-3">
                    <div class="mb-2">✓ Easy Online Booking</div>
                    <div class="mb-2">✓ Explore Amazing Destinations</div>
                    <div class="mb-2">✓ Manage Your Bookings</div>
                </div>

            </div>
        </div>

        <!-- Right Side -->
        <div class="col-md-7">
            <div class="right-panel">

                <h2 class="fw-bold mb-2">Create Account</h2>

                <p class="text-muted mb-4">
                    Register now to begin your travel experience.
                </p>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('customer.register.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Enter your full name"
                            value="{{ old('name') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Minimum 8 characters"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Confirm Password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="confirmPassword"
                            class="form-control"
                            placeholder="Re-enter your password"
                            required>
                    </div>

                    <div class="form-check mb-4">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="showPassword"
                            onclick="togglePassword()">

                        <label class="form-check-label" for="showPassword">
                            Show Password
                        </label>
                    </div>

                    <button type="submit" class="btn btn-register w-100">
                        Create Account
                    </button>

                </form>

                <p class="text-center mt-4 mb-2">
                    Already have an account?
                    <a href="{{ route('customer.login') }}"
                       class="fw-bold text-primary text-decoration-none">
                        Login
                    </a>
                </p>

                <div class="text-center">
                    <a href="{{ route('home') }}" class="text-decoration-none">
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
        const confirmPassword = document.getElementById('confirmPassword');

        const type = password.type === 'password' ? 'text' : 'password';

        password.type = type;
        confirmPassword.type = type;
    }
</script>

</body>
</html>
