@extends('layouts.app')
@section('title','Trainer Bookings')

@section('content')
<div class="stat-card shadow-sm border-0 rounded-4 p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark-saas mb-0">Trainer Bookings</h4>
        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
            {{ $bookings->count() }} Total Reservations
        </span>
    </div>

    @if($bookings->count())
    <div class="table-responsive">
        <table class="table table-hover align-middle border-0">
            <thead class="bg-light">
                <tr>
                    <th class="border-0 rounded-start ps-3">Member</th>
                    <th class="border-0">Trainer</th>
                    <th class="border-0">Package</th>
                    <th class="border-0">Amount</th>
                    <th class="border-0">Date</th>
                    <th class="border-0">Status</th>
                    <th class="border-0 rounded-end text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $b)
                <tr>
                    <td class="ps-3 fw-medium">{{ $b->member->name ?? '-' }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-xs me-2 bg-indigo-100 text-indigo-700 rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; font-size: 0.7rem; font-weight: bold;">
                                {{ strtoupper(substr($b->trainer->name ?? 'T', 0, 1)) }}
                            </div>
                            {{ $b->trainer->name ?? '-' }}
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-secondary border-0 px-2 py-1" style="font-size: 0.75rem;">
                            {{ ucfirst(str_replace('_',' ',$b->package_type)) }}
                        </span>
                    </td>
                    <td class="fw-bold text-dark">₹{{ number_format($b->amount) }}</td>
                    <td class="text-muted small">{{ \Carbon\Carbon::parse($b->start_date)->format('d M Y') }}</td>
                    <td>
                        @if($b->status == 'confirmed' || $b->status == 'paid')
                            <span class="badge bg-success-subtle text-success border-0 px-3 py-2 rounded-pill">Confirmed</span>
                        @elseif($b->status == 'pending')
                            <span class="badge bg-warning-subtle text-warning border-0 px-3 py-2 rounded-pill">Pending</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border-0 px-3 py-2 rounded-pill">Cancelled</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($b->status != 'cancelled')
                        <form action="{{ route('bookings.cancel', $b->id) }}" method="POST">
                        @csrf
                            <button onclick="alert('clicked')" class="btn btn-danger">Cancel</button>
                        </form>
                            @csrf
                            
                        </form>
                        @else
                        <span class="text-muted small italic">No Actions</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="text-center text-muted py-5">
        <i class="bi bi-calendar-x display-4 d-block mb-3 opacity-25"></i>
        <h5 class="fw-bold">No Bookings Found</h5>
        <p class="small">New reservations will appear here automatically.</p>
    </div>
    @endif
</div>
@endsection