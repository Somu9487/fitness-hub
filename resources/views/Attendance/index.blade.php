@extends('layouts.app')
@section('title', 'Attendance')
@section('page-title', 'Attendance')

@section('content')
<div class="row g-3">

    <!-- Check-In Panel -->
    <div class="col-md-4">
        <div class="stat-card mb-3">
            <h6 class="fw-600 mb-3 d-flex align-items-center gap-2">
                <span style="background:#dcfce7;color:#16a34a;width:28px;height:28px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:.85rem;">
                    <i class="bi bi-box-arrow-in-right"></i>
                </span>
                Member Check-In
            </h6>
            <form method="POST" action="{{ route('attendance.checkin') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-500">Select Member</label>
                    <select name="member_id" class="form-select" required>
                        <option value="">Choose member...</option>
                        @foreach($members as $m)
                        <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->member_id }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-500">Notes <span class="text-muted fw-400">(optional)</span></label>
                    <input type="text" name="notes" class="form-control form-control-sm" placeholder="e.g. Morning workout">
                </div>
                <button type="submit" class="btn btn-success text-white w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Check In
                </button>
            </form>
        </div>

        <!-- Summary -->
        <div class="stat-card" style="background:linear-gradient(135deg,#1d1d2e,#16213e);color:#fff;">
            <div class="text-white-50 small mb-1">Today</div>
            <div class="fs-1 fw-700">{{ $presentToday }}</div>
            <div class="text-white-50 small">Members checked in</div>
            <div class="mt-3 text-white-50 small">{{ now()->format('l, d F Y') }}</div>
        </div>
    </div>

    <!-- Today's Attendance Table -->
    <div class="col-md-8">
        <!-- Date filter -->
        <div class="stat-card mb-3">
            <form method="GET" class="d-flex gap-2 align-items-end">
                <div class="flex-grow-1">
                    <label class="form-label small text-muted mb-1">View attendance for date</label>
                    <input type="date" name="date" class="form-control" value="{{ $date }}">
                </div>
                <button class="btn btn-gym text-white">View</button>
                <a href="{{ route('attendance.index') }}" class="btn btn-light">Today</a>
            </form>
        </div>

        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-600 mb-0">
                    Attendance — {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
                    <span class="badge bg-light text-dark border ms-2">{{ $attendances->count() }}</span>
                </h6>
                <a href="{{ route('attendance.report') }}" class="btn btn-sm btn-light">
                    <i class="bi bi-bar-chart me-1"></i>Monthly Report
                </a>
            </div>

            @if($attendances->isEmpty())
            <div class="text-center text-muted py-5">
                <i class="bi bi-calendar-x fs-1 d-block mb-2 opacity-25"></i>
                No attendance records for this date.
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr>
                        <th>Member</th><th>Check In</th><th>Check Out</th><th>Duration</th><th>Action</th>
                    </tr></thead>
                    <tbody>
                    @foreach($attendances as $att)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="member-avatar" style="width:32px;height:32px;font-size:.75rem;">{{ substr($att->member->name,0,2) }}</div>
                                <div>
                                    <a href="{{ route('members.show', $att->member) }}" class="text-dark text-decoration-none fw-500 small">{{ $att->member->name }}</a>
                                    <div class="text-muted" style="font-size:.72rem;">{{ $att->member->member_id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background:#dcfce7;color:#166534;">
                                {{ $att->check_in?->timezone('Asia/Kolkata')->format('h:i A') }}
                            </span>
                        </td>

                        <td>
                            @if($att->check_out)
                                <span class="badge" style="background:#f1f5f9;color:#64748b;">
                                    {{ $att->check_out?->timezone('Asia/Kolkata')->format('h:i A') }}
                                </span>
                            @else
                                <span class="text-success small fw-500">● In Gym</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $att->duration }}</td>
                        <td>
                            @if(!$att->check_out)
                            <form method="POST" action="{{ route('attendance.checkout', $att->id) }}">
                                @csrf
                                <button class="btn btn-sm btn-warning text-dark">
                                    <i class="bi bi-box-arrow-right me-1"></i>Check Out
                                </button>
                            </form>
                            @else
                            <span class="text-muted small">Completed</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection