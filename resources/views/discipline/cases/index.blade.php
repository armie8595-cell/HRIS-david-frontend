{{-- resources/views/discipline/cases/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Disciplinary Cases')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Disciplinary Cases</h1>
    </div>
    <div class="page-header-right">
        <button class="hcm-btn hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#caseModal">
            <i class="fas fa-plus me-1"></i> File Case
        </button>
    </div>
</div>

<div class="hcm-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-2">
            <select name="status" class="form-select hcm-input">
                <option value="">All Status</option>
                <option value="open"          {{ request('status')=='open'          ? 'selected':'' }}>Open</option>
                <option value="under_review"  {{ request('status')=='under_review'  ? 'selected':'' }}>Under Review</option>
                <option value="resolved"      {{ request('status')=='resolved'      ? 'selected':'' }}>Resolved</option>
                <option value="closed"        {{ request('status')=='closed'        ? 'selected':'' }}>Closed</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="severity" class="form-select hcm-input">
                <option value="">All Severity</option>
                <option value="minor"    {{ request('severity')=='minor'    ? 'selected':'' }}>Minor</option>
                <option value="moderate" {{ request('severity')=='moderate' ? 'selected':'' }}>Moderate</option>
                <option value="major"    {{ request('severity')=='major'    ? 'selected':'' }}>Major</option>
                <option value="grave"    {{ request('severity')=='grave'    ? 'selected':'' }}>Grave</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-search me-1"></i>Filter</button>
            <a href="{{ route('discipline.cases.index') }}" class="hcm-btn hcm-btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Case No.</th><th>Employee</th><th>Offense</th><th>Severity</th><th>Date</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($cases as $case)
            <tr>
                <td><code>{{ $case->case_number }}</code></td>
                <td class="fw-600">{{ $case->employee->full_name }}</td>
                <td>{{ Str::limit($case->offense, 40) }}</td>
                <td>
                    @php $sc = ['minor'=>'gold','moderate'=>'blue','major'=>'red','grave'=>'red'][$case->severity] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $sc }}">{{ ucfirst($case->severity) }}</span>
                </td>
                <td>{{ $case->incident_date?->format('M d, Y') }}</td>
                <td>
                    @php $st = ['open'=>'gold','under_review'=>'blue','resolved'=>'green','closed'=>'gray'][$case->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $st }}">{{ ucwords(str_replace('_',' ',$case->status)) }}</span>
                </td>
                <td class="text-end">
                    <a href="{{ route('discipline.cases.show', $case) }}" class="hcm-btn hcm-btn-sm hcm-btn-ghost"><i class="fas fa-eye"></i></a>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted py-4"><i class="fas fa-gavel fa-2x mb-2 d-block"></i>No disciplinary cases.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $cases->links() }}</div>
</div>

{{-- File Case Modal --}}
<div class="modal fade" id="caseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('discipline.cases.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">File Disciplinary Case</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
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
                        <label class="form-label">Incident Date</label>
                        <input type="date" name="incident_date" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Severity</label>
                        <select name="severity" class="form-select hcm-input">
                            <option value="minor">Minor</option>
                            <option value="moderate">Moderate</option>
                            <option value="major">Major</option>
                            <option value="grave">Grave</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Offense / Violation</label>
                        <input type="text" name="offense" class="form-control hcm-input" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description / Facts</label>
                        <textarea name="description" class="form-control hcm-input" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">File Case</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
