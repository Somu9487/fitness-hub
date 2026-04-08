@extends('layouts.app')
@section('title','Personal Trainers')
@section('page-title','Personal Trainers')

@section('content')

<style>
    :root {
        --premium-blue: #0f172a;
        --accent-purple: #8b5cf6;
        --soft-bg: #f8fafc;
    }

    body { background-color: var(--soft-bg); }

    /* Glassmorphism Header */
    .premium-header {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 24px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .premium-header::after {
        content: '';
        position: absolute;
        top: -50%; right: -10%;
        width: 300px; height: 300px;
        background: rgba(139, 92, 246, 0.15);
        filter: blur(80px);
        border-radius: 50%;
    }

    /* Modern Card Design */
    .trainer-card {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(0,0,0,0.05) !important;
        background: #ffffff;
        border-radius: 24px !important;
    }

    .trainer-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08) !important;
    }

    /* Avatar Styling */
    .avatar-wrapper {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #e0e7ff, #f5f3ff);
        color: #6366f1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
        border-radius: 18px;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
    }

    /* Pricing Box - Premium Look */
    .pricing-container {
        background: #f1f5f9;
        border-radius: 18px;
        padding: 15px;
        display: grid;
        grid-template-columns: 1fr 1px 1fr;
        align-items: center;
        gap: 10px;
    }

    .price-val { font-size: 1.1rem; color: #1e293b; font-weight: 800; }
    .price-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; }

    .divider-v { background: #cbd5e1; height: 30px; width: 1px; }

    /* Minimalist Buttons */
    .btn-action {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        transition: 0.2s;
        border: none;
    }

    .btn-view { background: #eff6ff; color: #2563eb; }
    .btn-edit { background: #fffbeb; color: #d97706; }
    .btn-delete { background: #fef2f2; color: #dc2626; }
    
    .btn-action:hover { filter: brightness(0.95); transform: scale(1.05); }

</style>

<div class="premium-header p-5 mb-5 text-white shadow-lg">
    <div class="d-flex justify-content-between align-items-center position-relative" style="z-index: 1;">
        <div>
            <h2 class="fw-extrabold tracking-tight mb-1">Trainers Directory</h2>
            <p class="text-slate-400 opacity-75 mb-0">
                <span class="badge bg-primary rounded-pill me-2">{{ $trainers->count() }}</span> Manage your elite fitness professionals
            </p>
        </div>

        <div class="d-flex gap-3">
            <a href="{{ route('trainers.bookings') }}" class="btn btn-light px-4 py-2 border-0 shadow-sm" style="border-radius: 12px; font-weight: 600;">
                <i class="bi bi-calendar3 me-2"></i>Bookings
            </a>
            <a href="{{ route('trainers.create') }}" class="btn btn-primary px-4 py-2 shadow-sm" style="border-radius: 12px; font-weight: 600; background: #6366f1;">
                <i class="bi bi-plus-lg me-1"></i> Add Trainer
            </a>
        </div>
    </div>
</div>

<div class="container-fluid px-0">
    <div class="row g-4">
    @forelse($trainers as $trainer)
        <div class="col-xl-4 col-lg-6">
            <div class="card trainer-card p-2">
                <div class="card-body p-4">
                    
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="d-flex align-items-center">
                            <div class="avatar-wrapper">
                                {{ strtoupper(substr($trainer->name,0,2)) }}
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-0 fw-bold text-dark">{{ $trainer->name }}</h5>
                                <span class="text-primary small fw-medium">{{ $trainer->specialization }}</span>
                            </div>
                        </div>
                        <span class="badge {{ $trainer->status=='active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-2 rounded-pill">
                             {{ ucfirst($trainer->status) }}
                        </span>
                    </div>

                    <p class="text-secondary small mb-4" style="line-height: 1.6; height: 40px; overflow: hidden;">
                        {{ $trainer->bio ?? 'No professional biography provided yet.' }}
                    </p>

                    <div class="row g-0 mb-4 border-bottom pb-3">
                        <div class="col-6">
                            <div class="d-flex align-items-center text-slate-500">
                                <i class="bi bi-lightning-charge text-warning me-2"></i>
                                <span class="small fw-semibold">{{ $trainer->experience_years }} Years Exp.</span>
                            </div>
                        </div>
                        <div class="col-6 text-end">
                            <div class="d-flex align-items-center justify-content-end text-slate-500">
                                <i class="bi bi-people me-2"></i>
                                <span class="small fw-semibold">{{ $trainer->bookings_count ?? 0 }} Clients</span>
                            </div>
                        </div>
                    </div>

                    <div class="pricing-container mb-4 text-center">
                        <div>
                            <div class="price-label">Session</div>
                            <div class="price-val">₹{{ number_format($trainer->price_per_session) }}</div>
                        </div>
                        <div class="divider-v"></div>
                        <div>
                            <div class="price-label">Monthly</div>
                            <div class="price-val">₹{{ number_format($trainer->price_per_month) }}</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex gap-1">
                            @php
                                $certs = is_string($trainer->certifications) ? json_decode($trainer->certifications, true) : $trainer->certifications;
                            @endphp
                            @if(!empty($certs))
                                <span class="badge bg-light text-dark border-0 small px-2 py-1" style="font-size: 0.65rem;">
                                    +{{ count($certs) }} Certifications
                                </span>
                            @endif
                        </div>
                        
                        <div class="d-flex gap-2">
                            <a href="{{ route('trainers.show',$trainer) }}" class="btn-action btn-view shadow-sm" title="View Profile">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                            <a href="{{ route('trainers.edit',$trainer) }}" class="btn-action btn-edit shadow-sm" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form method="POST" action="{{ route('trainers.destroy',$trainer) }}" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn-action btn-delete shadow-sm" onclick="return confirm('Delete trainer?')">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center py-5 border-2 border-dashed rounded-5 bg-white">
                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076403.png" width="100" class="mb-3 opacity-50">
                <h4 class="text-dark fw-bold">No Trainers Found</h4>
                <p class="text-muted">Start by adding your first personal trainer to the system.</p>
                <a href="{{ route('trainers.create') }}" class="btn btn-primary px-4 py-2 mt-2 rounded-pill">Add Trainer</a>
            </div>
        </div>
    @endforelse
    </div>
</div>

@endsection