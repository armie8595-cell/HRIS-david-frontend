{{-- resources/views/health/medical/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Medical Records')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Medical Records</h1>
    </div>
    <div class="page-header-right">
        <button class="hcm-btn hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#medModal">
            <i class="fas fa-plus me-1"></i> Add Record
        </button>
    </div>
</div>

<div class="hcm-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <select name="user_id" class="form-select hcm-input">
                <option value="">All Employees</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('user_id')==$emp->id ? 'selected':'' }}>{{ $emp->full_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-search me-1"></i>Filter</button>
            <a href="{{ route('health.medical.index') }}" class="hcm-btn hcm-btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Employee</th><th>Visit Date</th><th>Type</th><th>Diagnosis</th><th>Doctor</th><th>Fit to Work</th></tr>
            </thead>
            <tbody>
            @forelse($records as $rec)
            <tr>
                <td class="fw-600">{{ $rec->employee->full_name }}</td>
                <td>{{ $rec->visit_date?->format('M d, Y') }}</td>
                <td><span class="hcm-badge hcm-badge-blue">{{ ucfirst(str_replace('_',' ',$rec->record_type)) }}</span></td>
                <td>{{ Str::limit($rec->diagnosis ?? '—', 40) }}</td>
                <td>{{ $rec->doctor_name ?? '—' }}</td>
                <td>@if($rec->fit_to_work)<span class="hcm-badge hcm-badge-green">Fit</span>@else<span class="hcm-badge hcm-badge-red">Not Fit</span>@endif</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No medical records found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $records->links() }}</div>
</div>

{{-- Add Modal --}}
<div class="modal fade" id="medModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('health.medical.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Medical Record</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Employee</label>
                        <select name="user_id" class="form-select hcm-input" required>
                            @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Visit Date</label>
                        <input type="date" name="visit_date" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Type</label>
                        <select name="record_type" class="form-select hcm-input">
                            <option value="physical_exam">Physical Exam</option>
                            <option value="consultation">Consultation</option>
                            <option value="emergency">Emergency</option>
                            <option value="pre_employment">Pre-Employment</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Diagnosis / Findings</label>
                        <textarea name="diagnosis" class="form-control hcm-input" rows="2"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prescription / Treatment</label>
                        <textarea name="prescription" class="form-control hcm-input" rows="2"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Doctor / Physician</label>
                        <input type="text" name="doctor_name" class="form-control hcm-input">
                    </div>
                    <div class="col-md-3 d-flex align-items-center pt-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="fit_to_work" value="1" id="fitWork" checked>
                            <label class="form-check-label" for="fitWork">Fit to Work</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Save Record</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
