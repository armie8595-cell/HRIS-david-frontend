{{-- resources/views/leave/applications/create.blade.php --}}
@extends('layouts.app')
@section('title', 'File Leave Application')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('leave.applications.index') }}" class="back-link"><i class="fas fa-arrow-left me-1"></i>Leave Applications</a>
        <h1 class="page-title">File Leave Application</h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="hcm-card">
            <form action="{{ route('leave.applications.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Leave Type <span class="text-danger">*</span></label>
                        <select name="leave_type_id" class="form-select hcm-input" required>
                            <option value="">— Select —</option>
                            @foreach($leaveTypes as $lt)
                                <option value="{{ $lt->id }}">{{ $lt->name }} ({{ $lt->days_allowed }} days/yr)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">From <span class="text-danger">*</span></label>
                        <input type="date" name="date_from" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">To <span class="text-danger">*</span></label>
                        <input type="date" name="date_to" class="form-control hcm-input" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Reason</label>
                        <textarea name="reason" class="form-control hcm-input" rows="3" placeholder="Optional reason for leave…"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Attachment (optional)</label>
                        <input type="file" name="attachment" class="form-control hcm-input">
                    </div>
                </div>
                <hr class="my-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-paper-plane me-1"></i>Submit Application</button>
                    <a href="{{ route('leave.applications.index') }}" class="hcm-btn hcm-btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="hcm-card">
            <h6 class="fw-700 mb-3">My Leave Balances ({{ now()->year }})</h6>
            @forelse($balances as $bal)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <span class="fw-500">{{ $bal->leaveType->name }}</span>
                <span><strong class="text-success">{{ $bal->balance }}</strong><span class="text-muted"> / {{ $bal->entitled }}</span></span>
            </div>
            @empty
            <p class="text-muted">No balance records yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
