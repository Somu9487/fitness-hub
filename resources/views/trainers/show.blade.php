@extends('layouts.app')
@section('title', $trainer->name)
@section('page-title', 'Trainer Profile')

@section('content')
<div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.5rem;">
    <a href="{{ route('trainers.index') }}" class="btn-icon"><i class="bi bi-arrow-left"></i></a>
    <span style="color:var(--text-3);font-size:.85rem;">Back to Trainers</span>
    <div style="margin-left:auto;">
        <a href="{{ route('trainers.edit', $trainer) }}" class="btn-accent" style="font-size:.82rem;">
            <i class="bi bi-pencil"></i> Edit
        </a>
    </div>
</div>

<div class="row g-3">
    <!-- Profile -->
    <div class="col-md-4">
        <div class="card-dark text-center mb-3">
            <div style="width:80px;height:80px;border-radius:50%;background:var(--accent);
                        display:flex;align-items:center;justify-content:center;
                        font-size:2rem;font-weight:700;color:#fff;margin:0 auto 1rem;">
                {{ substr($trainer->name, 0, 2) }}
            </div>
            <div style="font-size:1.1rem;font-weight:700;color:var(--text-1);">{{ $trainer->name }}</div>
            <div style="font-size:.8rem;color:var(--accent);font-weight:500;margin:.2rem 0;">
                {{ $trainer->specialization ?? 'Personal Trainer' }}
            </div>
            <code class="dark">{{ $trainer->trainer_id }}</code>
            <div style="margin-top:.75rem;">
                <span class="badge-pill badge-{{ $trainer->status }}">{{ ucfirst($trainer->status) }}</span>
            </div>

            <hr style="border-color:var(--border);margin:1rem 0;">

            <!-- Pricing Cards -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem;margin-bottom:1rem;">
                <div style="background:var(--bg-raised);border-radius:10px;padding:.8rem;">
                    <div style="font-size:1.3rem;font-weight:800;color:var(--accent);">
                        ₹{{ number_format($trainer->price_per_session) }}
                    </div>
                    <div style="font-size:.7rem;color:var(--text-3);">/ session</div>
                </div>
                <div style="background:var(--bg-raised);border-radius:10px;padding:.8rem;">
                    <div style="font-size:1.3rem;font-weight:800;color:var(--green);">
                        ₹{{ number_format($trainer->price_per_month) }}
                    </div>
                    <div style="font-size:.7rem;color:var(--text-3);">/ month</div>
                </div>
            </div>

            <div style="font-size:.82rem;color:var(--text-2);text-align:left;">
                <div style="display:flex;gap:.6rem;margin-bottom:.5rem;">
                    <i class="bi bi-envelope" style="color:var(--text-3);width:16px;"></i>{{ $trainer->email }}
                </div>
                <div style="display:flex;gap:.6rem;margin-bottom:.5rem;">
                    <i class="bi bi-telephone" style="color:var(--text-3);width:16px;"></i>{{ $trainer->phone }}
                </div>
                <div style="display:flex;gap:.6rem;">
                    <i class="bi bi-award" style="color:var(--text-3);width:16px;"></i>
                    {{ $trainer->experience_years }} years experience
                </div>
            </div>

            @php
                $certs = $trainer->certifications;
                if (is_string($certs)) { $certs = json_decode($certs, true) ?? []; }
                if (!is_array($certs)) { $certs = []; }
            @endphp
            @if(count($certs))
            <hr style="border-color:var(--border);margin:.9rem 0;">
            <div style="text-align:left;">
                <div style="font-size:.75rem;color:var(--text-3);margin-bottom:.5rem;text-transform:uppercase;letter-spacing:.05em;">
                    Certifications
                </div>
                @foreach($certs as $c)
                <span style="display:inline-block;background:var(--blue-dim);color:var(--blue);
                             font-size:.72rem;padding:.2rem .6rem;border-radius:20px;margin:.2rem .2rem .2rem 0;">
                    {{ $c }}
                </span>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-md-8">
        @if($trainer->bio)
        <div class="card-dark mb-3">
            <div style="font-size:.9rem;font-weight:600;color:var(--text-1);margin-bottom:.75rem;">About</div>
            <p style="font-size:.875rem;color:var(--text-2);line-height:1.7;margin:0;">{{ $trainer->bio }}</p>
        </div>
        @endif

        <!-- Bookings -->
        <div class="card-dark">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                <div style="font-size:.9rem;font-weight:600;color:var(--text-1);">
                    Bookings
                    <span style="background:var(--bg-raised);color:var(--text-3);font-size:.72rem;
                                 padding:.15rem .5rem;border-radius:6px;margin-left:.4rem;">
                        {{ $trainer->bookings->count() }}
                    </span>
                </div>
                <a href="{{ route('trainers.browse') }}" class="btn-accent" style="font-size:.78rem;padding:.35rem .9rem;">
                    + New Booking
                </a>
            </div>
            <div style="overflow-x:auto;">
                <table class="dark-table">
                    <thead><tr>
                        <th>Booking ID</th><th>Member</th><th>Package</th>
                        <th>Amount</th><th>Start</th><th>Status</th><th>Payment</th>
                    </tr></thead>
                    <tbody>
                    @forelse($trainer->bookings as $b)
                    <tr>
                        <td><code class="dark" style="font-size:.75rem;">{{ $b->booking_id }}</code></td>
                        <td style="font-size:.85rem;color:var(--text-1);">{{ $b->member->name }}</td>
                        <td style="font-size:.82rem;color:var(--text-2);">
                            {{ $b->package_type === 'monthly' ? 'Monthly' : $b->sessions . ' Session(s)' }}
                        </td>
                        <td style="font-weight:600;color:var(--text-1);">₹{{ number_format($b->amount) }}</td>
                        <td style="font-size:.82rem;color:var(--text-2);">
                            {{ $b->start_date ? $b->start_date->format('d M Y') : '—' }}
                        </td>
                        <td><span class="badge-pill badge-{{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
                        <td>
                            @if($b->payment_status === 'paid')
                            <span class="badge-pill badge-paid">Paid</span>
                            @else
                            <form method="POST" action="{{ route('trainers.markpaid', $b) }}">
                                @csrf
                                <button class="btn-ghost" style="font-size:.75rem;padding:.25rem .7rem;color:var(--green);">
                                    Mark Paid
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:var(--text-3);padding:2rem;">
                            No bookings yet.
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