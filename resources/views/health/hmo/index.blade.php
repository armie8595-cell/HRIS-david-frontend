{{-- resources/views/health/hmo/index.blade.php --}}
@extends('layouts.app')
@section('title', 'HMO Enrollments')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">HMO Enrollments</h1>
    </div>
    <div class="page-header-right">
        <button class="hcm-btn hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#hmoModal">
            <i class="fas fa-plus me-1"></i> Add Enrollment
        </button>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Employee</th><th>HMO Provider</th><th>Card No.</th><th>Coverage</th><th>Valid From</th><th>Valid To</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse($enrollments as $hmo)
            <tr>
                <td class="fw-600">{{ $hmo->employee->full_name }}</td>
                <td>{{ $hmo->hmo_provider }}</td>
                <td><code>{{ $hmo->card_number }}</code></td>
                <td>₱ {{ number_format($hmo->coverage_limit ?? 0, 2) }}</td>
                <td>{{ $hmo->valid_from?->format('M d, Y') }}</td>
                <td>{{ $hmo->valid_to?->format('M d, Y') }}</td>
                <td>
                    @if($hmo->valid_to && $hmo->valid_to->isPast())
                        <span class="hcm-badge hcm-badge-red">Expired</span>
                    @else
                        <span class="hcm-badge hcm-badge-green">Active</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No HMO enrollments.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $enrollments->links() }}</div>
</div>

{{-- HMO Modal --}}
<div class="modal fade" id="hmoModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('health.hmo.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add HMO Enrollment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label">Employee</label>
                        <select name="user_id" class="form-select hcm-input" required>
                            @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">HMO Provider</label>
                        <input type="text" name="hmo_provider" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Card Number</label>
                        <input type="text" name="card_number" class="form-control hcm-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Coverage Limit</label>
                        <input type="number" step="0.01" name="coverage_limit" class="form-control hcm-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Valid From</label>
                        <input type="date" name="valid_from" class="form-control hcm-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Valid To</label>
                        <input type="date" name="valid_to" class="form-control hcm-input">
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Save</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
