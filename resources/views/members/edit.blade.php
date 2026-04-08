@extends('layouts.app')
@section('title', 'Edit Member')
@section('page-title', 'Edit Member')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('members.show', $member) }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
    <span class="text-muted small">Back to Profile</span>
</div>

<form method="POST" action="{{ route('members.update', $member) }}">
@csrf @method('PUT')

<div class="stat-card mb-3">
    <h6 class="fw-600 mb-3">Personal Information</h6>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label small fw-500">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $member->name) }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $member->email) }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Phone <span class="text-danger">*</span></label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $member->phone) }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-500">Gender</label>
            <select name="gender" class="form-select">
                @foreach(['male','female','other'] as $g)
                <option value="{{ $g }}" {{ old('gender',$member->gender)==$g?'selected':'' }}>{{ ucfirst($g) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-500">Status</label>
            <select name="status" class="form-select">
                @foreach(['active','inactive','expired'] as $s)
                <option value="{{ $s }}" {{ old('status',$member->status)==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-500">Date of Birth</label>
            <input type="date" name="dob" class="form-control" value="{{ old('dob', $member->dob?->toDateString()) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-500">Blood Group</label>
            <select name="blood_group" class="form-select">
                <option value="">Select</option>
                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                <option value="{{ $bg }}" {{ old('blood_group',$member->blood_group)==$bg?'selected':'' }}>{{ $bg }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-500">Joined Date</label>
            <input type="date" name="joined_date" class="form-control" value="{{ old('joined_date', $member->joined_date->toDateString()) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Emergency Contact</label>
            <input type="text" name="emergency_contact" class="form-control" value="{{ old('emergency_contact', $member->emergency_contact) }}">
        </div>
        <div class="col-12">
            <label class="form-label small fw-500">Address</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address', $member->address) }}</textarea>
        </div>
    </div>
</div>

<div class="d-flex gap-2 justify-content-end">
    <a href="{{ route('members.show', $member) }}" class="btn btn-light">Cancel</a>
    <button type="submit" class="btn btn-gym text-white px-4">
        <i class="bi bi-check-lg me-1"></i> Update Member
    </button>
</div>
</form>
</div>
</div>
@endsection