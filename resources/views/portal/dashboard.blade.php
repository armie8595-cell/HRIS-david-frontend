{{-- File: resources/views/portal/dashboard.blade.php --}}
@extends('layouts.portal')

@section('title', 'My Dashboard')

@section('content')
<div class="portal-page-header">
    <h1>Welcome back, {{ auth('applicant')->user()->first_name }}! 👋</h1>
    <p>Here's a summary of your job applications and portal activity.</p>
</div>

{{-- Stat Cards --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin-bottom:1.5rem;">
    <div class="portal-card" style="display:flex;align-items:center;gap:1rem;">
        <div style="width:44px;height:44px;border-radius:10px;background:#edf2ff;display:flex;align-items:center;justify-content:center;color:#3b5bdb;font-size:1.2rem;flex-shrink:0;">
            <i class="fas fa-file-lines"></i>
        </div>
        <div>
            <div style="font-size:1.6rem;font-weight:700;color:#1a2340;line-height:1.1;">{{ $applications->count() }}</div>
            <div style="font-size:.82rem;color:#718096;">Total Applications</div>
        </div>
    </div>

    <div class="portal-card" style="display:flex;align-items:center;gap:1rem;">
        <div style="width:44px;height:44px;border-radius:10px;background:#e0f5ff;display:flex;align-items:center;justify-content:center;color:#0ea5e9;font-size:1.2rem;flex-shrink:0;">
            <i class="fas fa-spinner"></i>
        </div>
        <div>
            <div style="font-size:1.6rem;font-weight:700;color:#1a2340;line-height:1.1;">
                {{ $applications->whereNotIn('stage', ['hired','rejected'])->count() }}
            </div>
            <div style="font-size:.82rem;color:#718096;">In Progress</div>
        </div>
    </div>

    <div class="portal-card" style="display:flex;align-items:center;gap:1rem;">
        <div style="width:44px;height:44px;border-radius:10px;background:#dcfce7;display:flex;align-items:center;justify-content:center;color:#16a34a;font-size:1.2rem;flex-shrink:0;">
            <i class="fas fa-briefcase"></i>
        </div>
        <div>
            <div style="font-size:1.6rem;font-weight:700;color:#1a2340;line-height:1.1;">{{ $openJobs }}</div>
            <div style="font-size:.82rem;color:#718096;">Open Positions</div>
        </div>
    </div>

    <div class="portal-card" style="display:flex;align-items:center;gap:1rem;">
        <div style="width:44px;height:44px;border-radius:10px;background:{{ $pds && $pds->is_submitted ? '#dcfce7' : '#fff8e1' }};display:flex;align-items:center;justify-content:center;color:{{ $pds && $pds->is_submitted ? '#16a34a' : '#f59e0b' }};font-size:1.2rem;flex-shrink:0;">
            <i class="fas fa-id-card"></i>
        </div>
        <div>
            <div style="font-size:1rem;font-weight:700;color:#1a2340;line-height:1.3;">
                {{ $pds ? ($pds->is_submitted ? 'Submitted' : 'Draft') : 'Not Started' }}
            </div>
            <div style="font-size:.82rem;color:#718096;">PDS Status</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;">
    {{-- Recent Applications --}}
    <div class="portal-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.2rem;">
            <h6 style="font-weight:700;margin:0;color:#1a2340;">Recent Applications</h6>
            <a href="{{ route('portal.applications.index') }}" style="font-size:.82rem;color:#3b5bdb;">View all →</a>
        </div>
        @forelse($applications->take(5) as $app)
        <div style="display:flex;justify-content:space-between;align-items:center;padding:.75rem 0;{{ !$loop->last ? 'border-bottom:1px solid #f0f4f8;' : '' }}">
            <div>
                <div style="font-weight:600;font-size:.9rem;color:#1a2340;">
                    {{ $app->jobPosting?->title ?? 'N/A' }}
                </div>
                <div style="font-size:.78rem;color:#718096;">
                    {{ $app->jobPosting?->department?->name ?? '' }}
                    · {{ $app->applied_at?->format('M d, Y') ?? '' }}
                </div>
            </div>
            <span class="stage-pill stage-{{ $app->stage }}">
                {{ ucfirst($app->stage) }}
            </span>
        </div>
        @empty
        <div style="text-align:center;padding:2rem;color:#718096;">
            <i class="fas fa-file-circle-plus" style="font-size:1.5rem;margin-bottom:.5rem;display:block;"></i>
            No applications yet.
            <a href="{{ route('portal.jobs.index') }}" style="color:#3b5bdb;">Browse job openings</a>
        </div>
        @endforelse
    </div>

    {{-- Quick Links --}}
    <div style="display:flex;flex-direction:column;gap:1rem;">
        <div class="portal-card">
            <h6 style="font-weight:700;margin-bottom:1rem;color:#1a2340;">Quick Actions</h6>
            <a href="{{ route('portal.jobs.index') }}" class="btn btn-primary w-100 mb-2" style="border-radius:8px;">
                <i class="fas fa-search me-2"></i> Browse Jobs
            </a>
            <a href="{{ route('portal.pds.show') }}" class="btn btn-outline-primary w-100 mb-2" style="border-radius:8px;">
                <i class="fas fa-id-card me-2"></i> {{ $pds ? 'Edit My PDS' : 'Fill Up PDS' }}
            </a>
            <a href="{{ route('portal.profile.show') }}" class="btn btn-outline-secondary w-100" style="border-radius:8px;">
                <i class="fas fa-user me-2"></i> My Profile
            </a>
        </div>

        @if(!$pds || !$pds->is_submitted)
        <div class="portal-card" style="background:#fff8e1;border-color:#fde68a;">
            <div style="display:flex;gap:.75rem;align-items:flex-start;">
                <i class="fas fa-circle-exclamation" style="color:#f59e0b;margin-top:2px;"></i>
                <div>
                    <div style="font-weight:600;font-size:.88rem;color:#92400e;">PDS Incomplete</div>
                    <p style="font-size:.8rem;color:#78350f;margin:.25rem 0 .75rem;">
                        Complete your Personal Data Sheet to strengthen your application.
                    </p>
                    <a href="{{ route('portal.pds.show') }}" class="btn btn-warning btn-sm" style="border-radius:6px;">
                        Fill Up Now
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
