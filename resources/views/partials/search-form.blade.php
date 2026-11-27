<form method="GET" action="{{ route('packages.index') }}" class="filter-box">
    <div class="row g-3 align-items-end">
        <div class="col-md-3">
            <label for="destination" class="form-label small fw-semibold">Destination</label>
            <input type="text" id="destination" name="destination" class="form-control" placeholder="e.g. Goa" value="{{ request('destination') }}">
        </div>
        <div class="col-md-2">
            <label for="duration_days" class="form-label small fw-semibold">Duration (days)</label>
            <input type="number" id="duration_days" name="duration_days" class="form-control" min="1" placeholder="3" value="{{ request('duration_days') }}">
        </div>
        <div class="col-md-2">
            <label for="min_price" class="form-label small fw-semibold">Min Price</label>
            <input type="number" id="min_price" name="min_price" class="form-control" min="0" step="0.01" placeholder="5000" value="{{ request('min_price') }}">
        </div>
        <div class="col-md-2">
            <label for="max_price" class="form-label small fw-semibold">Max Price</label>
            <input type="number" id="max_price" name="max_price" class="form-control" min="0" step="0.01" placeholder="10000" value="{{ request('max_price') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Search</button>
            <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>

    @if (request('min_price') && request('max_price') && (float) request('min_price') > (float) request('max_price'))
        <div class="text-danger small mt-2">
            <i class="bi bi-exclamation-circle"></i> Minimum price cannot be greater than maximum price.
        </div>
    @endif
</form>