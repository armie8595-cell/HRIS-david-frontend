{{-- resources/views/payroll/remittances/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Government Remittances')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Government Remittances</h1>
        <p class="page-subtitle">SSS · PhilHealth · Pag-IBIG summary</p>
    </div>
    <div class="page-header-right">
        <form method="GET" class="d-flex gap-2">
            <input type="month" name="period" value="{{ request('period', now()->format('Y-m')) }}" class="form-control hcm-input">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-search me-1"></i>View</button>
        </form>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="hcm-card text-center">
            <div class="text-muted mb-1" style="font-size:12px;">SSS</div>
            <div class="fw-700" style="font-size:24px;color:var(--hcm-blue)">₱ {{ number_format($totals['sss'] ?? 0, 2) }}</div>
            <div class="text-muted" style="font-size:12px;">Employee + Employer Share</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="hcm-card text-center">
            <div class="text-muted mb-1" style="font-size:12px;">PhilHealth</div>
            <div class="fw-700" style="font-size:24px;color:var(--hcm-blue)">₱ {{ number_format($totals['philhealth'] ?? 0, 2) }}</div>
            <div class="text-muted" style="font-size:12px;">Employee + Employer Share</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="hcm-card text-center">
            <div class="text-muted mb-1" style="font-size:12px;">Pag-IBIG</div>
            <div class="fw-700" style="font-size:24px;color:var(--hcm-blue)">₱ {{ number_format($totals['pagibig'] ?? 0, 2) }}</div>
            <div class="text-muted" style="font-size:12px;">Employee + Employer Share</div>
        </div>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>SSS EE</th><th>SSS ER</th>
                    <th>PhilHealth EE</th><th>PhilHealth ER</th>
                    <th>Pag-IBIG EE</th><th>Pag-IBIG ER</th>
                    <th>W/Tax</th>
                </tr>
            </thead>
            <tbody>
            @forelse($records as $rec)
            <tr>
                <td class="fw-600">{{ $rec->employee->full_name }}</td>
                <td>₱ {{ number_format($rec->sss_contribution ?? 0, 2) }}</td>
                <td>₱ {{ number_format($rec->sss_employer ?? 0, 2) }}</td>
                <td>₱ {{ number_format($rec->philhealth_contribution ?? 0, 2) }}</td>
                <td>₱ {{ number_format($rec->philhealth_employer ?? 0, 2) }}</td>
                <td>₱ {{ number_format($rec->pagibig_contribution ?? 0, 2) }}</td>
                <td>₱ {{ number_format($rec->pagibig_employer ?? 0, 2) }}</td>
                <td>₱ {{ number_format($rec->withholding_tax ?? 0, 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center text-muted py-4">No remittance data for selected period.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
