@extends('layouts.app')

@section('title', 'Page Not Found - ' . config('app.name'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 text-center py-5">
        <i class="bi bi-compass display-1 text-primary"></i>
        <h1 class="section-title mt-3">404 — Page Not Found</h1>
        <p class="text-muted mb-4">
            The page you are looking for does not exist or has been moved.
        </p>
        <a href="{{ route('home') }}" class="btn btn-primary">
            <i class="bi bi-house"></i> Go to Home
        </a>
    </div>
</div>
@endsection