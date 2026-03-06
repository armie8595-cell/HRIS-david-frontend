{{-- File: resources/views/portal/applications/index.blade.php --}}
@extends('layouts.portal')

@section('title', 'My Applications')

@section('content')
<div class="portal-page-header">
    <h1><i class="fas fa-file-lines me-2" style="color:#3b5bdb;"></i>My Applications</h1>
    <p>Track the status of all your job applications.</p>
</div>

@forelse($applications as $app)
<div class="portal-card" style="margin-bottom:1rem;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;flex-wrap:wrap;">
        <div style="flex:1;">
            <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;margin-bottom:.4rem;">
                <a href="{{ route('portal.applications.show', $app->id) }}"
                   style="font-size:1rem;font-weight:700;color:#1a2340;text-decoration:none;">
                    {{ $app->jobPosting?->title ?? 'Unknown Position' }}
                </a>
                <span class="stage-pill stage-{{ $app->stage }}">
                    {{ ucfirst($app->stage) }}
                </span>
            </div>
            <div style="font-size:.82rem;color:#718096;display:flex;gap:1.2rem;flex-wrap:wrap;">
                <span><i class="fas fa-building me-1"></i>{{ $app->jobPosting?->department?->name ?? 'N/A' }}</span>
                <span><i class="fas fa-calendar me-1"></i>Applied: {{ $app->applied_at?->format('M d, Y') ?? 'N/A' }}</span>
                <span><i class="fas fa-briefcase me-1"></i>{{ ucfirst(str_replace('-',' ',$app->jobPosting?->employment_type ?? '')) }}</span>
            </div>

            {{-- Mini timeline --}}
            <div class="stage-timeline" style="margin-top:1rem;max-width:600px;">
                @php
                    $stages = ['applied','screening','shortlisted','interview','assessment','offer','hired'];
                    $current = $app->stage;
                    $currentIdx = array_search($current, $stages);
                    $icons = ['', 'fa-eye', 'fa-list-check', 'fa-comments', 'fa-file-pen', 'fa-handshake', 'fa-user-check'];
                    $labels = ['Applied', 'Screening', 'Shortlisted', 'Interview', 'Assessment', 'Offer', 'Hired'];
                @endphp
                @if($current === 'rejected')
                    <div style="padding:.75rem 0;font-size:.82rem;color:#dc2626;">
                        <i class="fas fa-ban me-1"></i> Application was not moved forward at this time.
                    </div>
                @else
                    @foreach($stages as $i => $stage)
                    <div class="stage-step {{ $i < $currentIdx ? 'done' : ($i === $currentIdx ? 'active' : '') }}">
                        <div class="stage-step-dot">
                            <i class="fas {{ $i < $currentIdx ? 'fa-check' : $icons[$i] }}"></i>
                        </div>
                        <div class="stage-step-label">{{ $labels[$i] }}</div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:.4rem;align-items:flex-end;">
            <a href="{{ route('portal.applications.show', $app->id) }}"
               class="btn btn-sm btn-outline-primary" style="border-radius:8px;white-space:nowrap;">
                View Details
            </a>
            @if($app->stage === 'applied')
            <form action="{{ route('portal.applications.cancel', $app->id) }}" method="POST"
                  onsubmit="return confirm('Cancel this application for {{ addslashes($app->jobPosting?->title ?? '?') }}? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:8px;white-space:nowrap;">
                    <i class="fas fa-xmark me-1"></i> Cancel
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@empty
<div class="portal-card" style="text-align:center;padding:3rem;">
    <i class="fas fa-folder-open" style="font-size:2.5rem;color:#d1d9e6;margin-bottom:1rem;display:block;"></i>
    <h5 style="color:#4a5568;">No applications yet</h5>
    <p style="color:#718096;margin-bottom:1.5rem;">Start by browsing available positions.</p>
    <a href="{{ route('portal.jobs.index') }}" class="btn btn-primary" style="border-radius:8px;">
        <i class="fas fa-briefcase me-2"></i> Browse Job Openings
    </a>
</div>
@endforelse
@endsection
