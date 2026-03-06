{{-- File: resources/views/portal/jobs/index.blade.php --}}
@extends('layouts.portal')

@section('title', 'Job Openings')

@section('content')
<div class="portal-page-header">
    <h1><i class="fas fa-briefcase me-2" style="color:#3b5bdb;"></i>Job Openings</h1>
    <p>Browse available positions and submit your application online.</p>
</div>

{{-- Search & Filters --}}
<div class="portal-card" style="margin-bottom:1.5rem;">
    <form method="GET" action="{{ route('portal.jobs.index') }}">
        <div style="display:grid;grid-template-columns:1fr auto auto auto;gap:1rem;align-items:end;">
            <div>
                <label style="font-size:.82rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Search</label>
                <div style="position:relative;">
                    <i class="fas fa-search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#aaa;font-size:.85rem;"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="form-control" placeholder="Job title or keyword..."
                        style="padding-left:2rem;border-radius:8px;font-size:.88rem;">
                </div>
            </div>
            <div>
                <label style="font-size:.82rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Department</label>
                <select name="department" class="form-select" style="border-radius:8px;font-size:.88rem;min-width:180px;">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="font-size:.82rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Type</label>
                <select name="type" class="form-select" style="border-radius:8px;font-size:.88rem;min-width:140px;">
                    <option value="">All Types</option>
                    <option value="full-time"    {{ request('type') === 'full-time' ? 'selected' : '' }}>Full-Time</option>
                    <option value="part-time"    {{ request('type') === 'part-time' ? 'selected' : '' }}>Part-Time</option>
                    <option value="contractual"  {{ request('type') === 'contractual' ? 'selected' : '' }}>Contractual</option>
                    <option value="casual"       {{ request('type') === 'casual' ? 'selected' : '' }}>Casual</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary" style="border-radius:8px;height:38px;">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Job Cards --}}
@forelse($jobs as $job)
<div class="portal-card" style="margin-bottom:1rem;transition:box-shadow .2s;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;">
        <div style="flex:1;">
            <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;margin-bottom:.5rem;">
                <a href="{{ route('portal.jobs.show', $job->id) }}"
                   style="font-size:1.05rem;font-weight:700;color:#1a2340;text-decoration:none;">
                    {{ $job->title }}
                </a>
                <span style="background:#edf2ff;color:#3b5bdb;font-size:.72rem;font-weight:600;padding:2px 8px;border-radius:999px;">
                    {{ ucfirst(str_replace('-',' ',$job->employment_type)) }}
                </span>
                @if($job->level)
                <span style="background:#f3f4f6;color:#6b7280;font-size:.72rem;font-weight:600;padding:2px 8px;border-radius:999px;">
                    {{ $job->level }}
                </span>
                @endif
            </div>
            <div style="display:flex;gap:1.2rem;flex-wrap:wrap;font-size:.83rem;color:#718096;">
                <span><i class="fas fa-building me-1"></i>{{ $job->department?->name ?? 'N/A' }}</span>
                <span><i class="fas fa-users me-1"></i>{{ $job->slots }} slot{{ $job->slots > 1 ? 's' : '' }}</span>
                @if($job->show_salary && ($job->salary_min || $job->salary_max))
                <span>
                    <i class="fas fa-peso-sign me-1"></i>
                    {{ $job->salary_min ? number_format($job->salary_min) : '?' }}
                    @if($job->salary_max) – {{ number_format($job->salary_max) }} @endif
                </span>
                @endif
                @if($job->deadline)
                <span class="{{ $job->deadline->isPast() ? 'text-danger' : '' }}">
                    <i class="fas fa-calendar-xmark me-1"></i>Deadline: {{ $job->deadline->format('M d, Y') }}
                </span>
                @endif
            </div>
            @if($job->description)
            <p style="margin:.75rem 0 0;font-size:.85rem;color:#4a5568;line-height:1.55;-webkit-line-clamp:2;display:-webkit-box;-webkit-box-orient:vertical;overflow:hidden;">
                {{ $job->description }}
            </p>
            @endif
        </div>
        <div style="display:flex;flex-direction:column;gap:.5rem;min-width:110px;align-items:flex-end;">
            <a href="{{ route('portal.jobs.show', $job->id) }}" class="btn btn-primary btn-sm" style="border-radius:8px;">
                View & Apply
            </a>
            <span style="font-size:.75rem;color:#aaa;">{{ $job->created_at->diffForHumans() }}</span>
        </div>
    </div>
</div>
@empty
<div class="portal-card" style="text-align:center;padding:3rem;">
    <i class="fas fa-briefcase" style="font-size:2.5rem;color:#d1d9e6;margin-bottom:1rem;display:block;"></i>
    <h5 style="color:#4a5568;">No job openings found</h5>
    <p style="color:#718096;">Try adjusting your search filters.</p>
    @if(request()->hasAny(['search','department','type']))
    <a href="{{ route('portal.jobs.index') }}" class="btn btn-outline-primary btn-sm" style="border-radius:8px;">Clear Filters</a>
    @endif
</div>
@endforelse

{{-- Pagination --}}
<div style="margin-top:1rem;">
    {{ $jobs->links() }}
</div>
@endsection
