@extends('layouts.app')
@section('title', $member->name.' — Attendance')
@section('page-title', 'Member Attendance')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('members.show', $member) }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div class="member-avatar" style="width:32px;height:32px;font-size:.75rem;">{{ substr($member->name,0,2) }}</div>
    <span class="fw-600">{{ $member->name }}</span>
    <code class="small text-muted">{{ $member->member_id }}</code>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="fs-3 fw-700" style="color:#e63946;">{{ $totalVisits }}</div>
            <div class="text-muted small">Total Gym Visits</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="fs-3 fw-700" style="color:#16a34a;">{{ $thisMonth }}</div>
            <div class="text-muted small">This Month</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center justify-content-center">
            <form method="POST" action="{{ route('attendance.checkin') }}" class="w-100">
                @csrf
                <input type="hidden" name="member_id" value="{{ $member->id }}">
                <button class="btn btn-success text-white w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Quick Check In
                </button>
            </form>
        </div>
    </div>
</div>

<div class="stat-card">
    <h6 class="fw-600 mb-3">Attendance History</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Date</th><th>Day</th><th>Check In</th><th>Check Out</th><th>Duration</th></tr></thead>
            <tbody>
            @forelse($attendances as $att)
            <tr>
                <td class="small fw-500">{{ $att->check_in->format('d M Y') }}</td>
                <td class="small text-muted">{{ $att->check_in->format('l') }}</td>
                <td><span class="badge" style="background:#dcfce7;color:#166534;">{{ $att->check_in->format('h:i A') }}</span></td>
                <td>
                    @if($att->check_out)
                    <span class="badge" style="background:#f1f5f9;color:#64748b;">{{ $att->check_out->format('h:i A') }}</span>
                    @else
                    <span class="text-success small">● In Gym</span>
                    @endif
                </td>
                <td class="small text-muted">{{ $att->duration }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted py-5">
                <i class="bi bi-calendar-x fs-1 d-block mb-2 opacity-25"></i>
                No attendance records yet.
            </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3 d-flex justify-content-center">{{ $attendances->links() }}</div>
</div>
@endsection