<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --primary: #0d6efd; --dark: #0f172a; }
        body { font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; color: #1f2937; background: #f8fafc; }
        .navbar-brand { font-weight: 700; letter-spacing: .3px; }
        .hero { background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%); color: #fff; padding: 90px 0; }
        .hero h1 { font-size: 3rem; font-weight: 800; }
        .card-package { transition: transform .2s, box-shadow .2s; border: none; border-radius: 14px; overflow: hidden; }
        .card-package:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(15,23,42,.12); }
        .badge-price { font-size: 1rem; }
        .footer { background: var(--dark); color: #cbd5e1; padding: 40px 0 20px; margin-top: 60px; }
        .footer a { color: #93c5fd; text-decoration: none; }
        .section-title { font-weight: 800; color: var(--dark); }
        .filter-box { background: #fff; border-radius: 14px; padding: 20px; box-shadow: 0 6px 20px rgba(15,23,42,.06); }
        .table thead { background: #eef2ff; }
        @media (max-width: 768px) { .hero h1 { font-size: 2.2rem; } }
    </style>
    @stack('styles')
</head>
<body>
    @include('partials.navbar')
    <main class="container py-4">
        @include('partials.alerts')
        @yield('content')
    </main>
    @include('partials.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>