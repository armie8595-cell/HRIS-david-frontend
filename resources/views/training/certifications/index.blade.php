{{-- resources/views/training/certifications/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Employee Certifications')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Employee Certifications</h1>
    </div>
    <div class="page-header-right">
        <button class="hcm-btn hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#certModal">
            <i class="fas fa-plus me-1"></i> Add Certification
        </button>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Employee</th><th>Certification</th><th>Issuing Body</th><th>Issued</th><th>Expires</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse($certifications as $cert)
            <tr>
                <td class="fw-600">{{ $cert->employee->full_name }}</td>
                <td>{{ $cert->name }}</td>
                <td>{{ $cert->issuing_body ?? '—' }}</td>
                <td>{{ $cert->issued_date?->format('M d, Y') }}</td>
                <td>{{ $cert->expiry_date?->format('M d, Y') ?? 'Never' }}</td>
                <td>
                    @if(!$cert->expiry_date || $cert->expiry_date->isFuture())
                        <span class="hcm-badge hcm-badge-green">Active</span>
                    @else
                        <span class="hcm-badge hcm-badge-red">Expired</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No certifications recorded.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $certifications->links() }}</div>
</div>

{{-- Add Cert Modal --}}
<div class="modal fade" id="certModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('training.certifications.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Certification</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label">Employee</label>
                        <select name="user_id" class="form-select hcm-input" required>
                            @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Certification Name</label>
                        <input type="text" name="name" class="form-control hcm-input" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Issuing Body</label>
                        <input type="text" name="issuing_body" class="form-control hcm-input">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date Issued</label>
                        <input type="date" name="issued_date" class="form-control hcm-input">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Expiry Date</label>
                        <input type="date" name="expiry_date" class="form-control hcm-input">
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Save</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
