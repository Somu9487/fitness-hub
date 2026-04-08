@extends('layouts.app')
@section('title', 'Membership Plans')
@section('page-title', 'Membership Plans')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0 small">Define and manage gym membership plans</p>
    <a href="{{ route('plans.create') }}" class="btn btn-gym text-white">
        <i class="bi bi-plus-lg me-1"></i> New Plan
    </a>
</div>

<div class="row g-3">

@forelse($plans as $plan)

@php
$features = is_array($plan->features)
    ? $plan->features
    : json_decode($plan->features, true) ?? [];
@endphp

<div class="col-md-4">
    <div class="stat-card h-100 d-flex flex-column" style="border-top:4px solid #e63946;">
        
        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-start mb-2">
            <h5 class="fw-700 mb-0">{{ $plan->name }}</h5>

            @if($plan->is_active)
                <span class="badge bg-success">Active</span>
            @else
                <span class="badge bg-secondary">Inactive</span>
            @endif
        </div>

        <!-- PRICE -->
        <div style="font-size:2rem;font-weight:700;color:#e63946;">
            ₹{{ number_format($plan->price) }}
        </div>

        <!-- DURATION -->
        <div class="text-muted small mb-2">
            {{ $plan->duration_label ?? ($plan->duration_days . ' Days') }}
        </div>

        <!-- FEATURES COUNT -->
        <div class="mb-2">
            <span class="badge bg-dark">
                {{ count($features) }} Features
            </span>
        </div>

        <!-- DESCRIPTION -->
        @if($plan->description)
            <p class="text-muted small mb-3">{{ $plan->description }}</p>
        @endif

        <!-- FEATURES LIST -->
        @if(count($features))
        <ul class="list-unstyled mb-3 flex-grow-1">
            @foreach($features as $feature)
            <li class="small mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill text-success" style="font-size:.75rem;"></i>
                {{ $feature }}
            </li>
            @endforeach
        </ul>
        @else
        <div class="flex-grow-1"></div>
        @endif

        <!-- FOOTER -->
        <div class="d-flex align-items-center justify-content-between border-top pt-3 mt-2">
            <span class="small text-muted">
                <i class="bi bi-people"></i> {{ $plan->memberships_count }} members
            </span>

            <div class="d-flex gap-1">
                <a href="{{ route('plans.edit', $plan) }}" class="btn btn-sm btn-light">
                    <i class="bi bi-pencil"></i>
                </a>

                <form method="POST" action="{{ route('plans.destroy', $plan) }}" onsubmit="return confirm('Delete this plan?')">
                    @csrf 
                    @method('DELETE')
                    <button class="btn btn-sm btn-light text-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@empty
<div class="col-12">
    <div class="stat-card text-center py-5 text-muted">
        <i class="bi bi-card-list fs-1 d-block mb-3 opacity-25"></i>
        No plans created yet. 
        <a href="{{ route('plans.create') }}">Create your first plan.</a>
    </div>
</div>
@endforelse

</div>
@endsection