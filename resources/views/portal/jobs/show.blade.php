{{-- File: resources/views/portal/jobs/show.blade.php --}}
@extends('layouts.portal')

@section('title', $job->title)

@section('content')
<div style="margin-bottom:1rem;">
    <a href="{{ route('portal.jobs.index') }}" style="color:#3b5bdb;font-size:.88rem;">
        <i class="fas fa-arrow-left me-1"></i> Back to Job Openings
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:1.5rem;align-items:start;">
    {{-- Main Content --}}
    <div>
        <div class="portal-card" style="margin-bottom:1rem;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;">
                <div>
                    <h1 style="font-family:'Sora',sans-serif;font-size:1.5rem;font-weight:700;color:#1a2340;margin:0 0 .5rem;">
                        {{ $job->title }}
                    </h1>
                    <div style="display:flex;gap:1rem;flex-wrap:wrap;font-size:.85rem;color:#718096;">
                        <span><i class="fas fa-building me-1"></i>{{ $job->department?->name ?? 'N/A' }}</span>
                        <span><i class="fas fa-users me-1"></i>{{ $job->slots }} open slot{{ $job->slots > 1 ? 's' : '' }}</span>
                        <span><i class="fas fa-briefcase me-1"></i>{{ ucfirst(str_replace('-',' ',$job->employment_type)) }}</span>
                        @if($job->level)<span><i class="fas fa-layer-group me-1"></i>{{ $job->level }}</span>@endif
                    </div>
                </div>
                @if($job->show_salary && ($job->salary_min || $job->salary_max))
                <div style="background:#edf2ff;border-radius:10px;padding:.6rem 1rem;text-align:center;">
                    <div style="font-size:.75rem;color:#6b7280;">Monthly Salary</div>
                    <div style="font-weight:700;color:#3b5bdb;font-size:1rem;">
                        ₱{{ number_format($job->salary_min) }}
                        @if($job->salary_max) – ₱{{ number_format($job->salary_max) }} @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        @if($job->description)
        <div class="portal-card" style="margin-bottom:1rem;">
            <h6 style="font-weight:700;color:#1a2340;margin-bottom:.75rem;">Job Description</h6>
            <div style="font-size:.88rem;color:#4a5568;line-height:1.7;white-space:pre-line;">{{ $job->description }}</div>
        </div>
        @endif

        @if($job->requirements)
        <div class="portal-card">
            <h6 style="font-weight:700;color:#1a2340;margin-bottom:.75rem;">Requirements & Qualifications</h6>
            <div style="font-size:.88rem;color:#4a5568;line-height:1.7;white-space:pre-line;">{{ $job->requirements }}</div>
        </div>
        @endif
    </div>

    {{-- Apply Sidebar --}}
    <div class="portal-card" style="position:sticky;top:80px;">
        @if($job->deadline)
        <div style="background:#fef3c7;border-radius:8px;padding:.6rem .875rem;margin-bottom:1rem;font-size:.82rem;color:#92400e;">
            <i class="fas fa-clock me-1"></i>
            Deadline: <strong>{{ $job->deadline->format('F d, Y') }}</strong>
            @if($job->deadline->isPast()) <span class="text-danger">(Expired)</span> @endif
        </div>
        @endif

        @if($alreadyApplied)
        <div style="background:#dcfce7;border-radius:10px;padding:1rem;text-align:center;">
            <i class="fas fa-circle-check" style="color:#16a34a;font-size:1.5rem;display:block;margin-bottom:.5rem;"></i>
            <div style="font-weight:600;color:#15803d;">You already applied!</div>
            <p style="font-size:.8rem;color:#166534;margin:.25rem 0 .75rem;">Track your application status below.</p>
            <a href="{{ route('portal.applications.index') }}" class="btn btn-success btn-sm w-100" style="border-radius:8px;">
                View My Applications
            </a>
        </div>
        @elseif(auth()->guard('applicant')->check())
        <div style="text-align:center;margin-bottom:1rem;">
            <span style="background:#dcfce7;color:#16a34a;font-size:.78rem;font-weight:600;padding:3px 10px;border-radius:999px;">
                <i class="fas fa-circle-check me-1"></i>Hiring Now
            </span>
        </div>
        <a href="{{ route('portal.apply', $job->id) }}" class="btn btn-primary w-100 py-2" style="border-radius:8px;font-weight:600;">
            <i class="fas fa-paper-plane me-2"></i> Apply Now
        </a>
        @else
        <p style="font-size:.85rem;color:#718096;text-align:center;margin-bottom:1rem;">
            Sign in or register to apply for this position.
        </p>
        <a href="{{ route('portal.login') }}" class="btn btn-primary w-100 mb-2" style="border-radius:8px;">
            <i class="fas fa-right-to-bracket me-2"></i> Sign In to Apply
        </a>
        <a href="{{ route('portal.register') }}" class="btn btn-outline-primary w-100" style="border-radius:8px;">
            <i class="fas fa-user-plus me-2"></i> Create Account
        </a>
        @endif

        <hr style="margin:1rem 0;">
        <div style="font-size:.78rem;color:#9ca3af;text-align:center;">
            Posted {{ $job->created_at->diffForHumans() }}
        </div>
    </div>
</div>
@endsection
