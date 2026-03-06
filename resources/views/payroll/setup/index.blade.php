{{-- resources/views/payroll/setup/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Salary Grade Setup')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Salary Grade Setup</h1>
        <p class="page-subtitle">Compensation structure and salary bands</p>
    </div>
    <div class="page-header-right">
        <button class="hcm-btn hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#gradeModal">
            <i class="fas fa-plus me-1"></i> Add Grade
        </button>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Grade</th><th>Step</th><th>Basic Salary</th><th>COLA</th><th>Description</th></tr>
            </thead>
            <tbody>
            @forelse($grades as $g)
            <tr>
                <td class="fw-700">SG-{{ $g->grade_level }}</td>
                <td>{{ $g->step }}</td>
                <td class="fw-600">₱ {{ number_format($g->basic_salary, 2) }}</td>
                <td>₱ {{ number_format($g->cola ?? 0, 2) }}</td>
                <td class="text-muted">{{ $g->description }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No salary grades configured.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Grade Modal --}}
<div class="modal fade" id="gradeModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('payroll.grades.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Salary Grade</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Grade Level</label>
                        <input type="number" name="grade_level" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Step</label>
                        <input type="number" name="step" value="1" class="form-control hcm-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Basic Salary</label>
                        <input type="number" step="0.01" name="basic_salary" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">COLA</label>
                        <input type="number" step="0.01" name="cola" value="0" class="form-control hcm-input">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control hcm-input">
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Save Grade</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
