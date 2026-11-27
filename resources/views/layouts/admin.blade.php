<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - ' . config('app.name'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f1f5f9; color: #1f2937; }
        .sidebar { background: #0f172a; min-height: 100vh; }
        .sidebar .nav-link { color: #cbd5e1; padding: .65rem 1rem; border-radius: 8px; margin-bottom: 3px; }
        .sidebar .nav-link.active, .sidebar .nav-link:hover { background: #0d6efd; color: #fff; }
        .sidebar hr { border-color: #334155; }
        .topbar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: 12px 24px; }
        .table thead { background: #eef2ff; }
        .card { border: none; border-radius: 12px; }
    </style>
    @stack('styles')
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
            <div class="position-sticky pt-3">
                <a class="navbar-brand text-white mb-4 d-block px-3" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-luggage"></i> TPMS Admin
                </a>
                <ul class="nav flex-column px-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.packages.create') ? 'active' : '' }}" href="{{ route('admin.packages.create') }}">
                            <i class="bi bi-plus-circle"></i> Add Package
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}" target="_blank">
                            <i class="bi bi-globe"></i> View Site
                        </a>
                    </li>
                </ul>
                <hr>
                <form method="POST" action="{{ route('admin.logout') }}" class="px-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </nav>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="topbar d-flex justify-content-between align-items-center mb-4">
                <h2 class="h5 mb-0">@yield('heading', 'Admin Panel')</h2>
                <span class="text-muted small"><i class="bi bi-person-circle"></i> {{ session('admin_name', 'Admin') }}</span>
            </div>
            <div class="px-md-2 pb-5">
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
