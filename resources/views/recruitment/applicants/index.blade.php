@extends('layouts.app')

@section('title', 'Applicants')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Applicants</h1>
        <p class="hcm-page-subtitle">Track all candidates across hiring stages</p>
    </div>
    <div class="d-flex gap-2">
        <div class="hcm-view-toggle">
            <a href="?{{ http_build_query(array_merge(request()->all(), ['view'=>'table'])) }}"
               class="btn btn-sm {{ request('view','table') === 'table' ? 'btn-hcm-primary' : 'btn-hcm-outline' }}">
                <i class="fas fa-table"></i>
            </a>
            <a href="?{{ http_build_query(array_merge(request()->all(), ['view'=>'kanban'])) }}"
               class="btn btn-sm {{ request('view') === 'kanban' ? 'btn-hcm-primary' : 'btn-hcm-outline' }}">
                <i class="fas fa-columns"></i>
            </a>
        </div>
        <a href="{{ route('recruitment.applicants.create') }}" class="btn btn-hcm-gold">
            <i class="fas fa-user-plus me-1"></i> Add Applicant
        </a>
    </div>
</div>

{{-- Filters --}}
<div class="filter-bar mb-4">
    <form method="GET" action="{{ route('recruitment.applicants.index') }}" class="row g-2 align-items-end">
        <input type="hidden" name="view" value="{{ request('view', 'table') }}">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control hcm-input"
                   placeholder="Search by name or email..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="job_posting_id" class="form-select hcm-input">
                <option value="">All Job Postings</option>
                @foreach($jobPostings as $job)
                    <option value="{{ $job->id }}" {{ request('job_posting_id') == $job->id ? 'selected' : '' }}>
                        {{ $job->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="stage" class="form-select hcm-input">
                <option value="">All Stages</option>
                @foreach($stages as $stage)
                    <option value="{{ $stage }}" {{ request('stage') === $stage ? 'selected' : '' }}>
                        {{ ucfirst($stage) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-hcm-primary flex-grow-1"><i class="fas fa-search me-1"></i> Filter</button>
            @if(request()->hasAny(['search', 'job_posting_id', 'stage']))
                <a href="{{ route('recruitment.applicants.index') }}?view={{ request('view','table') }}" class="btn btn-hcm-outline">Clear</a>
            @endif
        </div>
    </form>
</div>

@if(request('view') === 'kanban')
{{-- Kanban View --}}
<div class="kanban-board">
    @php
        $stageColors = [
            'applied'   => '#1565C0',
            'screening' => '#F4A900',
            'exam'      => '#0288D1',
            'interview' => '#7B1FA2',
            'job-offer' => '#2E7D32',
            'hired'     => '#1B5E20',
            'rejected'  => '#c62828',
        ];
    @endphp
    @foreach($stages as $stage)
    <div class="kanban-column">
        <div class="kanban-column-header" style="border-top: 3px solid {{ $stageColors[$stage] ?? '#ccc' }}">
            <span class="fw-bold">{{ ucfirst($stage) }}</span>
            <span class="hcm-badge badge-info">{{ $kanbanGroups[$stage]->count() }}</span>
        </div>
        <div class="kanban-cards">
            @forelse($kanbanGroups[$stage] as $applicant)
            <div class="kanban-card">
                <div class="fw-semibold">{{ $applicant->full_name }}</div>
                <div class="small text-muted mb-2">{{ $applicant->jobPosting->title ?? '—' }}</div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted">{{ $applicant->created_at->diffForHumans() }}</span>
                    <a href="{{ route('recruitment.applicants.show', $applicant) }}"
                       class="btn btn-sm btn-outline-secondary py-0 px-2">View</a>
                </div>
            </div>
            @empty
            <div class="kanban-empty">No applicants</div>
            @endforelse
        </div>
    </div>
    @endforeach
</div>
@else
{{-- Table View --}}
<div class="hcm-card">
    <div class="table-responsive">
        <table class="table hcm-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Position Applied</th>
                    <th>Source</th>
                    <th>Stage</th>
                    <th>Applied</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applicants as $applicant)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $applicant->full_name }}</div>
                        <div class="small text-muted">{{ $applicant->email }}</div>
                    </td>
                    <td>
                        {{ $applicant->jobPosting->title ?? '—' }}
                        <div class="small text-muted">{{ $applicant->jobPosting->department->name ?? '' }}</div>
                    </td>
                    <td>{{ ucfirst($applicant->source ?? '—') }}</td>
                    <td>
                        <span class="hcm-badge {{ $applicant->stage_color }}">{{ ucfirst($applicant->stage) }}</span>
                    </td>
                    <td>{{ $applicant->created_at->format('M d, Y') }}</td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('recruitment.applicants.show', $applicant) }}"
                               class="btn btn-sm btn-outline-secondary" title="View"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('recruitment.applicants.edit', $applicant) }}"
                               class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('recruitment.applicants.destroy', $applicant) }}" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirmDelete()"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="hcm-empty-state">
                            <i class="fas fa-users hcm-empty-icon"></i>
                            <p class="hcm-empty-title">No applicants found</p>
                            <p class="hcm-empty-desc">Start by adding applicants to open job postings.</p>
                            {{-- <a href="{{ route('recruitment.applicants.create') }}" class="btn btn-hcm-gold">
                                <i class="fas fa-user-plus me-1"></i> Add Applicant
                            </a> --}}
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($applicants->hasPages())
        <div class="p-3">{{ $applicants->links() }}</div>
    @endif
</div>
@endif
@endsection
