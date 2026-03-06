{{-- resources/views/attendance/overtime/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Overtime Requests')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Overtime Requests</h1>
    </div>
    <div class="page-header-right">
        <button class="hcm-btn hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#addOTModal">
            <i class="fas fa-plus me-1"></i> File OT
        </button>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Employee</th><th>Date</th><th>Start</th><th>End</th><th>Hours</th><th>Reason</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($requests as $ot)
            <tr>
                <td class="fw-600">{{ $ot->employee->full_name }}</td>
                <td>{{ $ot->date->format('M d, Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($ot->start_time)->format('h:i A') }}</td>
                <td>{{ \Carbon\Carbon::parse($ot->end_time)->format('h:i A') }}</td>
                <td>{{ $ot->hours_requested }}</td>
                <td>{{ Str::limit($ot->reason, 40) }}</td>
                <td>
                    @php $cls = ['pending'=>'gold','approved'=>'green','rejected'=>'red'][$ot->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $cls }}">{{ ucfirst($ot->status) }}</span>
                </td>
                <td class="text-end">
                    @if($ot->status === 'pending')
                        @can('approve overtime')
                        <form action="{{ route('attendance.overtime.approve', $ot) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="hcm-btn hcm-btn-sm hcm-btn-ghost text-success" title="Approve"><i class="fas fa-check"></i></button>
                        </form>
                        @endcan
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center text-muted py-4">No overtime requests.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $requests->links() }}</div>
</div>

{{-- File OT Modal --}}
<div class="modal fade" id="addOTModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('attendance.overtime.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">File Overtime</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Start Time</label>
                        <input type="time" name="start_time" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">End Time</label>
                        <input type="time" name="end_time" class="form-control hcm-input" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Reason</label>
                        <textarea name="reason" class="form-control hcm-input" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Submit</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
