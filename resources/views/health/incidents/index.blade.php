{{-- resources/views/health/incidents/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Health Incident Reports')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Health Incident Reports</h1>
    </div>
    <div class="page-header-right">
        <button class="hcm-btn hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#incidentModal">
            <i class="fas fa-plus me-1"></i> Report Incident
        </button>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Employee</th><th>Date</th><th>Type</th><th>Description</th><th>Severity</th><th>Action Taken</th></tr>
            </thead>
            <tbody>
            @forelse($incidents as $inc)
            <tr>
                <td class="fw-600">{{ $inc->employee->full_name }}</td>
                <td>{{ $inc->incident_date?->format('M d, Y') }}</td>
                <td><span class="hcm-badge hcm-badge-blue">{{ ucfirst(str_replace('_',' ',$inc->incident_type)) }}</span></td>
                <td>{{ Str::limit($inc->description, 50) }}</td>
                <td>
                    @php $sc = ['minor'=>'gold','moderate'=>'blue','major'=>'red'][$inc->severity] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $sc }}">{{ ucfirst($inc->severity) }}</span>
                </td>
                <td>{{ Str::limit($inc->action_taken ?? '—', 40) }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No incident reports.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $incidents->links() }}</div>
</div>

<div class="modal fade" id="incidentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('health.incidents.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Report Incident</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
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
                        <label class="form-label">Date</label>
                        <input type="date" name="incident_date" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Type</label>
                        <select name="incident_type" class="form-select hcm-input">
                            <option value="work_accident">Work Accident</option>
                            <option value="illness">Illness</option>
                            <option value="near_miss">Near Miss</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Severity</label>
                        <select name="severity" class="form-select hcm-input">
                            <option value="minor">Minor</option>
                            <option value="moderate">Moderate</option>
                            <option value="major">Major</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control hcm-input" rows="2" required></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Action Taken</label>
                        <textarea name="action_taken" class="form-control hcm-input" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Submit Report</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
