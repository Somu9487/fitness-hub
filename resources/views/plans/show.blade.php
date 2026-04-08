@extends('layouts.app')
@section('title', $plan->name)
@section('page-title', 'Plan Details')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('plans.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
    <span class="text-muted small">Back to Plans</span>
    <div class="ms-auto">
        <a href="{{ route('plans.edit', $plan) }}" class="btn btn-gym text-white btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit Plan
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="stat-card" style="border-top:4px solid #e63946;">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <h4 class="fw-700 mb-0">{{ $plan->name }}</h4>
                <span class="badge badge-{{ $plan->is_active ? 'active' : 'inactive' }}">
                    {{ $plan->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <div style="font-size:2.5rem;font-weight:700;color:#e63946;">
                ₹{{ number_format($plan->price) }}
            </div>
            <div class="text-muted mb-3">{{ $plan->duration_label }}</div>

            @if($plan->description)
            <p class="text-muted small">{{ $plan->description }}</p>
            @endif

            @if($plan->features && count($plan->features))
            <div class="mt-3">
                <div class="small fw-500 text-muted mb-2">Includes:</div>
                <ul class="list-unstyled mb-0">
                    @foreach($plan->features as $f)
                    <li class="small mb-2 d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1" style="font-size:.75rem;flex-shrink:0;"></i>
                        {{ $f }}
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="mt-4 pt-3 border-top">
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="text-muted">Total subscribers</span>
                    <span class="fw-600 fs-5">{{ $plan->memberships->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="stat-card">
            <h6 class="fw-600 mb-3">Members on this Plan</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr>
                        <th>Member</th><th>Start Date</th><th>End Date</th><th>Status</th>
                    </tr></thead>
                    <tbody>
                    @forelse($plan->memberships as $ms)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="member-avatar" style="width:32px;height:32px;font-size:.75rem;">
                                    {{ substr($ms->member->name, 0, 2) }}
                                </div>
                                <div>
                                    <a href="{{ route('members.show', $ms->member) }}" class="text-dark text-decoration-none fw-500 small">
                                        {{ $ms->member->name }}
                                    </a>
                                    <div class="text-muted" style="font-size:.72rem;">{{ $ms->member->member_id }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small">{{ $ms->start_date->format('d M Y') }}</td>
                        <td class="small">{{ $ms->end_date->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $ms->status }}">{{ ucfirst($ms->status) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4 small">
                            No members enrolled in this plan yet.
                        </td>
                    </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
