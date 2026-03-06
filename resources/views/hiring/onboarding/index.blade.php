@extends('layouts.app')

@section('title', 'Onboarding')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Onboarding</h1>
        <p class="hcm-page-subtitle">Manage new hire onboarding progress</p>
    </div>
    <a href="{{ route('hiring.onboarding.create') }}" class="btn btn-hcm-gold">
        <i class="fas fa-user-check me-1"></i> New Onboarding
    </a>
</div>

<div class="filter-bar mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <select name="status" class="form-select hcm-input">
                <option value="">All Status</option>
                @foreach(['pre-boarding','onboarding','probationary','regularized'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('-',' ',$s)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="department_id" class="form-select hcm-input">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-hcm-primary flex-grow-1"><i class="fas fa-search me-1"></i> Filter</button>
            @if(request()->hasAny(['status','department_id']))
                <a href="{{ route('hiring.onboarding.index') }}" class="btn btn-hcm-outline">Clear</a>
            @endif
        </div>
    </form>
</div>

@if($newHires->count())
<div class="row g-3">
    @foreach($newHires as $hire)
    @php
        $statusColors = ['pre-boarding'=>'badge-warning','onboarding'=>'badge-info','probationary'=>'badge-secondary','regularized'=>'badge-success'];
        $progress = $hire->checklist_progress_percent;
    @endphp
    <div class="col-md-6 col-xl-4">
        <div class="hcm-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <div class="fw-bold">
                        {{ $hire->applicant ? $hire->applicant->full_name : ($hire->user ? $hire->user->full_name : 'New Hire #' . $hire->id) }}
                    </div>
                    <div class="small text-muted">{{ $hire->position->title ?? '—' }} · {{ $hire->department->name ?? '—' }}</div>
                </div>
                <span class="hcm-badge {{ $statusColors[$hire->status] ?? 'badge-secondary' }}">
                    {{ ucfirst(str_replace('-',' ',$hire->status)) }}
                </span>
            </div>

            <div class="small text-muted mb-1">Start Date: {{ $hire->start_date?->format('M d, Y') ?? '—' }}</div>

            @if($hire->onboarding_checklist_id)
            <div class="mt-2 mb-1">
                <div class="d-flex justify-content-between small mb-1">
                    <span>Checklist Progress</span>
                    <span class="fw-semibold">{{ $progress }}%</span>
                </div>
                <div class="progress" style="height:6px">
                    <div class="progress-bar bg-primary" style="width:{{ $progress }}%"></div>
                </div>
            </div>
            @endif

            <div class="mt-3 d-flex gap-2">
                <a href="{{ route('hiring.onboarding.show', $hire) }}" class="btn btn-sm btn-hcm-primary flex-grow-1">
                    <i class="fas fa-eye me-1"></i> View
                </a>
                <a href="{{ route('hiring.onboarding.edit', $hire) }}" class="btn btn-sm btn-hcm-outline">
                    <i class="fas fa-edit"></i>
                </a>
                <form method="POST" action="{{ route('hiring.onboarding.destroy', $hire) }}" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"
                            onclick="return confirmDelete()"><i class="fas fa-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="mt-3">{{ $newHires->links() }}</div>
@else
<div class="hcm-card">
    <div class="hcm-empty-state">
        <i class="fas fa-user-clock hcm-empty-icon"></i>
        <p class="hcm-empty-title">No onboarding records</p>
        <p class="hcm-empty-desc">Create onboarding records for newly hired employees.</p>
        <a href="{{ route('hiring.onboarding.create') }}" class="btn btn-hcm-gold">
            <i class="fas fa-user-check me-1"></i> New Onboarding
        </a>
    </div>
</div>
@endif
@endsection
