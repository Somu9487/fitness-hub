@extends('layouts.app')
@section('title', 'Edit Plan')
@section('page-title', 'Edit Membership Plan')

@section('content')
<div style="max-width:600px;">

<div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.5rem;">
    <a href="{{ route('plans.index') }}" class="btn-icon"><i class="bi bi-arrow-left"></i></a>
    <span style="color:var(--text-3);font-size:.85rem;">Back to Plans</span>
</div>

@php
    // Safely decode features — handle string, array, or null
    $featuresRaw = $plan->features;
    if (is_string($featuresRaw)) {
        $featuresArr = json_decode($featuresRaw, true) ?? [];
    } elseif (is_array($featuresRaw)) {
        $featuresArr = $featuresRaw;
    } else {
        $featuresArr = [];
    }
    $featuresText = old('features_text', implode("\n", $featuresArr));
@endphp

<div class="card-dark">
<form method="POST" action="{{ route('plans.update', $plan) }}">
@csrf
@method('PUT')

    <div class="mb-3">
        <label class="form-label-dark">Plan Name <span style="color:var(--accent);">*</span></label>
        <input type="text" name="name" class="form-ctrl"
            value="{{ old('name', $plan->name) }}"
            placeholder="e.g. Monthly Standard" required>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label-dark">Price (₹) <span style="color:var(--accent);">*</span></label>
            <input type="number" name="price" class="form-ctrl"
                value="{{ old('price', $plan->price) }}"
                min="0" step="0.01" required>
        </div>
        <div class="col-md-6">
            <label class="form-label-dark">Duration <span style="color:var(--accent);">*</span></label>
            <select name="duration_days" class="form-ctrl" required>
                @php $sel = old('duration_days', $plan->duration_days ?? 30); @endphp
                <option value="30"  {{ $sel==30  ? 'selected':'' }}>30 days — 1 Month</option>
                <option value="60"  {{ $sel==60  ? 'selected':'' }}>60 days — 2 Months</option>
                <option value="90"  {{ $sel==90  ? 'selected':'' }}>90 days — 3 Months</option>
                <option value="180" {{ $sel==180 ? 'selected':'' }}>180 days — 6 Months</option>
                <option value="365" {{ $sel==365 ? 'selected':'' }}>365 days — 1 Year</option>
            </select>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label-dark">Description</label>
        <textarea name="description" class="form-ctrl" rows="2"
            placeholder="Brief plan description...">{{ old('description', $plan->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label-dark">
            Features
            <span style="color:var(--text-3);font-weight:400;">(one per line)</span>
        </label>
        <textarea name="features_text" class="form-ctrl" rows="5"
            placeholder="Unlimited gym access&#10;Locker room&#10;Personal trainer">{{ $featuresText }}</textarea>
    </div>

    <div class="mb-4" style="display:flex;align-items:center;gap:.6rem;">
        <input type="checkbox" name="is_active" id="isActive" value="1"
            {{ old('is_active', $plan->is_active) ? 'checked' : '' }}
            style="width:16px;height:16px;accent-color:var(--accent);">
        <label for="isActive" style="font-size:.85rem;color:var(--text-2);cursor:pointer;margin:0;">
            Plan is active and visible
        </label>
    </div>

    <div style="display:flex;gap:.75rem;justify-content:flex-end;">
        <a href="{{ route('plans.index') }}" class="btn-ghost">Cancel</a>
        <button type="submit" class="btn-accent" style="padding:.6rem 1.8rem;">
            <i class="bi bi-check-circle-fill"></i> Update Plan
        </button>
    </div>

</form>
</div>
</div>
@endsection