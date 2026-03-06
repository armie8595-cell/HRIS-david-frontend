@extends('layouts.app')

@section('title', $department->name)

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">{{ $department->name }}</h1>
        <p class="hcm-page-subtitle">
            @if($department->code) <span class="badge bg-secondary me-2">{{ $department->code }}</span> @endif
            {{ $department->employees->count() }} employees
        </p>
    </div>
    <div class="d-flex gap-2">
        @can('edit departments')
            <a href="{{ route('organization.departments.edit', $department) }}" class="btn btn-hcm-primary">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
        @endcan
        <a href="{{ route('organization.departments.index') }}" class="btn btn-hcm-outline">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Info card -->
    <div class="col-lg-4">
        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-3" style="color:#1565C0"><i class="fas fa-building me-2"></i>Department Info</h6>
            <dl class="row mb-0">
                <dt class="col-5 text-muted small">Name</dt>
                <dd class="col-7 fw-semibold">{{ $department->name }}</dd>
                <dt class="col-5 text-muted small">Code</dt>
                <dd class="col-7">{{ $department->code ?? '—' }}</dd>
                <dt class="col-5 text-muted small">Manager</dt>
                <dd class="col-7">{{ $department->manager->full_name ?? '—' }}</dd>
                <dt class="col-5 text-muted small">Headcount</dt>
                <dd class="col-7">{{ $department->employees->count() }}</dd>
                <dt class="col-5 text-muted small">Positions</dt>
                <dd class="col-7">{{ $department->positions->count() }}</dd>
                @if($department->description)
                <dt class="col-5 text-muted small">About</dt>
                <dd class="col-7 small">{{ $department->description }}</dd>
                @endif
            </dl>
        </div>
    </div>

    <!-- Positions -->
    <div class="col-lg-8">
        <div class="hcm-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="color:#1565C0"><i class="fas fa-briefcase me-2"></i>Positions</h6>
                @can('create positions')
                    <a href="{{ route('organization.positions.create') }}" class="btn btn-sm btn-hcm-primary">
                        <i class="fas fa-plus me-1"></i> Add Position
                    </a>
                @endcan
            </div>
            @if($department->positions->isEmpty())
                <p class="text-muted text-center py-3">No positions defined.</p>
            @else
                <div class="table-responsive">
                    <table class="hcm-table table mb-0">
                        <thead><tr><th>Title</th><th>Level</th><th>Employees</th><th>Salary Range</th></tr></thead>
                        <tbody>
                            @foreach($department->positions as $pos)
                            <tr>
                                <td><a href="{{ route('organization.positions.show', $pos) }}">{{ $pos->title }}</a></td>
                                <td>{{ $pos->job_level ?? '—' }}</td>
                                <td>{{ $pos->employees->count() }}</td>
                                <td>
                                    @if($pos->min_salary || $pos->max_salary)
                                        ₱{{ number_format($pos->min_salary) }} – ₱{{ number_format($pos->max_salary) }}
                                    @else —
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Employees -->
        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-3" style="color:#1565C0"><i class="fas fa-users me-2"></i>Employees</h6>
            @if($department->employees->isEmpty())
                <p class="text-muted text-center py-3">No employees assigned.</p>
            @else
                <div class="row g-3">
                    @foreach($department->employees as $emp)
                    <div class="col-sm-6 col-md-4">
                        <div class="d-flex align-items-center gap-2 p-2 rounded" style="background:#F5F7FA">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:36px;height:36px;background:#1565C0;color:#fff;font-weight:700;font-size:13px">
                                {{ strtoupper(substr($emp->first_name,0,1).substr($emp->last_name,0,1)) }}
                            </div>
                            <div class="overflow-hidden">
                                <div class="fw-semibold small text-truncate">{{ $emp->full_name }}</div>
                                <div class="text-muted" style="font-size:11px">{{ $emp->position->title ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
