{{-- resources/views/attendance/adjustments/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Attendance Adjustments')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Attendance Adjustments</h1>
        <p class="page-subtitle">Manual corrections to attendance records</p>
    </div>
    <div class="page-header-right">
        <button class="hcm-btn hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#adjModal">
            <i class="fas fa-pen me-1"></i> Add Adjustment
        </button>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Employee</th><th>Date</th><th>Type</th><th>Corrected Time</th><th>Reason</th><th>By</th></tr>
            </thead>
            <tbody>
            @forelse($adjustments as $adj)
            <tr>
                <td class="fw-600">{{ $adj->employee->full_name }}</td>
                <td>{{ $adj->date->format('M d, Y') }}</td>
                <td><span class="hcm-badge hcm-badge-blue">{{ ucfirst($adj->adjustment_type) }}</span></td>
                <td>{{ $adj->corrected_time ? \Carbon\Carbon::parse($adj->corrected_time)->format('h:i A') : '—' }}</td>
                <td>{{ Str::limit($adj->reason, 50) }}</td>
                <td class="text-muted">{{ $adj->adjustedBy->full_name ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No adjustments recorded.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $adjustments->links() }}</div>
</div>

{{-- Adjustment Modal --}}
<div class="modal fade" id="adjModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('attendance.adjustments.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Adjustment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label">Employee</label>
                        <select name="user_id" class="form-select hcm-input" required>
                            @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Type</label>
                        <select name="adjustment_type" class="form-select hcm-input">
                            <option value="time_in">Time In</option>
                            <option value="time_out">Time Out</option>
                            <option value="status">Status</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Corrected Time</label>
                        <input type="time" name="corrected_time" class="form-control hcm-input">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Reason</label>
                        <textarea name="reason" class="form-control hcm-input" rows="2" required></textarea>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Save Adjustment</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
