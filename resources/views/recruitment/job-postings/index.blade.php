@extends('layouts.app')

@section('title', 'Job Postings')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Job Postings</h1>
        <p class="hcm-page-subtitle">Manage all open and closed positions</p>
    </div>
    <a href="{{ route('recruitment.job-postings.create') }}" class="btn btn-hcm-gold">
        <i class="fas fa-plus me-1"></i> Post New Job
    </a>
</div>

{{-- Filter Bar --}}
<div class="filter-bar mb-4">
    <form method="GET" action="{{ route('recruitment.job-postings.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control hcm-input"
                   placeholder="Search title or code..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="department_id" class="form-select hcm-input">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                        {{ $dept->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select hcm-input">
                <option value="">All Status</option>
                <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                <option value="on-hold" {{ request('status') === 'on-hold' ? 'selected' : '' }}>On Hold</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-hcm-primary flex-grow-1">
                <i class="fas fa-search me-1"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'department_id', 'status']))
                <a href="{{ route('recruitment.job-postings.index') }}" class="btn btn-hcm-outline">Clear</a>
            @endif
        </div>
    </form>
</div>

{{-- Table --}}
<div class="hcm-card">
    <div class="table-responsive">
        <table class="table hcm-table">
            <thead>
                <tr>
                    <th>Job Code</th>
                    <th>Title</th>
                    <th>Department</th>
                    <th class="text-center">Slots</th>
                    <th class="text-center">Applications</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jobPostings as $job)
                <tr>
                    <td><span class="fw-semibold text-primary">{{ $job->code }}</span></td>
                    <td>
                        <a href="{{ route('recruitment.job-postings.show', $job) }}" class="text-decoration-none fw-medium">
                            {{ $job->title }}
                        </a>
                        <div class="small text-muted">{{ ucfirst($job->employment_type) }} · {{ ucfirst($job->level) }}</div>
                    </td>
                    <td>{{ $job->department->name ?? '—' }}</td>
                    <td class="text-center">
                        <span class="hcm-badge {{ $job->slots_remaining > 0 ? 'badge-success' : 'badge-danger' }}">
                            {{ $job->slots_remaining }}/{{ $job->slots }}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="hcm-badge badge-info">{{ $job->applicants_count }}</span>
                    </td>
                    <td>
                        @if($job->deadline)
                            <span class="{{ $job->deadline < now() ? 'text-danger' : 'text-dark' }}">
                                {{ $job->deadline->format('M d, Y') }}
                            </span>
                            @if($job->deadline < now() && $job->status === 'open')
                                <div class="small text-danger">Expired</div>
                            @endif
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $statusColors = ['open'=>'badge-success','draft'=>'badge-warning','closed'=>'badge-secondary','on-hold'=>'badge-danger'];
                        @endphp
                        <span class="hcm-badge {{ $statusColors[$job->status] ?? 'badge-secondary' }}">
                            {{ ucfirst($job->status) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('recruitment.job-postings.show', $job) }}"
                               class="btn btn-sm btn-outline-secondary" title="View"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('recruitment.job-postings.edit', $job) }}"
                               class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('recruitment.job-postings.destroy', $job) }}" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirmDelete()" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="hcm-empty-state">
                            <i class="fas fa-briefcase hcm-empty-icon"></i>
                            <p class="hcm-empty-title">No job postings found</p>
                            <p class="hcm-empty-desc">Create your first job posting to start attracting candidates.</p>
                            {{-- <a href="{{ route('recruitment.job-postings.create') }}" class="btn btn-hcm-gold">
                                <i class="fas fa-plus me-1"></i> Post New Job
                            </a> --}}
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($jobPostings->hasPages())
        <div class="p-3">{{ $jobPostings->links() }}</div>
    @endif
</div>
@endsection
