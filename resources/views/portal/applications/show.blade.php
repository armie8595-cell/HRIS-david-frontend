{{-- File: resources/views/portal/applications/show.blade.php --}}
@extends('layouts.portal')

@section('title', 'Application — ' . ($application->jobPosting?->title ?? 'Detail'))

@section('content')
<div style="margin-bottom:1rem;">
    <a href="{{ route('portal.applications.index') }}" style="color:#3b5bdb;font-size:.88rem;">
        <i class="fas fa-arrow-left me-1"></i> Back to My Applications
    </a>
</div>

<div class="portal-page-header">
    <h1>{{ $application->jobPosting?->title ?? 'Position' }}</h1>
    <p>{{ $application->jobPosting?->department?->name ?? '' }}
       · Applied {{ $application->applied_at?->format('F d, Y') ?? '' }}</p>
</div>

<div style="display:grid;grid-template-columns:1fr 280px;gap:1.5rem;align-items:start;">
    {{-- Main --}}
    <div>
        {{-- Stage Timeline --}}
        <div class="portal-card" style="margin-bottom:1rem;">
            <h6 style="font-weight:700;color:#1a2340;margin-bottom:1.2rem;">Application Status</h6>
            @php
                $stages = [
                    'applied'     => ['label'=>'Applied',     'icon'=>'fa-file-lines', 'desc'=>'Application received.'],
                    'screening'   => ['label'=>'Screening',   'icon'=>'fa-eye',        'desc'=>'HR is reviewing your application.'],
                    'shortlisted' => ['label'=>'Shortlisted', 'icon'=>'fa-list-check', 'desc'=>'You have been shortlisted!'],
                    'interview'   => ['label'=>'Interview',   'icon'=>'fa-comments',   'desc'=>'Interview scheduled or in progress.'],
                    'assessment'  => ['label'=>'Assessment',  'icon'=>'fa-file-pen',   'desc'=>'Exam or skill assessment stage.'],
                    'offer'       => ['label'=>'Job Offer',   'icon'=>'fa-handshake',  'desc'=>'Congratulations — a job offer has been extended!'],
                    'hired'       => ['label'=>'Hired',       'icon'=>'fa-user-check', 'desc'=>'Welcome to the team!'],
                ];
                $stageKeys   = array_keys($stages);
                $currentStage = $application->stage;
                $currentIdx   = array_search($currentStage, $stageKeys);
            @endphp

            @if($currentStage === 'rejected')
            <div style="background:#fef2f2;border-radius:10px;padding:1rem;display:flex;gap:.75rem;align-items:flex-start;">
                <i class="fas fa-circle-xmark" style="color:#dc2626;font-size:1.2rem;margin-top:2px;"></i>
                <div>
                    <div style="font-weight:700;color:#991b1b;">Application Not Moved Forward</div>
                    <p style="font-size:.85rem;color:#7f1d1d;margin:.25rem 0 0;">
                        Thank you for your interest. Unfortunately your application was not selected at this time.
                        @if($application->rejection_reason)
                            <br><em>Reason: {{ $application->rejection_reason }}</em>
                        @endif
                    </p>
                </div>
            </div>
            @else
            <div class="stage-timeline">
                @foreach($stages as $key => $info)
                @php
                    $idx = array_search($key, $stageKeys);
                    $class = $idx < $currentIdx ? 'done' : ($idx === $currentIdx ? 'active' : '');
                @endphp
                <div class="stage-step {{ $class }}">
                    <div class="stage-step-dot">
                        <i class="fas {{ $idx < $currentIdx ? 'fa-check' : $info['icon'] }}"></i>
                    </div>
                    <div class="stage-step-label">{{ $info['label'] }}</div>
                </div>
                @endforeach
            </div>
            @if(isset($stages[$currentStage]))
            <div style="background:#edf2ff;border-radius:8px;padding:.75rem 1rem;margin-top:1rem;font-size:.85rem;color:#3730a3;">
                <i class="fas fa-circle-info me-2"></i>
                <strong>Current stage:</strong> {{ $stages[$currentStage]['desc'] }}
            </div>
            @endif
            @endif
        </div>

        {{-- Application Info --}}
        <div class="portal-card">
            <h6 style="font-weight:700;color:#1a2340;margin-bottom:1rem;">Application Details</h6>
            <table style="width:100%;font-size:.88rem;border-collapse:collapse;">
                @php
                    $rows = [
                        'Full Name'         => $application->first_name . ' ' . $application->last_name,
                        'Email'             => $application->email,
                        'Phone'             => $application->phone ?? 'N/A',
                        'Date of Birth'     => $application->date_of_birth?->format('F d, Y') ?? 'N/A',
                        'Gender'            => ucfirst($application->gender ?? 'N/A'),
                        'Civil Status'      => ucfirst($application->civil_status ?? 'N/A'),
                        'Highest Education' => $application->highest_education ?? 'N/A',
                        'Years Experience'  => $application->years_of_experience . ' year(s)',
                        'Source'            => ucfirst(str_replace('-',' ',$application->source ?? '')),
                        'Applied On'        => $application->applied_at?->format('F d, Y h:i A') ?? 'N/A',
                    ];
                @endphp
                @foreach($rows as $label => $value)
                <tr style="border-bottom:1px solid #f0f4f8;">
                    <td style="padding:.5rem 0;color:#718096;width:40%;">{{ $label }}</td>
                    <td style="padding:.5rem 0;font-weight:600;color:#1a2340;">{{ $value }}</td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>

    {{-- Sidebar --}}
    <div style="display:flex;flex-direction:column;gap:1rem;">
        <div class="portal-card">
            <h6 style="font-weight:700;color:#1a2340;margin-bottom:1rem;">Position Info</h6>
            <div style="font-size:.85rem;color:#4a5568;">
                <div style="font-weight:600;font-size:.95rem;color:#1a2340;margin-bottom:.3rem;">
                    {{ $application->jobPosting?->title }}
                </div>
                <div style="color:#718096;margin-bottom:.3rem;">
                    {{ $application->jobPosting?->department?->name }}
                </div>
                <span style="background:#edf2ff;color:#3b5bdb;font-size:.75rem;font-weight:600;padding:2px 8px;border-radius:999px;">
                    {{ ucfirst(str_replace('-',' ',$application->jobPosting?->employment_type ?? '')) }}
                </span>
            </div>
        </div>

        <div class="portal-card">
            <h6 style="font-weight:700;color:#1a2340;margin-bottom:1rem;">Documents</h6>
            @if($application->resume_path)
            <a href="{{ asset('storage/' . $application->resume_path) }}" target="_blank"
               class="btn btn-outline-primary btn-sm w-100 mb-2" style="border-radius:8px;">
                <i class="fas fa-file-pdf me-2"></i> View Resume / CV
            </a>
            @endif
            @if($application->cover_letter_path)
            <a href="{{ asset('storage/' . $application->cover_letter_path) }}" target="_blank"
               class="btn btn-outline-secondary btn-sm w-100" style="border-radius:8px;">
                <i class="fas fa-file me-2"></i> View Cover Letter
            </a>
            @endif
        </div>

        <a href="{{ route('portal.pds.show') }}" class="btn btn-outline-primary w-100" style="border-radius:8px;">
            <i class="fas fa-id-card me-2"></i> View / Edit My PDS
        </a>

        @if($application->stage === 'applied')
        <div class="portal-card" style="background:#fef2f2;border-color:#fca5a5;margin-top:1rem;">
            <h6 style="font-weight:700;color:#991b1b;margin-bottom:.5rem;">
                <i class="fas fa-triangle-exclamation me-1"></i> Cancel Application
            </h6>
            <p style="font-size:.82rem;color:#7f1d1d;margin-bottom:.75rem;">
                You can cancel this application since it is still in the <strong>Applied</strong> stage.
                Once cancelled, it cannot be undone.
            </p>
            <form action="{{ route('portal.applications.cancel', $application->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to cancel this application? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm w-100" style="border-radius:8px;">
                    <i class="fas fa-xmark me-2"></i> Cancel This Application
                </button>
            </form>
        </div>
        @else
        <div style="background:#f8f9fc;border-radius:8px;padding:.75rem;margin-top:1rem;font-size:.8rem;color:#9ca3af;text-align:center;">
            <i class="fas fa-lock me-1"></i>
            Application cannot be cancelled in the <strong>{{ ucfirst($application->stage) }}</strong> stage.
        </div>
        @endif
    </div>
</div>
@endsection
