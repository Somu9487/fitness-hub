@extends('layouts.app')
@section('title', $member->name.' — Payments')
@section('page-title', 'Member Payments')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('members.show', $member) }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div class="member-avatar" style="width:32px;height:32px;font-size:.75rem;">{{ substr($member->name,0,2) }}</div>
    <span class="fw-600">{{ $member->name }}</span>
    <code class="small text-muted">{{ $member->member_id }}</code>
    <div class="ms-auto">
        <a href="{{ route('payments.create') }}" class="btn btn-gym text-white btn-sm">
            <i class="bi bi-plus-lg me-1"></i>New Payment
        </a>
    </div>
</div>

<!-- Summary -->
@php
    $totalPaid = $payments->where('status','paid')->sum('paid_amount');
    $totalPending = $payments->where('status','pending')->sum('amount');
@endphp
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="fs-3 fw-700 text-success">₹{{ number_format($totalPaid) }}</div>
            <div class="text-muted small">Total Paid</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="fs-3 fw-700 text-warning">₹{{ number_format($totalPending) }}</div>
            <div class="text-muted small">Pending Amount</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="fs-3 fw-700">{{ $payments->count() }}</div>
            <div class="text-muted small">Total Invoices</div>
        </div>
    </div>
</div>

<div class="stat-card">
    <h6 class="fw-600 mb-3">Payment History</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th>Invoice</th><th>Plan</th><th>Amount</th><th>Method</th><th>Date</th><th>Status</th><th></th>
            </tr></thead>
            <tbody>
            @forelse($payments as $pay)
            <tr>
                <td>
                    <a href="{{ route('payments.show', $pay) }}" class="text-decoration-none">
                        <code class="small text-primary">{{ $pay->invoice_no }}</code>
                    </a>
                </td>
                <td class="small">
                    @if($pay->membership && $pay->membership->plan)
                        {{ $pay->membership->plan->name }}
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td class="fw-500">₹{{ number_format($pay->amount) }}</td>
                <td class="small text-capitalize">{{ str_replace('_',' ',$pay->payment_method) }}</td>
                <td class="small">{{ $pay->created_at->format('d M Y') }}</td>
                <td><span class="badge badge-{{ $pay->status }}">{{ ucfirst($pay->status) }}</span></td>
                <td>
                    @if($pay->status === 'pending')
                    <form method="POST" action="{{ route('payments.markpaid', $pay) }}">
                        @csrf
                        <button class="btn btn-sm btn-success text-white" title="Mark Paid">
                            <i class="bi bi-check-lg"></i>
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    <i class="bi bi-receipt fs-2 d-block mb-2 opacity-25"></i>
                    No payment records for this member.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
