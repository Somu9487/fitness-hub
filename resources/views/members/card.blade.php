<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ID Card — {{ $member->name }}</title>
    <style>
        body { margin:0; background:#f0f0f0; display:flex; justify-content:center; align-items:center; min-height:100vh; font-family:'Segoe UI',sans-serif; }
        .card { width:340px; background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 8px 32px rgba(0,0,0,.15); }
        .card-header { background:linear-gradient(135deg,#e63946,#c1121f); padding:1.2rem; color:#fff; }
        .card-header h3 { margin:0;font-weight:700; }
        .card-header small { opacity:.8; }
        .card-body { padding:1.2rem; }
        .avatar { width:70px;height:70px;border-radius:50%;background:#e63946;color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.8rem;font-weight:700;margin:-35px auto 1rem; border:4px solid #fff;box-shadow:0 4px 12px rgba(0,0,0,.15); }
        .member-name { text-align:center;font-size:1.1rem;font-weight:700;margin-bottom:.2rem; }
        .member-id { text-align:center;font-family:monospace;color:#e63946;font-size:.9rem;margin-bottom:1rem; }
        .info-row { display:flex;justify-content:space-between;padding:.4rem 0;border-bottom:1px solid #f0f0f0;font-size:.85rem; }
        .info-row:last-child { border-bottom:none; }
        .info-label { color:#888;font-weight:500; }
        .card-footer { background:#1d1d2e;color:#fff;padding:.8rem 1.2rem;text-align:center;font-size:.75rem;opacity:.7; }
        .membership-badge { background:#dcfce7;color:#166534;padding:.3rem 1rem;border-radius:20px;font-size:.8rem;font-weight:600;display:inline-block;margin-top:.5rem; }
        @media print { body{background:#fff;} .card{box-shadow:none;} .print-btn{display:none;} }
    </style>
</head>
<body>
<div>
    <div class="card">
        <div class="card-header">
            <div style="display:flex;align-items:center;gap:.7rem;">
                <div style="background:rgba(255,255,255,.2);border-radius:8px;width:36px;height:36px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;">⚡</div>
                <div>
                    <h3>GymPro</h3>
                    <small>Member Identity Card</small>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="avatar">{{ substr($member->name,0,2) }}</div>
            <div class="member-name">{{ $member->name }}</div>
            <div class="member-id">{{ $member->member_id }}</div>

            @if($member->activeMembership)
            <div class="text-center mb-3">
                <span class="membership-badge">{{ $member->activeMembership->plan->name }}</span>
            </div>
            @endif

            <div class="info-row">
                <span class="info-label">Phone</span>
                <span>{{ $member->phone }}</span>
            </div>
            @if($member->blood_group)
            <div class="info-row">
                <span class="info-label">Blood Group</span>
                <span style="color:#e63946;font-weight:600;">{{ $member->blood_group }}</span>
            </div>
            @endif
            <div class="info-row">
                <span class="info-label">Gender</span>
                <span>{{ ucfirst($member->gender) }}</span>
            </div>
            @if($member->activeMembership)
            <div class="info-row">
                <span class="info-label">Valid Until</span>
                <span class="fw-bold">{{ $member->activeMembership->end_date->format('d M Y') }}</span>
            </div>
            @endif
            <div class="info-row">
                <span class="info-label">Joined</span>
                <span>{{ $member->joined_date->format('d M Y') }}</span>
            </div>
        </div>
        <div class="card-footer">Emergency: {{ $member->emergency_contact ?? 'N/A' }}</div>
    </div>
    <div class="text-center mt-3 print-btn">
        <button onclick="window.print()" style="background:#e63946;color:#fff;border:none;padding:.6rem 2rem;border-radius:8px;cursor:pointer;font-size:.9rem;">
            🖨 Print Card
        </button>
        <a href="{{ route('members.show', $member) }}" style="margin-left:.5rem;color:#666;text-decoration:none;font-size:.9rem;">← Back</a>
    </div>
</div>
</body>
</html>