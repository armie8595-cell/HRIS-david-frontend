{{-- File: resources/views/dashboard/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">
                Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }},
                <strong>{{ auth()->user()->first_name }}</strong> — {{ now()->format('l, F j, Y') }}
            </p>
        </div>
    </div>

    {{-- ==================== STATS ROW ==================== --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon-wrap stat-icon-blue">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ number_format($totalEmployees) }}</div>
                    <div class="stat-label">Total Employees</div>
                    <div class="stat-trend up"><i class="fas fa-arrow-up"></i> Active staff</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon-wrap stat-icon-gold">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ number_format($openJobPostings) }}</div>
                    <div class="stat-label">Open Job Postings</div>
                    <div class="stat-trend up"><i class="fas fa-arrow-up"></i> Active openings</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon-wrap stat-icon-orange">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ number_format($pendingApplicants) }}</div>
                    <div class="stat-label">Pending Applications</div>
                    <div class="stat-trend"><i class="fas fa-clock"></i> Need review</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon-wrap stat-icon-green">
                    <i class="fas fa-arrow-trend-up"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value">{{ number_format($promotionsThisYear) }}</div>
                    <div class="stat-label">Promotions This Year</div>
                    <div class="stat-trend up"><i class="fas fa-arrow-up"></i> {{ now()->year }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== SECTION ROW 1 ==================== --}}
    <div class="row g-3 mb-4">

        {{-- Recent Applications --}}
        <div class="col-xl-8">
            <div class="hcm-card">
                <div class="hcm-card-header">
                    <h5 class="hcm-card-title"><i class="fas fa-file-alt me-2 text-muted"></i>Recent Applications</h5>
                    <a href="{{ route('recruitment.applicants.index') }}" class="btn-hcm-outline btn-hcm-sm">View All</a>
                </div>
                <div class="hcm-card-body" style="padding:0;">
                    @if($recentApplications->isEmpty())
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <h5>No applications yet</h5>
                            <p>Applications will appear here once received.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="hcm-table">
                                <thead>
                                    <tr>
                                        <th>Applicant</th>
                                        <th>Position Applied</th>
                                        <th>Date Applied</th>
                                        <th>Stage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentApplications as $app)
                                    <tr>
                                        <td>
                                            <div style="font-weight:600;">{{ $app->full_name }}</div>
                                            <div style="font-size:12px; color:var(--hcm-muted);">{{ $app->email }}</div>
                                        </td>
                                        <td>{{ $app->jobPosting?->title ?? '—' }}</td>
                                        <td>{{ $app->applied_at ? $app->applied_at->format('M d, Y') : $app->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <span class="hcm-badge badge-{{ $app->stage_color }}">
                                                {{ ucfirst($app->stage) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Upcoming Interviews --}}
        <div class="col-xl-4">
            <div class="hcm-card h-100">
                <div class="hcm-card-header">
                    <h5 class="hcm-card-title"><i class="fas fa-calendar-check me-2 text-muted"></i>Upcoming Interviews</h5>
                    <a href="{{ route('selection.interviews.index') }}" class="btn-hcm-outline btn-hcm-sm">View All</a>
                </div>
                <div class="hcm-card-body" style="padding:0;">
                    @if($upcomingInterviews->isEmpty())
                        <div class="empty-state">
                            <i class="fas fa-calendar-xmark"></i>
                            <h5>No upcoming interviews</h5>
                        </div>
                    @else
                        @foreach($upcomingInterviews as $interview)
                        <div style="padding: 12px 18px; border-bottom: 1px solid var(--hcm-gray-200);">
                            <div style="font-weight:600; font-size:13.5px;">{{ $interview->applicant->full_name }}</div>
                            <div style="font-size:12px; color:var(--hcm-muted); margin-top:2px;">{{ $interview->jobPosting?->title ?? '—' }}</div>
                            <div style="margin-top:6px; display:flex; gap:8px; flex-wrap:wrap;">
                                <span class="hcm-badge badge-primary" style="font-size:11px;">
                                    <i class="fas fa-calendar me-1"></i>{{ $interview->scheduled_date->format('M d, Y') }}
                                </span>
                                <span class="hcm-badge badge-secondary" style="font-size:11px;">
                                    <i class="fas fa-clock me-1"></i>{{ $interview->scheduled_time }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== SECTION ROW 2 ==================== --}}
    <div class="row g-3 mb-4">

        {{-- Headcount by Department --}}
        <div class="col-xl-7">
            <div class="hcm-card">
                <div class="hcm-card-header">
                    <h5 class="hcm-card-title"><i class="fas fa-building me-2 text-muted"></i>Headcount by Department</h5>
                </div>
                <div class="hcm-card-body">
                    <canvas id="headcountChart" height="220"></canvas>
                </div>
            </div>
        </div>

        {{-- Hiring Pipeline --}}
        <div class="col-xl-5">
            <div class="hcm-card">
                <div class="hcm-card-header">
                    <h5 class="hcm-card-title"><i class="fas fa-filter me-2 text-muted"></i>Hiring Pipeline</h5>
                </div>
                <div class="hcm-card-body">
                    @php
                    $stageLabels = [
                        'applied'     => ['label' => 'Applied',     'icon' => 'fa-inbox',         'color' => 'secondary'],
                        'screening'   => ['label' => 'Screening',   'icon' => 'fa-search',        'color' => 'info'],
                        'shortlisted' => ['label' => 'Shortlisted', 'icon' => 'fa-list-check',    'color' => 'primary'],
                        'interview'   => ['label' => 'Interview',   'icon' => 'fa-comments',      'color' => 'warning'],
                        'assessment'  => ['label' => 'Assessment',  'icon' => 'fa-clipboard-list','color' => 'orange'],
                        'offer'       => ['label' => 'Offer Sent',  'icon' => 'fa-file-signature','color' => 'purple'],
                        'hired'       => ['label' => 'Hired',       'icon' => 'fa-user-check',    'color' => 'success'],
                    ];
                    @endphp
                    @foreach($stageLabels as $key => $info)
                    <div style="display:flex; align-items:center; justify-content:space-between; padding:9px 0; border-bottom:1px solid var(--hcm-gray-200);">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div style="width:30px; height:30px; background:rgba(21,101,192,0.07); border-radius:50%; display:flex; align-items:center; justify-content:center;">
                                <i class="fas {{ $info['icon'] }}" style="font-size:12px; color:var(--hcm-blue);"></i>
                            </div>
                            <span style="font-size:13.5px; font-weight:500;">{{ $info['label'] }}</span>
                        </div>
                        <span class="hcm-badge badge-{{ $info['color'] }}">{{ $pipeline[$key] ?? 0 }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== RECENT ACTIVITIES ==================== --}}
    <div class="row g-3">
        <div class="col-12">
            <div class="hcm-card">
                <div class="hcm-card-header">
                    <h5 class="hcm-card-title"><i class="fas fa-bolt me-2 text-muted"></i>Recent Hires</h5>
                    <a href="{{ route('recruitment.applicants.index') }}" class="btn-hcm-outline btn-hcm-sm">View All Applicants</a>
                </div>
                <div class="hcm-card-body" style="padding:16px 22px;">
                    @if($recentHires->isEmpty())
                        <div class="empty-state" style="padding:28px;">
                            <i class="fas fa-user-check"></i>
                            <p>No recent hires yet.</p>
                        </div>
                    @else
                        <div class="hcm-timeline">
                            @foreach($recentHires as $hire)
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <strong>{{ $hire->full_name }}</strong> was hired for
                                    <strong>{{ $hire->jobPosting?->title ?? 'a position' }}</strong>
                                    <div class="timeline-date">{{ $hire->updated_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Headcount Bar Chart
    const ctx = document.getElementById('headcountChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($departments->pluck('name')) !!},
            datasets: [{
                label: 'Employees',
                data: {!! json_encode($departments->pluck('employee_count')) !!},
                backgroundColor: 'rgba(21,101,192,0.75)',
                borderColor: 'rgba(21,101,192,1)',
                borderWidth: 1.5,
                borderRadius: 6,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.parsed.x + ' employees'
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: { font: { family: 'DM Sans', size: 12 } }
                },
                y: {
                    grid: { display: false },
                    ticks: { font: { family: 'DM Sans', size: 12 } }
                }
            }
        }
    });
});
</script>
@endpush
