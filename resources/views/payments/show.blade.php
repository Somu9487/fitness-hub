@extends('layouts.app')
@section('title', 'Invoice '.$payment->invoice_no)
@section('page-title', 'Payment Details')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('payments.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
    <span class="text-muted small">Back to Payments</span>
    <div class="ms-auto d-flex gap-2">
        @if($payment->status === 'pending')
        <form method="POST" action="{{ route('payments.markpaid', $payment) }}">
            @csrf
            <button class="btn btn-success text-white btn-sm"><i class="bi bi-check-lg me-1"></i>Mark as Paid</button>
        </form>
        @endif
        <button onclick="window.print()" class="btn btn-light btn-sm"><i class="bi bi-printer me-1"></i>Print</button>
    </div>
</div>

<div class="row justify-content-center">
<div class="col-lg-7">
<div class="stat-card" id="invoice">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h4 class="fw-700 mb-0" style="color:#e63946;">GymPro</h4>
            <div class="text-muted small">Gym Management System</div>
        </div>
        <div class="text-end">
            <div class="fs-5 fw-700">INVOICE</div>
            <code class="small">{{ $payment->invoice_no }}</code>
            <div class="text-muted small">{{ $payment->created_at->format('d M Y') }}</div>
        </div>
    </div>

    <hr>

    <!-- Bill To -->
    <div class="row mb-4">
        <div class="col-6">
            <div class="text-muted small fw-500 mb-1 text-uppercase" style="letter-spacing:.05em;">Bill To</div>
            <div class="fw-600">{{ $payment->member->name }}</div>
            <div class="small text-muted">{{ $payment->member->member_id }}</div>
            <div class="small text-muted">{{ $payment->member->phone }}</div>
            <div class="small text-muted">{{ $payment->member->email }}</div>
        </div>
        <div class="col-6 text-end">
            <div class="text-muted small fw-500 mb-1 text-uppercase" style="letter-spacing:.05em;">Status</div>
            <span class="badge badge-{{ $payment->status }} px-3 py-2 fs-6">{{ ucfirst($payment->status) }}</span>
            @if($payment->paid_date)
            <div class="small text-muted mt-1">Paid on {{ $payment->paid_date->format('d M Y') }}</div>
            @endif
            @if($payment->due_date)
            <div class="small text-muted">Due: {{ $payment->due_date->format('d M Y') }}</div>
            @endif
        </div>
    </div>

    <!-- Line Items -->
    <table class="table table-bordered align-middle">
        <thead style="background:#f8f9fa;">
            <tr>
                <th>Description</th>
                <th class="text-end" style="width:130px;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    @if($payment->membership && $payment->membership->plan)
                    <div class="fw-500">{{ $payment->membership->plan->name }} Membership</div>
                    <div class="small text-muted">
                        {{ $payment->membership->start_date->format('d M Y') }} →
                        {{ $payment->membership->end_date->format('d M Y') }}
                    </div>
                    @else
                    <div class="fw-500">Membership / Service Fee</div>
                    @endif
                    @if($payment->notes)
                    <div class="small text-muted">{{ $payment->notes }}</div>
                    @endif
                </td>
                <td class="text-end">₹{{ number_format($payment->amount, 2) }}</td>
            </tr>
            @if($payment->discount > 0)
            <tr>
                <td class="text-success small">Discount</td>
                <td class="text-end text-success">-₹{{ number_format($payment->discount, 2) }}</td>
            </tr>
            @endif
        </tbody>
        <tfoot>
            <tr style="background:#f8f9fa;">
                <td class="fw-600">Net Payable</td>
                <td class="text-end fw-700 fs-5">₹{{ number_format($payment->net_amount, 2) }}</td>
            </tr>
            @if($payment->paid_amount > 0)
            <tr>
                <td class="text-muted small">Paid Amount</td>
                <td class="text-end text-success fw-500">₹{{ number_format($payment->paid_amount, 2) }}</td>
            </tr>
            @if($payment->due_amount > 0)
            <tr>
                <td class="text-muted small">Balance Due</td>
                <td class="text-end text-danger fw-500">₹{{ number_format($payment->due_amount, 2) }}</td>
            </tr>
            @endif
            @endif
        </tfoot>
    </table>

    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="small text-muted">
            Payment method: <strong class="text-capitalize">{{ str_replace('_',' ',$payment->payment_method) }}</strong>
        </div>
        <div class="text-muted small">Thank you for being a GymPro member! 💪</div>
    </div>
</div>
</div>
</div>

<style>@media print { .topbar, .sidebar, .d-flex.align-items-center.gap-2.mb-4, nav { display:none !important; } .main-content { margin-left:0 !important; } }</style>
@endsection