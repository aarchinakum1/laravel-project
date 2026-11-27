@extends('layouts.admin')

@section('title', 'Edit Package - ' . config('app.name'))
@section('heading', 'Edit Package')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.packages.update', $package->id) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="destination" class="form-label small fw-semibold">Destination <span class="text-danger">*</span></label>
                    <input type="text" id="destination" name="destination" class="form-control @error('destination') is-invalid @enderror" value="{{ old('destination', $package->destination) }}" required>
                    @error('destination') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="duration_days" class="form-label small fw-semibold">Duration (days) <span class="text-danger">*</span></label>
                    <input type="number" id="duration_days" name="duration_days" class="form-control @error('duration_days') is-invalid @enderror" value="{{ old('duration_days', $package->duration_days) }}" min="1" required>
                    @error('duration_days') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="travel_start_date" class="form-label small fw-semibold">Travel Start Date</label>
                    <input type="date" id="travel_start_date" name="travel_start_date" class="form-control @error('travel_start_date') is-invalid @enderror" value="{{ old('travel_start_date', $package->travel_start_date ? \Carbon\Carbon::parse($package->travel_start_date)->format('Y-m-d') : '') }}">
                    @error('travel_start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="travel_end_date" class="form-label small fw-semibold">Travel End Date</label>
                    <input type="date" id="travel_end_date" name="travel_end_date" class="form-control @error('travel_end_date') is-invalid @enderror" value="{{ old('travel_end_date', $package->travel_end_date ? \Carbon\Carbon::parse($package->travel_end_date)->format('Y-m-d') : '') }}">
                    @error('travel_end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="season" class="form-label small fw-semibold">Season</label>
                    <input type="text" id="season" name="season" class="form-control @error('season') is-invalid @enderror" value="{{ old('season', $package->season) }}">
                    @error('season') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="price_per_person" class="form-label small fw-semibold">Price per Person <span class="text-danger">*</span></label>
                    <input type="number" id="price_per_person" name="price_per_person" class="form-control @error('price_per_person') is-invalid @enderror" value="{{ old('price_per_person', $package->price_per_person) }}" min="0.01" step="0.01" required>
                    @error('price_per_person') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="available_seats" class="form-label small fw-semibold">Available Seats <span class="text-danger">*</span></label>
                    <input type="number" id="available_seats" name="available_seats" class="form-control @error('available_seats') is-invalid @enderror" value="{{ old('available_seats', $package->available_seats) }}" min="0" required>
                    @error('available_seats') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="active" {{ old('status', $package->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $package->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label for="inclusions" class="form-label small fw-semibold">Inclusions <span class="text-danger">*</span></label>
                    <textarea id="inclusions" name="inclusions" rows="4" class="form-control @error('inclusions') is-invalid @enderror" required>{{ old('inclusions', $package->inclusions) }}</textarea>
                    @error('inclusions') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Package</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection