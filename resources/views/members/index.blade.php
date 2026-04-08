@extends('layouts.app')
@section('title','Members')
@section('page-title','Members')

@section('content')

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-1 fw-bold">Members</h5>
        <small class="text-muted">{{ $members->total() }} members registered</small>
    </div>

    <a href="{{ route('members.create') }}" class="btn btn-gym text-white px-4 shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Add Member
    </a>
</div>

<!-- FILTER CARD -->
<div class="stat-card mb-4">
    <form method="GET" class="row g-3 align-items-end">

        <!-- SEARCH -->
        <div class="col-md-5">
            <label class="form-label small text-muted">Search</label>
            <div class="input-group">
                <span class="input-group-text bg-light">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" class="form-control"
                    placeholder="Name, email, ID, phone..."
                    value="{{ request('search') }}">
            </div>
        </div>

        <!-- STATUS -->
        <div class="col-md-3">
            <label class="form-label small text-muted">Status</label>
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option>
                <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Inactive</option>
                <option value="expired" {{ request('status')=='expired'?'selected':'' }}>Expired</option>
            </select>
        </div>

        <!-- BUTTONS -->
        <div class="col-md-2">
            <button type="submit" class="btn btn-gym text-white w-100">
                Filter
            </button>
        </div>

        <div class="col-md-2">
            <a href="{{ route('members.index') }}" class="btn btn-light w-100">
                Reset
            </a>
        </div>

    </form>
</div>

<!-- TABLE -->
<div class="stat-card">
    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">
                <tr>
                    <th>Member</th>
                    <th>ID</th>
                    <th>Phone</th>
                    <th>Membership</th>
                    <th>Joined</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>

@forelse($members as $m)
<tr>

    <!-- MEMBER -->
    <td>
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                style="width:40px;height:40px;">
                {{ strtoupper(substr($m->name,0,1)) }}
            </div>

            <div>
                <div class="fw-semibold">{{ $m->name }}</div>
                <small class="text-muted">{{ $m->email }}</small>
            </div>
        </div>
    </td>

    <!-- ID -->
    <td>
        <span class="badge bg-light text-dark border">
            {{ $m->member_id ?? '—' }}
        </span>
    </td>

    <!-- PHONE -->
    <td class="text-muted small">
        {{ $m->phone ?? '—' }}
    </td>

    <!-- MEMBERSHIP -->
    <td>
        @if($m->activeMembership && $m->activeMembership->plan)
            <span class="badge bg-info text-dark">
                {{ $m->activeMembership->plan->name }}
            </span>
            <div class="text-muted small">
                Ends {{ $m->activeMembership->end_date?->format('d M Y') }}
            </div>
        @elseif($m->activeMembership)
            <span class="text-warning small">Plan removed</span>
        @else
            <span class="text-muted small">No Plan</span>
        @endif
    </td>

    <!-- JOINED -->
    <td class="small text-muted">
        {{ $m->joined_date?->format('d M Y') ?? '—' }}
    </td>

    <!-- STATUS -->
    <td>
        @if($m->status == 'active')
            <span class="badge bg-success px-3">Active</span>
        @elseif($m->status == 'inactive')
            <span class="badge bg-secondary px-3">Inactive</span>
        @else
            <span class="badge bg-danger px-3">Expired</span>
        @endif
    </td>

    <!-- ACTIONS -->
    <td class="text-end">
        <div class="btn-group">

            <a href="{{ route('members.show',$m) }}" class="btn btn-sm btn-light" title="View">
                <i class="bi bi-eye"></i>
            </a>

            <a href="{{ route('members.edit',$m) }}" class="btn btn-sm btn-light" title="Edit">
                <i class="bi bi-pencil"></i>
            </a>

            <a href="{{ route('attendance.member',$m) }}" class="btn btn-sm btn-light" title="Attendance">
                <i class="bi bi-calendar-check"></i>
            </a>

            <form method="POST" action="{{ route('members.destroy',$m) }}"
                  onsubmit="return confirm('Delete this member?')">
                @csrf
                @method('DELETE')

                <button class="btn btn-sm btn-light text-danger" title="Delete">
                    <i class="bi bi-trash"></i>
                </button>
            </form>

        </div>
    </td>

</tr>

@empty
<tr>
    <td colspan="7" class="text-center py-5 text-muted">
        <i class="bi bi-people fs-1 d-block mb-2 opacity-25"></i>
        No members found.
        <br>
        <a href="{{ route('members.create') }}" class="text-primary">Add one?</a>
    </td>
</tr>
@endforelse

            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    @if($members->hasPages())
    <div class="mt-3 d-flex justify-content-center">
        {{ $members->withQueryString()->links() }}
    </div>
    @endif

</div>

@endsection