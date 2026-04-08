@extends('layouts.app')
@section('title', 'Payments')
@section('page-title', 'Payments')

@section('content')
<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="icon green" style="background:#dcfce7;color:#16a34a;width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Collected</div>
                    <div class="fs-5 fw-700 text-success">₹{{ number_format($totalCollected) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div style="background:#fef3c7;color:#d97706;width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Pending Amount</div>
                    <div class="fs-5 fw-700 text-warning">₹{{ number_format($pendingAmount) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 d-flex align-items-center justify-content-end">
        <a href="{{ route('payments.create') }}" class="btn btn-gym text-white">
            <i class="bi bi-plus-lg me-1"></i> New Payment
        </a>
    </div>
</div>

<!-- Filters -->
<div class="stat-card mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                @foreach(['paid','pending','partial','cancelled'] as $s)
                <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Payment Method</label>
            <select name="method" class="form-select form-select-sm">
                <option value="">All Methods</option>
                @foreach(['cash'=>'Cash','card'=>'Card','upi'=>'UPI','bank_transfer'=>'Bank Transfer'] as $k=>$v)
                <option value="{{ $k }}" {{ request('method')==$k?'selected':'' }}>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Month</label>
            <select name="month" class="form-select form-select-sm">
                <option value="">All Months</option>
                @for($m=1;$m<=12;$m++)
                <option value="{{ $m }}" {{ request('month')==$m?'selected':'' }}>{{ date('F',mktime(0,0,0,$m,1)) }}</option>
                @endfor
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-gym text-white btn-sm w-100">Filter</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('payments.index') }}" class="btn btn-light btn-sm w-100">Reset</a>
        </div>
    </form>
</div>

<div class="stat-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th>Invoice</th><th>Member</th><th>Amount</th><th>Method</th><th>Date</th><th>Status</th><th>Actions</th>
            </tr></thead>
            <tbody>
            @forelse($payments as $pay)
            <tr>
                <td><a href="{{ route('payments.show', $pay) }}" class="text-decoration-none"><code class="small text-primary">{{ $pay->invoice_no }}</code></a></td>
                <td>
                    <a href="{{ route('members.show', $pay->member) }}" class="text-dark text-decoration-none fw-500">{{ $pay->member->name }}</a>
                    <div class="text-muted" style="font-size:.75rem;">{{ $pay->member->member_id }}</div>
                </td>
                <td>
                    <div class="fw-500">₹{{ number_format($pay->amount) }}</div>
                    @if($pay->discount > 0)
                    <div class="text-muted" style="font-size:.75rem;">Disc: ₹{{ number_format($pay->discount) }}</div>
                    @endif
                </td>
                <td class="small text-capitalize">{{ str_replace('_',' ',$pay->payment_method) }}</td>
                <td class="small">{{ $pay->created_at->format('d M Y') }}</td>
                <td>
                    @if($pay->status == 'paid')
                        <span class="badge rounded-pill px-3 py-1"
                            style="background:#16a34a;color:#fff;font-size:.75rem;">
                            ✔ Paid
                        </span>

                    @elseif($pay->status == 'pending') 
                        <span class="badge rounded-pill px-3 py-1"
                            style="background:#facc15;color:#000;font-size:.75rem;">
                            ⏳ Pending
                        </span>

                    @elseif($pay->status == 'partial')
                        <span class="badge rounded-pill px-3 py-1"
                            style="background:#3b82f6;color:#fff;font-size:.75rem;">
                            ⚡ Partial
                        </span>

                    @elseif($pay->status == 'cancelled')
                        <span class="badge rounded-pill px-3 py-1"
                            style="background:#dc2626;color:#fff;font-size:.75rem;">
                            ✖ Cancelled
                        </span>

                    @else
                        <span class="badge bg-secondary px-3 py-1">
                            {{ ucfirst($pay->status) }}
                        </span>
                    @endif
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('payments.show', $pay) }}" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>
                        @if($pay->status === 'pending')
                        <form method="POST" action="{{ route('payments.markpaid', $pay) }}">
                            @csrf
                            <button class="btn btn-sm btn-success text-white" title="Mark Paid"><i class="bi bi-check-lg"></i></button>
                        </form>
                        @endif
                        <a href="{{ route('payments.edit', $pay) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted py-5">
                <i class="bi bi-cash-stack fs-1 d-block mb-2 opacity-25"></i>
                No payment records found.
            </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
    <div class="mt-3 d-flex justify-content-center">{{ $payments->withQueryString()->links() }}</div>
    @endif
</div>
@endsection