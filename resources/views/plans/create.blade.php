@extends('layouts.app')

@section('title', isset($plan) ? 'Edit Plan' : 'Create Plan')
@section('page-title', isset($plan) ? 'Edit Plan' : 'Create Membership Plan')

@section('content')

<style>
    /* STAT CARD & FORM STYLE */
    .stat-card {
        background: #fff;
        border-radius: 18px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,.06);
    }

    .form-control, .form-select {
        border-radius: 10px;
        padding: 10px 14px;
        border: 1px solid #e5e7eb;
    }

    .form-control:focus {
        border-color: #22c55e;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
    }

    /* TOGGLE SWITCH CUSTOM CSS */
    .switch {
        position: relative;
        display: inline-block;
        width: 46px;
        height: 24px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #e5e7eb;
        transition: 0.3s;
        border-radius: 999px;
    }

    .slider:before {
        content: "";
        position: absolute;
        height: 18px;
        width: 18px;
        left: 3px;
        top: 3px;
        background: white;
        transition: 0.3s;
        border-radius: 50%;
    }

    input:checked + .slider {
        background-color: #22c55e;
    }

    input:checked + .slider:before {
        transform: translateX(22px);
    }

    .visibility-toggle {
        background: #f8fafc;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
    }
</style>

<div class="row justify-content-center py-4">
    <div class="col-lg-6">

        <div class="d-flex align-items-center gap-2 mb-4">
            <a href="{{ route('plans.index') }}" class="btn btn-light btn-sm shadow-sm rounded-circle">
                <i class="bi bi-arrow-left"></i>
            </a>
            <span class="text-muted small fw-medium">Back to Plans</span>
        </div>

        <div class="stat-card">
            <h5 class="fw-bold mb-4">{{ isset($plan) ? '👤 Update Plan Details' : '📦 Create New Plan' }}</h5>

            <form method="POST" action="{{ isset($plan) ? route('plans.update', $plan) : route('plans.store') }}">
                @csrf
                @if(isset($plan)) @method('PUT') @endif

                {{-- ERROR ALERTS --}}
                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label small fw-bold">Plan Name *</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', $plan->name ?? '') }}" placeholder="e.g. Monthly Pro" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Price (₹) *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">₹</span>
                            <input type="number" name="price" class="form-control"
                                value="{{ old('price', $plan->price ?? '') }}" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Duration (Days) *</label>
                        <select name="duration" class="form-select" required>
                            @php $selected = old('duration', $plan->duration ?? 30); @endphp
                            <option value="30" {{ $selected == 30 ? 'selected' : '' }}>30 days</option>
                            <option value="60" {{ $selected == 60 ? 'selected' : '' }}>60 days</option>
                            <option value="90" {{ $selected == 90 ? 'selected' : '' }}>90 days</option>
                            <option value="180" {{ $selected == 180 ? 'selected' : '' }}>180 days</option>
                            <option value="365" {{ $selected == 365 ? 'selected' : '' }}>365 days</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Short Description</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Briefly describe what's included">{{ old('description', $plan->description ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Plan Features</label>
                    <textarea name="features_text" class="form-control" rows="4" placeholder="Enter each feature on a new line">{{ old('features_text', isset($plan) ? implode("\n", $plan->features ?? []) : '') }}</textarea>
                    <div class="form-text x-small">Type one feature per line.</div>
                </div>

                <div class="col-md-12 mt-4 mb-4">
                    <label class="form-label d-block mb-2 fw-bold text-dark">Plan Visibility</label>
                    <div class="visibility-toggle d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-dark d-block fw-medium" style="font-size: 0.9rem;">Available for members</span>
                            <small class="text-muted">Disable this to hide the plan from users.</small>
                        </div>
                        <label class="switch">
                            {{-- Default value for unchecked state --}}
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" 
                                {{ old('is_active', $plan->is_active ?? 1) == 1 ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2">
                    <a href="{{ route('plans.index') }}" class="btn btn-light px-4 fw-medium">Cancel</a>
                    <button type="submit" class="btn btn-success px-4 fw-medium shadow-sm">
                        <i class="bi bi-check-circle me-1"></i>
                        {{ isset($plan) ? 'Update Plan' : 'Create Plan' }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection