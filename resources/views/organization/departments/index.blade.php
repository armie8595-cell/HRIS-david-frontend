@extends('layouts.app')

@section('title', 'Departments')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Departments</h1>
        <p class="hcm-page-subtitle">Manage organizational departments</p>
    </div>
    @can('create departments')
    <a href="{{ route('organization.departments.create') }}" class="btn btn-hcm-primary">
        <i class="fas fa-plus me-1"></i> New Department
    </a>
    @endcan
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($departments->isEmpty())
    <div class="hcm-empty-state">
        <i class="fas fa-sitemap fa-3x mb-3 text-muted"></i>
        <h5>No departments yet</h5>
        <p class="text-muted">Create your first department to get started.</p>
        @can('create departments')
            <a href="{{ route('organization.departments.create') }}" class="btn btn-hcm-primary mt-2">Create Department</a>
        @endcan
    </div>
@else
    <div class="row g-4">
        @foreach($departments as $dept)
        <div class="col-md-6 col-xl-4">
            <div class="hcm-card h-100">
                <div class="p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:48px;height:48px;background:linear-gradient(135deg,#1565C0,#0D1B2A)">
                                <i class="fas fa-building text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $dept->name }}</h6>
                                @if($dept->code)
                                    <small class="text-muted">{{ $dept->code }}</small>
                                @endif
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('organization.departments.show', $dept) }}"><i class="fas fa-eye me-2"></i>View</a></li>
                                @can('edit departments')
                                <li><a class="dropdown-item" href="{{ route('organization.departments.edit', $dept) }}"><i class="fas fa-edit me-2"></i>Edit</a></li>
                                @endcan
                                @can('delete departments')
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('organization.departments.destroy', $dept) }}"
                                          onsubmit="return confirm('Delete {{ $dept->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="dropdown-item text-danger"><i class="fas fa-trash me-2"></i>Delete</button>
                                    </form>
                                </li>
                                @endcan
                            </ul>
                        </div>
                    </div>

                    @if($dept->description)
                        <p class="text-muted small mb-3">{{ Str::limit($dept->description, 80) }}</p>
                    @endif

                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <div class="text-center">
                            <div class="fw-bold fs-5" style="color:#1565C0">{{ $dept->employees_count }}</div>
                            <small class="text-muted">Employees</small>
                        </div>
                        <div class="text-center">
                            <div class="fw-bold fs-5" style="color:#F4A900">{{ $dept->positions->count() ?? 0 }}</div>
                            <small class="text-muted">Positions</small>
                        </div>
                        <div class="text-center">
                            @if($dept->manager)
                                <div class="fw-semibold small">{{ $dept->manager->full_name }}</div>
                                <small class="text-muted">Manager</small>
                            @else
                                <div class="text-muted small">—</div>
                                <small class="text-muted">No Manager</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
