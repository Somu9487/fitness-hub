@extends('layouts.app')
@section('title', 'Edit Payment')
@section('page-title', 'Edit Payment')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('payments.show', $payment) }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
    <span class="text-muted small">Back to Invoice</span>
</div>

<div class="stat-card">
<form method="POST" action="{{ route('payments.update', $payment) }}">
@csrf @method('PUT')
    <h6 class="fw-600 mb-3">Edit Payment — <code>{{ $payment->invoice_no }}</code></h6>

    <div class="row g-3">
        <div class="col-12">
            <label class="form-label small fw-500">Member</label>
            <input type="text" class="form-control" value="{{ $payment->member->name }} ({{ $payment->member->member_id }})" disabled>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Amount (₹)</label>
            <div class="input-group">
                <span class="input-group-text">₹</span>
                <input type="number" name="amount" class="form-control" value="{{ old('amount', $payment->amount) }}" required>
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Discount (₹)</label>
            <div class="input-group">
                <span class="input-group-text">₹</span>
                <input type="number" name="discount" class="form-control" value="{{ old('discount', $payment->discount) }}">
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Paid Amount (₹)</label>
            <div class="input-group">
                <span class="input-group-text">₹</span>
                <input type="number" name="paid_amount" class="form-control" value="{{ old('paid_amount', $payment->paid_amount) }}">
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Payment Method</label>
            <select name="payment_method" class="form-select">
                @foreach(['cash'=>'Cash','card'=>'Card','upi'=>'UPI','bank_transfer'=>'Bank Transfer'] as $k=>$v)
                <option value="{{ $k }}" {{ old('payment_method',$payment->payment_method)==$k?'selected':'' }}>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Status</label>
            <select name="status" class="form-select">
                @foreach(['pending','paid','partial','cancelled'] as $s)
                <option value="{{ $s }}" {{ old('status',$payment->status)==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Due Date</label>
            <input type="date" name="due_date" class="form-control" value="{{ old('due_date', $payment->due_date?->toDateString()) }}">
        </div>
        <div class="col-12">
            <label class="form-label small fw-500">Notes</label>
            <textarea name="notes" class="form-control" rows="2">{{ old('notes', $payment->notes) }}</textarea>
        </div>
    </div>

    <div class="d-flex gap-2 justify-content-end mt-4">
        <a href="{{ route('payments.show', $payment) }}" class="btn btn-light">Cancel</a>
        <button type="submit" class="btn btn-gym text-white px-4">
            <i class="bi bi-check-lg me-1"></i> Update Payment
        </button>
    </div>
</form>
</div>
</div>
</div>
@endsection