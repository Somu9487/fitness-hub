@extends('layouts.app')
@section('title','Premium Trainers')

@section('content')
<style>
    /* 🚀 Modern Blue/Purple SaaS Root Variables */
    :root {
        --accent-primary: #6366f1; /* Indigo Blue */
        --accent-secondary: #8b5cf6; /* Violet Purple */
        --dark-card: #0f172a; /* SaaS Dark Slate */
        --glass-border: rgba(255, 255, 255, 0.08);
        --text-muted: #94a3b8;
    }

    /* Header Styling */
    .premium-header {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        padding: 2.5rem;
        border-radius: 24px;
        border-left: 6px solid var(--accent-primary);
        margin-bottom: 2rem;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
    }

    /* SaaS Glow Effect in Header */
    .premium-header::after {
        content: ''; position: absolute; top: -50%; right: -10%; width: 300px; height: 300px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
        filter: blur(40px);
    }

    /* Trainer Card Styling */
    .trainer-card {
        background: #ffffff; /* Light Clean Background for SaaS look */
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 24px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    /* Dark Mode support for card if needed, else stay light for pro SaaS look */
    .trainer-card:hover {
        transform: translateY(-12px);
        border-color: var(--accent-primary);
        box-shadow: 0 25px 50px -12px rgba(99, 102, 241, 0.2);
    }

    .trainer-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 5px;
        background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary));
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .trainer-card:hover::before { transform: scaleX(1); }

    /* Avatar Design */
    .avatar-premium {
        width: 65px; height: 65px;
        background: linear-gradient(135deg, #e0e7ff, #f5f3ff);
        border: 2px solid var(--accent-primary);
        border-radius: 18px;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; color: var(--accent-primary);
        font-size: 1.3rem;
        box-shadow: 0 8px 16px rgba(99, 102, 241, 0.1);
    }

    /* Price Badge */
    .price-tag {
        background: #f8fafc;
        border-radius: 16px;
        padding: 12px;
        border: 1px solid #e2e8f0;
    }

    .amount-text {
        color: #1e293b;
        font-size: 1.15rem;
        font-weight: 800;
    }

    /* Modal Styling */
    .modal-overlay {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(12px);
        display: none; z-index: 9999;
        align-items: center; justify-content: center;
    }

    .modal-overlay.open { display: flex; animation: fadeIn 0.3s ease; }

    .premium-modal {
        background: #ffffff;
        width: 100%; max-width: 500px;
        border-radius: 30px;
        padding: 2.5rem;
        position: relative;
        box-shadow: 0 30px 60px rgba(0,0,0,0.2);
    }

    /* Package Selection Buttons */
    .pkg-btn {
        flex: 1; padding: 18px; border-radius: 20px;
        border: 2px solid #f1f5f9; background: #f8fafc;
        color: #64748b; transition: 0.3s;
        text-align: center; cursor: pointer;
    }

    .pkg-btn.active {
        border-color: var(--accent-primary);
        background: #eef2ff;
        color: var(--accent-primary);
        font-weight: 700;
    }

    .total-display {
        background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
        padding: 22px;
        border-radius: 20px;
        text-align: center;
        color: white;
        font-size: 1.6rem;
        font-weight: 800;
        margin-top: 25px;
        box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
    }

    .btn-book-now {
        background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
        border: none; color: white; border-radius: 15px;
        padding: 12px; font-weight: 700; transition: 0.3s;
    }
    
    .btn-book-now:hover {
        filter: brightness(1.1);
        transform: scale(1.02);
    }

    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    /* Fix text colors for dark header */
    .premium-header h2 { color: #ffffff !important; }
    .premium-header p { color: #cbd5e1 !important; }
    .text-dark-saas { color: #1e293b !important; }
</style>

<div class="container-fluid py-4">
    <div class="premium-header d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-0">Elite Personal Trainers</h2>
            <p class="mb-0">
                <span class="badge bg-primary rounded-pill px-3 me-2">{{ isset($trainers) ? $trainers->count() : 0 }} LIVE</span>
                Professional experts to scale your fitness journey
            </p>
        </div>
        <div class="icon-box d-none d-md-block">
            <div style="background: rgba(255,255,255,0.1); padding: 15px; border-radius: 20px;">
                <i class="bi bi-patch-check-fill text-primary fs-1"></i>
            </div>
        </div>
    </div>

    <div class="row g-4">
        @forelse($trainers as $trainer)
        <div class="col-xl-4 col-md-6">
            <div class="trainer-card p-4" onclick="openModal({{ $trainer->id }}, '{{ $trainer->name }}', {{ $trainer->price_per_session ?? 0 }}, {{ $trainer->price_per_month ?? 0 }})">
                <div class="d-flex align-items-center mb-4">
                    <div class="avatar-premium">
                        {{ strtoupper(substr($trainer->name,0,2)) }}
                    </div>
                    <div class="ms-3">
                        <h5 class="text-dark-saas fw-bold mb-0">{{ $trainer->name }}</h5>
                        <span class="text-primary small fw-bold tracking-wider">{{ strtoupper($trainer->specialization) }}</span>
                    </div>
                    <div class="ms-auto text-end">
                        <div class="text-dark-saas fw-bold fs-5">{{ $trainer->experience_years }}+</div>
                        <small class="text-muted">Exp. Yrs</small>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="price-tag text-center">
                            <small class="text-muted d-block mb-1">Session</small>
                            <span class="amount-text">₹{{ number_format($trainer->price_per_session) }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="price-tag text-center">
                            <small class="text-muted d-block mb-1">Monthly</small>
                            <span class="amount-text">₹{{ number_format($trainer->price_per_month) }}</span>
                        </div>
                    </div>
                </div>

                <button class="btn btn-book-now w-100 py-3 shadow-sm">
                    RESERVE NOW <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="p-5 bg-white rounded-5 shadow-sm">
                <i class="bi bi-person-x fs-1 text-muted"></i>
                <p class="text-muted mt-3 fw-medium">No trainers available in the elite directory.</p>
            </div>
        </div>
        @endforelse
    </div>
</div>

<div class="modal-overlay" id="modal">
    <div class="premium-modal shadow-lg border-0">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="text-dark-saas fw-bold mb-0">Confirm Booking</h4>
                <p class="text-muted small mb-0">Complete your professional reservation</p>
            </div>
            <button onclick="closeModal()" class="btn-close"></button>
        </div>

        <form action="{{ route('trainers.book') }}" method="POST">
            @csrf
            <input type="hidden" name="trainer_id" id="trainerId">
            <input type="hidden" name="package_type" id="packageType" value="per_session">

            <div class="mb-4">
                <label class="text-dark-saas fw-bold small mb-2">1. SELECT MEMBER</label>
                <select name="member_id" class="form-select border-0 bg-light py-3 rounded-4" style="box-shadow: none;" required>
                    <option value="" disabled selected>Search member...</option>
                    @foreach($members as $m)
                        <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->member_id }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="text-dark-saas fw-bold small mb-2">2. CHOOSE REVENUE MODEL</label>
                <div class="d-flex gap-3">
                    <div id="btnSession" class="pkg-btn active" onclick="setPkg('per_session')">
                        <i class="bi bi-lightning-charge mb-2 d-block fs-5"></i>
                        <div class="fw-bold" id="lblSession">₹0</div>
                        <small>Single Session</small>
                    </div>
                    <div id="btnMonth" class="pkg-btn" onclick="setPkg('monthly')">
                        <i class="bi bi-calendar-check mb-2 d-block fs-5"></i>
                        <div class="fw-bold" id="lblMonth">₹0</div>
                        <small>Monthly Pass</small>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6" id="sessionInputRow">
                    <label class="text-dark-saas fw-bold small mb-2">SESSIONS</label>
                    <input type="number" name="sessions" id="sessionsInput" value="1" min="1" class="form-control border-0 bg-light py-3 rounded-4" oninput="calculate()">
                </div>
                <div class="col-md-6">
                    <label class="text-dark-saas fw-bold small mb-2">START DATE</label>
                    <input type="date" name="start_date" value="{{ date('Y-m-d') }}" class="form-control border-0 bg-light py-3 rounded-4" required>
                </div>
            </div>

            <div class="total-display">
                <small class="d-block opacity-75 fs-6 fw-normal mb-1">Estimated Total</small>
                TOTAL: ₹<span id="finalTotal">0</span>
            </div>

            <button type="submit" class="btn btn-book-now w-100 py-3 mt-4 shadow">
                PROCESS RESERVATION
            </button>
        </form>
    </div>
</div>

<script>
    // Sari logic wahi hai jo pehle thi (no changes in JS)
    let sessionPrice = 0, monthPrice = 0, currentType = 'per_session';

    function openModal(id, name, s, m) {
        document.getElementById('modal').classList.add('open');
        document.getElementById('trainerId').value = id;
        sessionPrice = s;
        monthPrice = m;
        document.getElementById('lblSession').innerText = '₹' + sessionPrice.toLocaleString();
        document.getElementById('lblMonth').innerText = '₹' + monthPrice.toLocaleString();
        setPkg('per_session');
    }

    function closeModal() { document.getElementById('modal').classList.remove('open'); }

    function setPkg(type) {
        currentType = type;
        document.getElementById('packageType').value = type;
        document.getElementById('btnSession').classList.toggle('active', type === 'per_session');
        document.getElementById('btnMonth').classList.toggle('active', type === 'monthly');
        document.getElementById('sessionInputRow').style.opacity = (type === 'per_session') ? '1' : '0.4';
        document.getElementById('sessionsInput').disabled = (type !== 'per_session');
        calculate();
    }

    function calculate() {
        const qty = document.getElementById('sessionsInput').value || 1;
        const total = (currentType === 'monthly') ? monthPrice : (sessionPrice * qty);
        document.getElementById('finalTotal').innerText = total.toLocaleString();
    }
</script>
@endsection