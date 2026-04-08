@extends('layouts.app')
@section('title','Add Trainer')
@section('page-title','Add Trainer')

@section('content')

<div class="container" style="max-width:950px;">

    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <a href="{{ route('trainers.index') }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left"></i> Back to Trainers
        </a>
    </div>

    <!-- CARD -->
    <div class="stat-card shadow-sm">

        <h5 class="fw-700 mb-4">
            <i class="bi bi-person-badge me-2 text-primary"></i> Trainer Information
        </h5>

        <!-- ✅ FIXED FORM -->
        <form method="POST" action="{{ route('trainers.store') }}">
            @csrf

            <div class="row g-3">

                <!-- Name -->
                <div class="col-md-6">
                    <label class="form-label small fw-500">Full Name *</label>
                    <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter full name" required>
                </div>

                <!-- Email -->
                <div class="col-md-6">
                    <label class="form-label small fw-500">Email *</label>
                    <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter email" required>
                </div>

                <!-- Phone -->
                <div class="col-md-6">
                    <label class="form-label small fw-500">Phone *</label>
                    <input type="text" name="phone" class="form-control" placeholder="Enter phone" required>
                </div>

                <!-- Specialization -->
                <div class="col-md-6">
                    <label class="form-label small fw-500">Specialization</label>
                    <input type="text" name="specialization" class="form-control" placeholder="Weight Training, Yoga">
                </div>

                <!-- Experience -->
                <div class="col-md-4">
                    <label class="form-label small fw-500">Experience (Years)</label>
                    <input type="number" name="experience" class="form-control" min="0">
                </div>

                <!-- Price per session -->
                <div class="col-md-4">
                    <label class="form-label small fw-500">Price / Session (₹)</label>
                    <input type="number" name="price_per_session" class="form-control">
                </div>

                <!-- Price per month -->
                <div class="col-md-4">
                    <label class="form-label small fw-500">Price / Month (₹)</label>
                    <input type="number" name="price_per_month" class="form-control">
                </div>

                <!-- Bio -->
                <div class="col-md-12">
                    <label class="form-label small fw-500">Bio / About</label>
                    <textarea name="bio" rows="3" class="form-control" placeholder="Trainer background, expertise..."></textarea>
                </div>

                <!-- Certifications -->
                <div class="col-md-12">
                    <label class="form-label small fw-500">Certifications</label>
                    <textarea name="certifications" rows="2" class="form-control" placeholder="One per line"></textarea>
                </div>

                <!-- Active -->
                <div class="col-md-12">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_active" checked>
                        <label class="form-check-label small">Trainer is active and available</label>
                    </div>
                </div>

            </div>

            <!-- ACTION BUTTONS -->
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('trainers.index') }}" class="btn btn-light">
                    Cancel
                </a>

                <button type="submit" class="btn btn-gym px-4 shadow">
                    <i class="bi bi-check-circle me-1"></i> Save Trainer
                </button>
            </div>

        </form>

    </div>
</div>

@endsection