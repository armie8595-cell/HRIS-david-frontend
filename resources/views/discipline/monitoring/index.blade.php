{{-- resources/views/discipline/monitoring/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Discipline Monitoring Dashboard')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Discipline Monitoring</h1>
        <p class="page-subtitle">Overview of all disciplinary actions</p>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="hcm-card text-center">
            <div style="font-size:32px;font-weight:800;color:var(--hcm-gold)">{{ $stats['open'] ?? 0 }}</div>
            <div class="text-muted">Open Cases</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="hcm-card text-center">
            <div style="font-size:32px;font-weight:800;color:var(--hcm-blue)">{{ $stats['under_review'] ?? 0 }}</div>
            <div class="text-muted">Under Review</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="hcm-card text-center">
            <div style="font-size:32px;font-weight:800;color:#2e7d32">{{ $stats['resolved'] ?? 0 }}</div>
            <div class="text-muted">Resolved ({{ now()->year }})</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="hcm-card text-center">
            <div style="font-size:32px;font-weight:800;color:#c62828">{{ $stats['pending_nte'] ?? 0 }}</div>
            <div class="text-muted">Pending NTE Response</div>
        </div>
    </div>
</div>

{{-- Recent Cases --}}
<div class="hcm-card">
    <h6 class="fw-700 mb-3">Recent Cases</h6>
    <div class="table-responsive">
        <table class="hcm-table">
            <thead><tr><th>Case No.</th><th>Employee</th><th>Offense</th><th>Severity</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            @forelse($recent as $case)
            <tr>
                <td><a href="{{ route('discipline.cases.show', $case) }}" class="text-decoration-none"><code>{{ $case->case_number }}</code></a></td>
                <td class="fw-600">{{ $case->employee->full_name }}</td>
                <td>{{ Str::limit($case->offense, 40) }}</td>
                <td>
                    @php $sc = ['minor'=>'gold','moderate'=>'blue','major'=>'red','grave'=>'red'][$case->severity] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $sc }}">{{ ucfirst($case->severity) }}</span>
                </td>
                <td>
                    @php $st = ['open'=>'gold','under_review'=>'blue','resolved'=>'green','closed'=>'gray'][$case->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $st }}">{{ ucwords(str_replace('_',' ',$case->status)) }}</span>
                </td>
                <td>{{ $case->incident_date?->format('M d, Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No cases found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3"><a href="{{ route('discipline.cases.index') }}" class="hcm-btn hcm-btn-ghost">View All Cases →</a></div>
</div>
@endsection
