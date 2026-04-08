@extends('layouts.app')

@section('title', isset($plan) ? 'Edit Plan' : 'Create Plan')
@section('page-title', isset($plan) ? 'Edit Plan' : 'Create Membership Plan')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-6">

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('plans.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <span class="text-muted small">Back to Plans</span>
</div>

<div class="stat-card">

<form method="POST" action="{{ isset($plan) ? route('plans.update', $plan) : route('plans.store') }}">
@csrf
@if(isset($plan)) @method('PUT') @endif

{{-- ✅ ERROR SHOW --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <!-- Plan Name -->
    <div class="mb-3">
        <label class="form-label small fw-500">Plan Name *</label>
        <input type="text" name="name" class="form-control"
            value="{{ old('name', $plan->name ?? '') }}" required>
    </div>

    <!-- Price + Duration -->
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label small fw-500">Price (₹) *</label>
            <div class="input-group">
                <span class="input-group-text">₹</span>
                <input type="number" name="price" class="form-control"
                    value="{{ old('price', $plan->price ?? '') }}" required>
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label small fw-500">Duration (Days) *</label>
            <select name="duration" class="form-select" required>
                @php $selected = old('duration', $plan->duration ?? 30); @endphp
                <option value="30" {{ $selected==30?'selected':'' }}>30 days</option>
                <option value="60" {{ $selected==60?'selected':'' }}>60 days</option>
                <option value="90" {{ $selected==90?'selected':'' }}>90 days</option>
                <option value="180" {{ $selected==180?'selected':'' }}>180 days</option>
                <option value="365" {{ $selected==365?'selected':'' }}>365 days</option>
            </select>
        </div>
    </div>

    <!-- Description -->
    <div class="mb-3">
        <label class="form-label small fw-500">Description</label>
        <textarea name="description" class="form-control" rows="2">
{{ old('description', $plan->description ?? '') }}
        </textarea>
    </div>

    <!-- Features -->
    <div class="mb-3">
        <label class="form-label small fw-500">Features</label>
        <textarea name="features_text" class="form-control" rows="4">
{{ old('features_text', isset($plan) ? implode("\n", $plan->features ?? []) : '') }}
        </textarea>
    </div>

    <!-- Submit -->
    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('plans.index') }}" class="btn btn-light">Cancel</a>

        <button type="submit" class="btn btn-success px-4">
            {{ isset($plan) ? 'Update Plan' : 'Create Plan' }}
        </button>
    </div>

</form>

</div>
</div>
</div>
@endsection