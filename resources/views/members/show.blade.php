@extends('layouts.app')
@section('title', $member->name)
@section('page-title', 'Member Profile')

@section('content')

<!-- HEADER -->
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('members.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <span class="text-muted small">Back to Members</span>

    <div class="ms-auto d-flex gap-2">
        <a href="{{ route('members.card', $member) }}" class="btn btn-light btn-sm">
            <i class="bi bi-credit-card me-1"></i>ID Card
        </a>
        <a href="{{ route('members.edit', $member) }}" class="btn btn-gym text-white btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
    </div>
</div>

<div class="row g-3">

    <!-- LEFT SIDE -->
    <div class="col-md-4">

        <!-- PROFILE -->
        <div class="stat-card text-center mb-3">
            <div class="member-avatar mx-auto mb-3" style="width:70px;height:70px;font-size:1.6rem;">
                {{ strtoupper(substr($member->name,0,2)) }}
            </div>

            <h5 class="fw-bold mb-1">{{ $member->name }}</h5>
            <code class="small text-muted">{{ $member->member_id ?? '—' }}</code>

            <div class="mt-2">
                <span class="badge badge-{{ $member->status ?? 'inactive' }} px-3 py-2">
                    {{ ucfirst($member->status ?? 'unknown') }}
                </span>
            </div>

            <hr>

            <div class="text-start small">
                <div class="d-flex gap-2 mb-2">
                    <i class="bi bi-envelope text-muted"></i> {{ $member->email }}
                </div>

                <div class="d-flex gap-2 mb-2">
                    <i class="bi bi-telephone text-muted"></i> {{ $member->phone ?? '—' }}
                </div>

                @if($member->dob)
                <div class="d-flex gap-2 mb-2">
                    <i class="bi bi-cake2 text-muted"></i>
                    {{ \Carbon\Carbon::parse($member->dob)->format('d M Y') }}
                </div>
                @endif

                @if($member->gender)
                <div class="d-flex gap-2 mb-2">
                    <i class="bi bi-person text-muted"></i>
                    {{ ucfirst($member->gender) }}
                </div>
                @endif

                @if($member->blood_group)
                <div class="d-flex gap-2 mb-2">
                    <i class="bi bi-droplet text-danger"></i>
                    {{ $member->blood_group }}
                </div>
                @endif

                @if($member->address)
                <div class="d-flex gap-2">
                    <i class="bi bi-geo-alt text-muted"></i>
                    {{ $member->address }}
                </div>
                @endif
            </div>
        </div>

        <!-- MEMBERSHIP -->
        @php $active = $member->memberships->where('status','active')->first(); @endphp

        <div class="stat-card">
            <h6 class="fw-bold mb-3">Current Membership</h6>

            @if($active && $active->plan)

            @php
                $total = \Carbon\Carbon::parse($active->start_date)->diffInDays($active->end_date);
                $used  = \Carbon\Carbon::parse($active->start_date)->diffInDays(now());
                $pct   = $total > 0 ? min(100, round($used / $total * 100)) : 0;
                $daysLeft = max(0, now()->diffInDays($active->end_date, false));
            @endphp

            <div class="p-3 rounded-3 text-white"
                 style="background:linear-gradient(135deg,#667eea,#764ba2);">

                <div class="fw-bold fs-5">
                    {{ $active->plan->name }}
                </div>

                <div class="small opacity-75">
                    {{ $active->start_date->format('d M') }} →
                    {{ $active->end_date->format('d M Y') }}
                </div>

                <div class="mt-2 d-flex justify-content-between">
                    <span class="small">{{ $daysLeft }} days left</span>
                    <span class="badge bg-light text-dark">Active</span>
                </div>

                <div class="progress mt-2" style="height:5px;">
                    <div class="progress-bar bg-light" style="width:{{ $pct }}%"></div>
                </div>
            </div>

            @else
            <div class="text-center text-muted py-3">
                <i class="bi bi-card-list fs-2 d-block mb-2 opacity-25"></i>
                No active membership
                <div class="mt-2">
                    <a href="{{ route('payments.create') }}" class="btn btn-gym btn-sm text-white">
                        Assign Plan
                    </a>
                </div>
            </div>
            @endif
        </div>

    </div>

    <!-- RIGHT SIDE -->
    <div class="col-md-8">

        <!-- MEMBERSHIP HISTORY -->
        <div class="stat-card mb-3">
            <h6 class="fw-bold mb-3">Membership History</h6>

            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>Plan</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($member->memberships as $ms)
                        <tr>
                            <td>
                                {{ $ms->plan?->name ?? 'No Plan' }}
                            </td>
                            <td>{{ $ms->start_date?->format('d M Y') }}</td>
                            <td>{{ $ms->end_date?->format('d M Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $ms->status }}">
                                    {{ ucfirst($ms->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No memberships</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PAYMENTS -->
        <div class="stat-card mb-3">
            <div class="d-flex justify-content-between mb-3">
                <h6 class="fw-bold">Payments</h6>
                <a href="{{ route('payments.create') }}" class="btn btn-sm btn-gym text-white">+ Payment</a>
            </div>

            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($member->payments as $pay)
                        <tr>
                            <td>
                                <a href="{{ route('payments.show', $pay) }}">
                                    <code>{{ $pay->invoice_no }}</code>
                                </a>
                            </td>
                            <td>₹{{ number_format($pay->amount) }}</td>
                            <td>{{ str_replace('_',' ',$pay->payment_method) }}</td>
                            <td>{{ $pay->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $pay->status }}">
                                    {{ ucfirst($pay->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No payments</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ATTENDANCE -->
        <div class="stat-card">
            <h6 class="fw-bold mb-3">Recent Attendance</h6>

            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Duration</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($member->attendances as $att)
                        <tr>
                            <td>{{ $att->check_in?->format('d M Y') }}</td>
                            <td>{{ $att->check_in?->format('h:i A') }}</td>
                            <td>{{ $att->check_out?->format('h:i A') ?? '—' }}</td>
                            <td>{{ $att->duration }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No attendance</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection