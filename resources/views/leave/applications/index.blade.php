{{-- resources/views/leave/applications/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Leave Applications')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Leave Applications</h1>
    </div>
    <div class="page-header-right">
        <a href="{{ route('leave.applications.create') }}" class="hcm-btn hcm-btn-primary">
            <i class="fas fa-paper-plane me-1"></i> File Leave
        </a>
    </div>
</div>

<div class="hcm-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <select name="leave_type_id" class="form-select hcm-input">
                <option value="">All Leave Types</option>
                @foreach($leaveTypes as $lt)
                    <option value="{{ $lt->id }}" {{ request('leave_type_id') == $lt->id ? 'selected' : '' }}>{{ $lt->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select hcm-input">
                <option value="">All Status</option>
                <option value="pending"   {{ request('status')=='pending'   ? 'selected' : '' }}>Pending</option>
                <option value="approved"  {{ request('status')=='approved'  ? 'selected' : '' }}>Approved</option>
                <option value="rejected"  {{ request('status')=='rejected'  ? 'selected' : '' }}>Rejected</option>
                <option value="cancelled" {{ request('status')=='cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-search me-1"></i>Filter</button>
            <a href="{{ route('leave.applications.index') }}" class="hcm-btn hcm-btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Employee</th><th>Leave Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th><th>Filed</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($applications as $app)
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $app->employee->profile_photo_url }}" width="30" height="30" class="rounded-circle">
                        <span class="fw-600">{{ $app->employee->full_name }}</span>
                    </div>
                </td>
                <td>{{ $app->leaveType->name }}</td>
                <td>{{ $app->date_from->format('M d, Y') }}</td>
                <td>{{ $app->date_to->format('M d, Y') }}</td>
                <td>{{ $app->days_applied }} day(s)</td>
                <td>
                    @php $cls = ['pending'=>'gold','approved'=>'green','rejected'=>'red','cancelled'=>'gray'][$app->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $cls }}">{{ ucfirst($app->status) }}</span>
                </td>
                <td class="text-muted" style="font-size:12px;">{{ $app->created_at->format('M d, Y') }}</td>
                <td class="text-end">
                    <a href="{{ route('leave.applications.show', $app) }}" class="hcm-btn hcm-btn-sm hcm-btn-ghost"><i class="fas fa-eye"></i></a>
                    @if($app->status === 'pending')
                        @can('approve leave')
                        <form action="{{ route('leave.applications.approve', $app) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="hcm-btn hcm-btn-sm hcm-btn-ghost text-success" title="Approve"><i class="fas fa-check"></i></button>
                        </form>
                        <button class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" data-bs-toggle="modal"
                                data-bs-target="#rejectModal{{ $app->id }}" title="Reject"><i class="fas fa-times"></i></button>
                        @endcan
                    @endif
                </td>
            </tr>
            {{-- Reject modal --}}
            @if($app->status === 'pending')
            <div class="modal fade" id="rejectModal{{ $app->id }}" tabindex="-1">
                <div class="modal-dialog modal-sm">
                    <form action="{{ route('leave.applications.reject', $app) }}" method="POST">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header"><h6 class="modal-title">Reject Leave</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <label class="form-label">Reason / Remarks</label>
                                <textarea name="remarks" class="form-control hcm-input" rows="3" required></textarea>
                            </div>
                            <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-sm hcm-btn-danger">Reject</button></div>
                        </div>
                    </form>
                </div>
            </div>
            @endif
            @empty
            <tr><td colspan="8" class="text-center text-muted py-4"><i class="fas fa-paper-plane fa-2x mb-2 d-block"></i>No leave applications.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $applications->links() }}</div>
</div>
@endsection
