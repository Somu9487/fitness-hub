@extends('layouts.app')

@section('title','Edit Trainer')
@section('page-title','Edit Trainer')

@section('content')

<style>
    /* Card Styling */
    .form-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0,0,0,.06);
    }

    /* Inputs Styling */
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

    /* Labels Styling */
    .form-label {
        font-weight: 500;
        font-size: .85rem;
        margin-bottom: 4px;
        color: #4b5563;
    }

    /* Button polish */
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
        <a href="{{ route('trainers.index') }}" class="text-decoration-none text-muted">
            ← Back to Trainers
        </a>
    </div>

    <div class="form-card p-4">

        <h5 class="fw-bold mb-4">👤 Trainer Information</h5>

        <form method="POST" action="{{ route('trainers.update', $trainer->id) }}">
            @csrf
            @method('PUT')

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $trainer->name) }}" class="form-control custom-input" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $trainer->email) }}" class="form-control custom-input" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone *</label>
                    <input type="text" name="phone" value="{{ old('phone', $trainer->phone) }}" class="form-control custom-input" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Specialization</label>
                    <input type="text" name="specialization" value="{{ old('specialization', $trainer->specialization) }}" class="form-control custom-input">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Experience (Years)</label>
                    <input type="number" name="experience_years" value="{{ old('experience_years', $trainer->experience_years) }}" class="form-control custom-input">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Price Per Session (₹)</label>
                    <input type="number" name="price_per_session" value="{{ old('price_per_session', $trainer->price_per_session) }}" class="form-control custom-input">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Price Per Month (₹)</label>
                    <input type="number" name="price_per_month" value="{{ old('price_per_month', $trainer->price_per_month) }}" class="form-control custom-input">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Bio / About</label>
                    <textarea name="bio" rows="3" class="form-control custom-input">{{ old('bio', $trainer->bio) }}</textarea>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Certifications</label>
                    <textarea name="certifications" rows="3" class="form-control custom-input">{{ old('certifications', is_array($trainer->certifications) ? implode("\n",$trainer->certifications) : $trainer->certifications) }}</textarea>
                </div>

                <div class="col-md-12">
                    <div class="form-check">
                        <input type="hidden" name="status" value="inactive"> {{-- Default value if unchecked --}}
                        <input type="checkbox" name="status" value="active" class="form-check-input"
                        {{ $trainer->status == 'active' ? 'checked' : '' }}>
                        <label class="form-check-label">Trainer is active</label>
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-end mt-4 gap-2">
                <a href="{{ route('trainers.index') }}" class="btn btn-light px-4">Cancel</a>
                <button type="submit" class="btn btn-dark px-4">✔ Update Trainer</button>
            </div>

        </form>

    </div>

</div>

@endsection