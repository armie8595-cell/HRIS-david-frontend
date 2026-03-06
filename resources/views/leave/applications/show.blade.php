{{-- resources/views/leave/applications/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Leave Application')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('leave.applications.index') }}" class="back-link"><i class="fas fa-arrow-left me-1"></i>Leave Applications</a>
        <h1 class="page-title">Leave Application</h1>
    </div>
    <div class="page-header-right">
        @if($leaveApplication->status === 'pending')
            @can('approve leave')
            <form action="{{ route('leave.applications.approve', $leaveApplication) }}" method="POST" class="d-inline">
                @csrf
                <button class="hcm-btn hcm-btn-primary"><i class="fas fa-check me-1"></i>Approve</button>
            </form>
            @endcan
        @endif
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="hcm-card">
            <div class="row g-3">
                <div class="col-md-6"><span class="text-muted d-block">Employee</span><strong>{{ $leaveApplication->employee->full_name }}</strong></div>
                <div class="col-md-6"><span class="text-muted d-block">Leave Type</span><strong>{{ $leaveApplication->leaveType->name }}</strong></div>
                <div class="col-md-3"><span class="text-muted d-block">From</span><strong>{{ $leaveApplication->date_from->format('M d, Y') }}</strong></div>
                <div class="col-md-3"><span class="text-muted d-block">To</span><strong>{{ $leaveApplication->date_to->format('M d, Y') }}</strong></div>
                <div class="col-md-3"><span class="text-muted d-block">Days</span><strong>{{ $leaveApplication->days_applied }}</strong></div>
                <div class="col-md-3">
                    <span class="text-muted d-block">Status</span>
                    @php $cls = ['pending'=>'gold','approved'=>'green','rejected'=>'red','cancelled'=>'gray'][$leaveApplication->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $cls }}">{{ ucfirst($leaveApplication->status) }}</span>
                </div>
                @if($leaveApplication->reason)
                <div class="col-12"><span class="text-muted d-block">Reason</span><p class="mb-0">{{ $leaveApplication->reason }}</p></div>
                @endif
                @if($leaveApplication->remarks)
                <div class="col-12"><span class="text-muted d-block">Remarks</span><p class="mb-0">{{ $leaveApplication->remarks }}</p></div>
                @endif
                @if($leaveApplication->approver)
                <div class="col-md-6"><span class="text-muted d-block">Actioned By</span><strong>{{ $leaveApplication->approver->full_name }}</strong></div>
                <div class="col-md-6"><span class="text-muted d-block">Actioned At</span><strong>{{ $leaveApplication->approved_at->format('M d, Y h:i A') }}</strong></div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
