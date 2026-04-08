@extends('layouts.app')
@section('title', 'Add Member')
@section('page-title', 'Add New Member')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('members.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
    <span class="text-muted small">Back to Members</span>
</div>

<form method="POST" action="{{ route('members.store') }}">
@csrf

<!-- Personal Info -->
<div class="stat-card mb-3">
    <h6 class="fw-600 mb-3 d-flex align-items-center gap-2">
        <span style="background:#fee2e2;color:#e63946;width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-person-fill"></i>
        </span> Personal Information
    </h6>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label small fw-500">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Phone <span class="text-danger">*</span></label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-500">Gender <span class="text-danger">*</span></label>
            <select name="gender" class="form-select" required>
                <option value="male"   {{ old('gender')=='male'   ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender')=='female' ? 'selected' : '' }}>Female</option>
                <option value="other"  {{ old('gender')=='other'  ? 'selected' : '' }}>Other</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-500">Date of Birth</label>
            <input type="date" name="dob" class="form-control" value="{{ old('dob') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-500">Blood Group</label>
            <select name="blood_group" class="form-select">
                <option value="">Select</option>
                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                <option value="{{ $bg }}" {{ old('blood_group')==$bg ? 'selected' : '' }}>{{ $bg }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-500">Emergency Contact</label>
            <input type="text" name="emergency_contact" class="form-control"
                value="{{ old('emergency_contact') }}" placeholder="Name & phone">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-500">Joined Date <span class="text-danger">*</span></label>
            <input type="date" name="joined_date" class="form-control"
                value="{{ old('joined_date', today()->toDateString()) }}" required>
        </div>
        <div class="col-12">
            <label class="form-label small fw-500">Address</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
        </div>
    </div>
</div>

<!-- Membership -->
<div class="stat-card mb-3">
    <h6 class="fw-600 mb-3 d-flex align-items-center gap-2">
        <span style="background:#dcfce7;color:#16a34a;width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-card-list"></i>
        </span>
        Assign Membership Plan
        <span class="text-muted small fw-400">(optional)</span>
    </h6>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label small fw-500">Plan</label>
            <select name="plan_id" class="form-select" id="planSelect" onchange="updatePlanInfo(this)">
                <option value="">No plan (add later)</option>
                @foreach($plans as $plan)
                <option value="{{ $plan->id }}"
                    data-price="{{ $plan->price }}"
                    data-days="{{ $plan->duration_days }}"
                    {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                    {{ $plan->name }} — ₹{{ number_format($plan->price) }} / {{ $plan->duration_label }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Payment Method</label>
            <select name="payment_method" class="form-select">
                <option value="cash">Cash</option>
                <option value="card">Card</option>
                <option value="upi">UPI</option>
                <option value="bank_transfer">Bank Transfer</option>
            </select>
        </div>
        <div class="col-12" id="planInfoBox" style="display:none;">
            <div class="alert alert-info d-flex gap-3 align-items-center py-2 mb-0">
                <i class="bi bi-info-circle-fill"></i>
                <span>
                    Plan: <strong id="planName"></strong> &nbsp;|&nbsp;
                    Duration: <strong id="planDays"></strong> days &nbsp;|&nbsp;
                    Fee: <strong id="planPrice"></strong>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Submit Buttons -->
<div class="stat-card">
    <div class="d-flex gap-3 align-items-center justify-content-between">
        <a href="{{ route('members.index') }}" class="btn btn-light px-4">
            <i class="bi bi-x-lg me-1"></i> Cancel
        </a>
        <button type="submit" class="btn px-5 py-2 text-white fw-600"
            style="background:#e63946;border:none;border-radius:10px;font-size:1rem;">
            <i class="bi bi-check-circle-fill me-2"></i> Save Member
        </button>
    </div>
</div>

</form>
</div>
</div>
@endsection

@push('scripts')
<script>
function updatePlanInfo(sel) {
    const box = document.getElementById('planInfoBox');
    const opt = sel.options[sel.selectedIndex];
    if (!sel.value) { box.style.display = 'none'; return; }
    box.style.display = 'block';
    document.getElementById('planName').textContent  = opt.text.split('—')[0].trim();
    document.getElementById('planDays').textContent  = opt.dataset.days;
    document.getElementById('planPrice').textContent = '₹' + parseInt(opt.dataset.price).toLocaleString('en-IN');
}
</script>
@endpush