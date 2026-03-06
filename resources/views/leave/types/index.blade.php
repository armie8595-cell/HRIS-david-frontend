{{-- resources/views/leave/types/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Leave Types Setup')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Leave Types Setup</h1>
        <p class="page-subtitle">Configure leave categories and entitlements</p>
    </div>
    <div class="page-header-right">
        <button class="hcm-btn hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#addTypeModal">
            <i class="fas fa-plus me-1"></i> Add Leave Type
        </button>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr>
                    <th>Name</th><th>Code</th><th>Days Allowed</th><th>Paid</th><th>Requires Approval</th><th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($types as $type)
            <tr>
                <td class="fw-600">{{ $type->name }}</td>
                <td><span class="hcm-badge hcm-badge-blue">{{ $type->code }}</span></td>
                <td>{{ $type->days_allowed }} days/year</td>
                <td>@if($type->is_paid)<span class="hcm-badge hcm-badge-green">Paid</span>@else<span class="hcm-badge hcm-badge-gray">Unpaid</span>@endif</td>
                <td>@if($type->requires_approval)<i class="fas fa-check text-success"></i>@else<i class="fas fa-times text-muted"></i>@endif</td>
                <td>@if($type->is_active)<span class="hcm-badge hcm-badge-green">Active</span>@else<span class="hcm-badge hcm-badge-gray">Inactive</span>@endif</td>
                <td class="text-end">
                    <form action="{{ route('leave.types.update', $type) }}" method="POST" class="d-inline">
                        @csrf @method('PUT')
                        <input type="hidden" name="name" value="{{ $type->name }}">
                        <input type="hidden" name="days_allowed" value="{{ $type->days_allowed }}">
                        <input type="hidden" name="is_active" value="{{ $type->is_active ? '0' : '1' }}">
                        <button class="hcm-btn hcm-btn-sm hcm-btn-ghost" title="{{ $type->is_active ? 'Deactivate' : 'Activate' }}">
                            <i class="fas fa-{{ $type->is_active ? 'toggle-on text-success' : 'toggle-off text-muted' }}"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No leave types configured.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Add Type Modal --}}
<div class="modal fade" id="addTypeModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('leave.types.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Leave Type</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Leave Type Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control hcm-input" required placeholder="e.g. Vacation Leave">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control hcm-input" required placeholder="VL">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Days / Year</label>
                        <input type="number" name="days_allowed" class="form-control hcm-input" value="5" min="0">
                    </div>
                    <div class="col-md-4 d-flex align-items-center gap-3 pt-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_paid" value="1" id="isPaid" checked>
                            <label class="form-check-label" for="isPaid">Paid</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="requires_approval" value="1" id="reqApproval" checked>
                            <label class="form-check-label" for="reqApproval">Needs Approval</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control hcm-input" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Create Leave Type</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
