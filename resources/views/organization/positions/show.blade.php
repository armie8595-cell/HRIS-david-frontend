@extends('layouts.app')

@section('title', $position->title)

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">{{ $position->title }}</h1>
        <p class="hcm-page-subtitle">{{ $position->department->name ?? '—' }}</p>
    </div>
    <div class="d-flex gap-2">
        @can('edit positions')
            <a href="{{ route('organization.positions.edit', $position) }}" class="btn btn-hcm-primary">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
        @endcan
        <a href="{{ route('organization.positions.index') }}" class="btn btn-hcm-outline">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-3" style="color:#1565C0"><i class="fas fa-briefcase me-2"></i>Position Details</h6>
            <dl class="row mb-0">
                <dt class="col-5 text-muted small">Title</dt>
                <dd class="col-7 fw-semibold">{{ $position->title }}</dd>
                <dt class="col-5 text-muted small">Department</dt>
                <dd class="col-7">{{ $position->department->name ?? '—' }}</dd>
                <dt class="col-5 text-muted small">Level</dt>
                <dd class="col-7">{{ $position->job_level ?? '—' }}</dd>
                <dt class="col-5 text-muted small">Headcount</dt>
                <dd class="col-7">{{ $position->employees->count() }}</dd>
                <dt class="col-5 text-muted small">Salary Range</dt>
                <dd class="col-7">
                    @if($position->min_salary || $position->max_salary)
                        ₱{{ number_format($position->min_salary) }} – ₱{{ number_format($position->max_salary) }}
                    @else —
                    @endif
                </dd>
                @if($position->description)
                <dt class="col-5 text-muted small">Description</dt>
                <dd class="col-7 small">{{ $position->description }}</dd>
                @endif
            </dl>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-3" style="color:#1565C0"><i class="fas fa-users me-2"></i>Employees in this Position</h6>
            @if($position->employees->isEmpty())
                <p class="text-muted text-center py-4">No employees in this position.</p>
            @else
                <div class="table-responsive">
                    <table class="hcm-table table mb-0">
                        <thead><tr><th>Name</th><th>Department</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach($position->employees as $emp)
                            <tr>
                                <td class="fw-semibold">{{ $emp->full_name }}</td>
                                <td>{{ $emp->department->name ?? '—' }}</td>
                                <td>
                                    <span class="hcm-badge {{ $emp->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                                        {{ ucfirst($emp->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
