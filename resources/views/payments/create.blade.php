@extends('layouts.app')
@section('title', 'New Payment')
@section('page-title', 'Record Payment')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('payments.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
    <span class="text-muted small">Back to Payments</span>
</div>

<form method="POST" action="{{ route('payments.store') }}">
@csrf
<div class="stat-card mb-3">
    <h6 class="fw-600 mb-3">Payment Details</h6>
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label small fw-500">Member <span class="text-danger">*</span></label>
            <select name="member_id" class="form-select" required>
                <option value="">Select member...</option>
                @foreach($members as $m)
                <option value="{{ $m->id }}" {{ old('member_id')==$m->id?'selected':'' }}>
                    {{ $m->name }} ({{ $m->member_id }})
                </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label small fw-500">Amount (₹) <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text">₹</span>
                <input type="number" name="amount" class="form-control" value="{{ old('amount') }}" min="0" step="0.01" required id="amountInput">
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Discount (₹)</label>
            <div class="input-group">
                <span class="input-group-text">₹</span>
                <input type="number" name="discount" class="form-control" value="{{ old('discount', 0) }}" min="0" step="0.01" id="discountInput">
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label small fw-500">Paid Amount (₹)</label>
            <div class="input-group">
                <span class="input-group-text">₹</span>
                <input type="number" name="paid_amount" class="form-control" value="{{ old('paid_amount', 0) }}" min="0" step="0.01" id="paidInput">
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Payment Method <span class="text-danger">*</span></label>
            <select name="payment_method" class="form-select" required>
                <option value="cash">Cash</option>
                <option value="card">Card</option>
                <option value="upi">UPI</option>
                <option value="bank_transfer">Bank Transfer</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label small fw-500">Status <span class="text-danger">*</span></label>
            <select name="status" class="form-select" required>
                <option value="pending" {{ old('status','pending')=='pending'?'selected':'' }}>Pending</option>
                <option value="paid" {{ old('status')=='paid'?'selected':'' }}>Paid</option>
                <option value="partial" {{ old('status')=='partial'?'selected':'' }}>Partial</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-500">Due Date</label>
            <input type="date" name="due_date" class="form-control" value="{{ old('due_date', today()->toDateString()) }}">
        </div>

        <div class="col-12">
            <label class="form-label small fw-500">Link to Plan (for new membership)</label>
            <select name="plan_id" class="form-select">
                <option value="">No plan / renewing existing</option>
                @foreach($plans as $plan)
                <option value="{{ $plan->id }}" {{ old('plan_id')==$plan->id?'selected':'' }}>
                    {{ $plan->name }} — ₹{{ number_format($plan->price) }} / {{ $plan->duration_label }}
                </option>
                @endforeach
            </select>
            <div class="form-text">If selected and status is "Paid", a new membership will be created automatically.</div>
        </div>

        <div class="col-12">
            <label class="form-label small fw-500">Notes</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="Any additional notes...">{{ old('notes') }}</textarea>
        </div>

        <!-- Net summary -->
        <div class="col-12">
            <div class="p-3 rounded-3" style="background:#f8f9fa;">
                <div class="d-flex justify-content-between small">
                    <span class="text-muted">Amount</span><span id="summaryAmount">₹0</span>
                </div>
                <div class="d-flex justify-content-between small">
                    <span class="text-muted">Discount</span><span class="text-danger" id="summaryDiscount">-₹0</span>
                </div>
                <hr class="my-2">
                <div class="d-flex justify-content-between fw-600">
                    <span>Net Payable</span><span id="summaryNet">₹0</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 justify-content-end">
    <a href="{{ route('payments.index') }}" class="btn btn-light">Cancel</a>
    <button type="submit" class="btn btn-gym text-white px-4">
        <i class="bi bi-check-lg me-1"></i> Save Payment
    </button>
</div>
</form>
</div>
</div>
@endsection

@push('scripts')
<script>
function updateSummary() {
    const amt = parseFloat(document.getElementById('amountInput').value)||0;
    const disc = parseFloat(document.getElementById('discountInput').value)||0;
    const net = amt - disc;
    document.getElementById('summaryAmount').textContent = '₹'+amt.toLocaleString('en-IN');
    document.getElementById('summaryDiscount').textContent = '-₹'+disc.toLocaleString('en-IN');
    document.getElementById('summaryNet').textContent = '₹'+net.toLocaleString('en-IN');
}
document.getElementById('amountInput').addEventListener('input', updateSummary);
document.getElementById('discountInput').addEventListener('input', updateSummary);
</script>
@endpush