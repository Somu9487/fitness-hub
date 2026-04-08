@extends('layouts.app')
@section('title', 'Attendance Report')
@section('page-title', 'Attendance Report')

@section('content')
<!-- Filters -->
<div class="stat-card mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Month</label>
            <select name="month" class="form-select">
                @for($m=1;$m<=12;$m++)
                <option value="{{ $m }}" {{ $month==$m?'selected':'' }}>{{ date('F',mktime(0,0,0,$m,1)) }}</option>
                @endfor
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Year</label>
            <select name="year" class="form-select">
                @for($y=now()->year; $y>=now()->year-3; $y--)
                <option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-gym text-white w-100">View Report</button>
        </div>
    </form>
</div>

<!-- Summary -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="fs-3 fw-700" style="color:#e63946;">{{ $totalVisits }}</div>
            <div class="text-muted small">Total Visits</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="fs-3 fw-700" style="color:#16a34a;">{{ $uniqueMembers }}</div>
            <div class="text-muted small">Unique Members</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="fs-3 fw-700" style="color:#2563eb;">{{ $attendances->count() }}</div>
            <div class="text-muted small">Active Days</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="fs-3 fw-700" style="color:#d97706;">
                {{ $attendances->count() > 0 ? round($totalVisits / $attendances->count(), 1) : 0 }}
            </div>
            <div class="text-muted small">Avg/Day</div>
        </div>
    </div>
</div>

<!-- Daily Breakdown -->
<div class="stat-card">
    <h6 class="fw-600 mb-3">Daily Attendance — {{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}</h6>

    @if($attendances->isEmpty())
    <div class="text-center text-muted py-5">
        <i class="bi bi-calendar-x fs-1 d-block mb-2 opacity-25"></i>
        No attendance records for this period.
    </div>
    @else
    @foreach($attendances->sortKeysDesc() as $date => $records)
    <div class="mb-3">
        <div class="d-flex align-items-center gap-2 mb-2">
            <div style="background:#e63946;color:#fff;border-radius:8px;padding:.2rem .6rem;font-size:.8rem;font-weight:600;">
                {{ \Carbon\Carbon::parse($date)->format('d') }}
            </div>
            <span class="fw-500 small">{{ \Carbon\Carbon::parse($date)->format('l, d M Y') }}</span>
            <span class="badge bg-light text-dark border small ms-1">{{ $records->count() }} visits</span>
        </div>
        <div class="ms-3 ps-2" style="border-left:2px solid #f0f0f0;">
            @foreach($records as $att)
            <div class="d-flex align-items-center gap-2 py-1 small text-muted">
                <div class="member-avatar" style="width:26px;height:26px;font-size:.65rem;flex-shrink:0;">{{ substr($att->member->name,0,2) }}</div>
                <span class="text-dark">{{ $att->member->name }}</span>
                <span class="ms-auto">
                    <i class="bi bi-box-arrow-in-right text-success"></i> {{ $att->check_in->format('h:i A') }}
                    @if($att->check_out)
                    &nbsp;<i class="bi bi-box-arrow-right text-secondary"></i> {{ $att->check_out->format('h:i A') }}
                    <span class="text-muted">({{ $att->duration }})</span>
                    @else
                    <span class="text-success">● Still in</span>
                    @endif
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
    @endif
</div>
@endsection