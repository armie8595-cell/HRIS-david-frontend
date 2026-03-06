{{-- resources/views/payroll/salary/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Employee Salary Structure')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Employee Salary Structure</h1>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Employee</th><th>Position</th><th>Salary Grade</th><th>Basic Salary</th><th>COLA</th><th>Effective Date</th></tr>
            </thead>
            <tbody>
            @forelse($salaries as $s)
            <tr>
                <td class="fw-600">{{ $s->employee->full_name }}</td>
                <td>{{ $s->employee->position->title ?? '—' }}</td>
                <td><span class="hcm-badge hcm-badge-blue">SG-{{ $s->salaryGrade->grade_level ?? '—' }}</span></td>
                <td class="fw-600">₱ {{ number_format($s->basic_salary, 2) }}</td>
                <td>₱ {{ number_format($s->cola ?? 0, 2) }}</td>
                <td>{{ $s->effective_date ? $s->effective_date->format('M d, Y') : '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No salary structure records.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $salaries->links() }}</div>
</div>
@endsection
