{{-- resources/views/health/wellness/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Wellness Programs')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Wellness Programs</h1>
    </div>
    <div class="page-header-right">
        <button class="hcm-btn hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#wellnessModal">
            <i class="fas fa-plus me-1"></i> Add Program
        </button>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Program</th><th>Date</th><th>Type</th><th>Participants</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse($wellness as $w)
            <tr>
                <td class="fw-600">{{ $w->program_name }}</td>
                <td>{{ $w->date?->format('M d, Y') }}</td>
                <td><span class="hcm-badge hcm-badge-blue">{{ ucfirst($w->type) }}</span></td>
                <td>{{ $w->participants_count ?? 0 }}</td>
                <td>
                    @php $sc = ['planned'=>'gold','ongoing'=>'blue','completed'=>'green','cancelled'=>'red'][$w->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $sc }}">{{ ucfirst($w->status) }}</span>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No wellness programs.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="wellnessModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('health.wellness.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Wellness Program</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label">Program Name</label>
                        <input type="text" name="program_name" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control hcm-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select hcm-input">
                            <option value="seminar">Seminar</option>
                            <option value="activity">Physical Activity</option>
                            <option value="check_up">Health Check-up</option>
                            <option value="mental_health">Mental Health</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control hcm-input" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Save</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
