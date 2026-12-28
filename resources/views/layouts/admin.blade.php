<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin - ' . config('app.name'))</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .sidebar {
            background: linear-gradient(180deg, #0f172a, #172554);
            min-height: 100vh;
            padding: 20px 12px;
        }

        .brand {
            font-size: 21px;
            font-weight: 700;
            color: white;
            text-decoration: none;
            padding: 12px;
            display: block;
            margin-bottom: 25px;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 6px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 17px;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background: #2563eb;
            color: white;
        }

        .sidebar hr {
            border-color: #475569;
            margin: 22px 10px;
        }

        .topbar {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 24px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .topbar h2 {
            font-size: 21px;
            font-weight: 700;
            color: #0f172a;
        }

        .admin-profile {
            color: #334155;
            font-weight: 600;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 8px;
        }

        .admin-profile:hover {
            background: #eff6ff;
            color: #2563eb;
        }

        .content-area {
            padding: 0 12px 35px;
        }

        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(15, 23, 42, .05);
        }

        .table thead th {
            background: #eff6ff;
            color: #1e3a8a;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn {
            border-radius: 8px;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .topbar {
                padding: 14px;
            }

            .topbar h2 {
                font-size: 18px;
            }

            .content-area {
                padding: 0 5px 25px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Mobile Navbar -->
        <nav class="navbar navbar-dark d-md-none"
             style="background:#0f172a;">

            <div class="container-fluid">
                <a class="navbar-brand fw-bold"
                   href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-luggage"></i> TPMS Admin
                </a>

                <button class="navbar-toggler"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#adminSidebar">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </nav>

        <!-- Sidebar -->
        <nav id="adminSidebar"
             class="col-md-3 col-lg-2 d-md-block sidebar collapse">

            <div class="position-sticky pt-2">

                <a class="brand d-none d-md-block"
                   href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-luggage"></i> TPMS Admin
                </a>

                <ul class="nav flex-column px-2">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                           href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2"></i>
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}"
                           href="{{ route('admin.profile.edit') }}">
                            <i class="bi bi-person-circle"></i>
                            My Profile
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.packages.create') ? 'active' : '' }}"
                           href="{{ route('admin.packages.create') }}">
                            <i class="bi bi-plus-circle"></i>
                            Add Package
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.packages.index', 'admin.packages.edit', 'admin.packages.show') ? 'active' : '' }}"
                           href="{{ route('admin.packages.index') }}">
                            <i class="bi bi-globe-americas"></i>
                            Manage Packages
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"
                           href="{{ route('admin.bookings.index') }}">
                            <i class="bi bi-calendar-check"></i>
                            Manage Bookings
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"
                           href="{{ route('admin.customers.index') }}">
                            <i class="bi bi-people"></i>
                            Manage Customers
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
                           href="{{ route('admin.reports.index') }}">
                            <i class="bi bi-bar-chart-line"></i>
                            Reports & Analytics
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('home') }}"
                           target="_blank">
                            <i class="bi bi-globe"></i>
                            View Website
                        </a>
                    </li>

                </ul>

                <hr>

                <form method="POST"
                      action="{{ route('admin.logout') }}"
                      class="px-2">

                    @csrf

                    <button type="submit"
                            class="btn btn-outline-light w-100">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout
                    </button>

                </form>

            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-0">

            <div class="topbar d-flex justify-content-between align-items-center">

                <h2 class="mb-0">
                    @yield('heading', 'Admin Panel')
                </h2>

                <a href="{{ route('admin.profile.edit') }}"
                   class="admin-profile">
                    <i class="bi bi-person-circle fs-5 me-1"></i>
                    {{ session('admin_name', 'Admin') }}
                </a>

            </div>

            <div class="content-area">

                @include('partials.alerts')

                @yield('content')

            </div>

        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.querySelectorAll('.delete-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!confirm('Are you sure you want to delete this package?')) {
                event.preventDefault();
            }
        });
    });
</script>

@stack('scripts')

</body>
</html>
