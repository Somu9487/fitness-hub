@extends('layouts.app')

@section('title','Edit Plan')
@section('page-title','Edit Plan')

@section('content')

@php
    // JSON decoding logic for features
    $features = $plan->features;

    if (is_string($features)) {
        $features = json_decode($features, true);
    }

    if (!is_array($features)) {
        $features = [];
    }
@endphp

<style>
    /* Card & Container Styling */
    .form-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0,0,0,.06);
    }

    /* Input Fields */
    .custom-input {
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        padding: 10px;
        transition: .2s;
    }

    .custom-input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 2px rgba(99,102,241,.15);
        outline: none;
    }

    /* Labels & Typography */
    .form-label {
        font-weight: 600;
        font-size: .85rem;
        margin-bottom: 6px;
        color: #374151;
    }

    /* Features Preview Section */
    .feature-preview {
        background: #f9fafb;
        border-radius: 12px;
        padding: 15px;
        border: 1px dashed #d1d5db;
        min-height: 150px;
    }

    .feature-item {
        font-size: 0.8rem;
        color: #4b5563;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
    }

    /* Buttons */
    .btn-dark {
        border-radius: 10px;
        background-color: #1f2937;
        border: none;
    }
    
    .btn-light {
        border-radius: 10px;
        background-color: #f3f4f6;
    }
</style>

<div class="container mt-4">

    <div class="mb-4">
        <a href="{{ route('plans.index') }}" class="text-decoration-none text-muted">
            ← Back to Plans
        </a>
    </div>

    <div class="form-card p-4">
        <h5 class="fw-bold mb-4 text-dark">📦 Edit Membership Plan</h5>

        <form method="POST" action="{{ route('plans.update', $plan->id) }}">
            @csrf
            @method('PUT')

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label">Plan Name *</label>
                    <input type="text" name="name" value="{{ old('name', $plan->name) }}" class="form-control custom-input" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Price (₹) *</label>
                    <input type="number" name="price" value="{{ old('price', $plan->price) }}" class="form-control custom-input" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Duration *</label>
                    <select name="duration" class="form-select custom-input">
                        <option value="30" {{ old('duration', $plan->duration) == 30 ? 'selected' : '' }}>30 Days</option>
                        <option value="60" {{ old('duration', $plan->duration) == 60 ? 'selected' : '' }}>60 Days</option>
                        <option value="90" {{ old('duration', $plan->duration) == 90 ? 'selected' : '' }}>90 Days</option>
                        <option value="180" {{ old('duration', $plan->duration) == 180 ? 'selected' : '' }}>180 Days</option>
                        <option value="365" {{ old('duration', $plan->duration) == 365 ? 'selected' : '' }}>365 Days</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label d-block">Plan Visibility</label>
                    <div class="form-check form-switch mt-2">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" {{ $plan->is_active ? 'checked' : '' }} value="1" class="form-check-input">
                        <label class="form-check-label">Available for members</label>
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Short Description</label>
                    <textarea name="description" rows="2" class="form-control custom-input">{{ old('description', $plan->description) }}</textarea>
                </div>

                <div class="col-md-7">
                    <label class="form-label text-primary">Features (one per line) *</label>
                    <textarea name="features" rows="6" class="form-control custom-input" placeholder="Example:&#10;Access to Gym&#10;Free Trainer&#10;Steam Bath">{{ old('features', is_array($features) ? implode("\n", $features) : $features) }}</textarea>
                    <small class="text-muted mt-1 d-block">Separate each feature by pressing Enter.</small>
                </div>

                <div class="col-md-5">
                    <label class="form-label">Current Saved Preview</label>
                    <div class="feature-preview">
                        <span class="badge bg-dark mb-2">
                            {{ count($features) }} Features
                        </span>

                        @if(count($features))
                        <div class="mt-2">
                            @foreach($features as $f)
                                <div class="feature-item">
                                    <i class="bi bi-check2-circle text-success me-2"></i> 
                                    {{ $f }}
                                </div>
                            @endforeach
                        </div>
                        @else
                        <p class="small text-muted mb-0">No features listed.</p>
                        @endif
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-end mt-5 gap-2">
                <a href="{{ route('plans.index') }}" class="btn btn-light px-4">Cancel</a>
                <button type="submit" class="btn btn-dark px-4">
                    <i class="bi bi-check-lg me-1"></i> Update Plan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection