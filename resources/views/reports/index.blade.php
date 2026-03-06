@extends('layouts.app')

@section('title', 'Reports & Analytics')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Reports & Analytics</h1>
        <p class="hcm-page-subtitle">HR metrics for {{ $year }}</p>
    </div>
    <form method="GET" class="d-flex gap-2 align-items-center">
        <select name="year" class="form-select hcm-input" style="width:120px" onchange="this.form.submit()">
            @foreach($years as $y)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
    </form>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    @php
    $kpis = [
        ['label' => 'Total Employees',        'value' => number_format($stats['total_employees']),         'icon' => 'fa-users',          'color' => '#1565C0'],
        ['label' => 'Open Positions',          'value' => number_format($stats['open_positions']),          'icon' => 'fa-briefcase',      'color' => '#F4A900'],
        ['label' => 'Applications YTD',        'value' => number_format($stats['applications_ytd']),        'icon' => 'fa-file-alt',       'color' => '#10B981'],
        ['label' => 'New Hires YTD',           'value' => number_format($stats['new_hires_ytd']),           'icon' => 'fa-user-plus',      'color' => '#6366F1'],
        ['label' => 'Promotions YTD',          'value' => number_format($stats['promotions_ytd']),          'icon' => 'fa-trophy',         'color' => '#EC4899'],
        ['label' => 'Offer Acceptance Rate',   'value' => $stats['offer_acceptance_rate'] . '%',            'icon' => 'fa-handshake',      'color' => '#0EA5E9'],
    ];
    @endphp
    @foreach($kpis as $kpi)
    <div class="col-6 col-md-4 col-xl-2">
        <div class="hcm-card p-3 text-center h-100">
            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                 style="width:44px;height:44px;background:{{ $kpi['color'] }}22">
                <i class="fas {{ $kpi['icon'] }}" style="color:{{ $kpi['color'] }}"></i>
            </div>
            <div class="fw-bold fs-4" style="color:{{ $kpi['color'] }}">{{ $kpi['value'] }}</div>
            <div class="text-muted" style="font-size:11px">{{ $kpi['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4 mb-4">
    <!-- Monthly New Hires -->
    <div class="col-lg-6">
        <div class="hcm-card p-4 h-100">
            <h6 class="fw-bold mb-3" style="color:#1565C0">Monthly New Hires ({{ $year }})</h6>
            <canvas id="hiresChart" height="220"></canvas>
        </div>
    </div>

    <!-- Promotions by Month -->
    <div class="col-lg-6">
        <div class="hcm-card p-4 h-100">
            <h6 class="fw-bold mb-3" style="color:#1565C0">Promotions Approved ({{ $year }})</h6>
            <canvas id="promotionsChart" height="220"></canvas>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Headcount by Department -->
    <div class="col-lg-6">
        <div class="hcm-card p-4 h-100">
            <h6 class="fw-bold mb-3" style="color:#1565C0">Headcount by Department</h6>
            @if($headcountByDept->isEmpty())
                <p class="text-muted text-center py-4">No department data.</p>
            @else
                <canvas id="headcountChart" height="260"></canvas>
            @endif
        </div>
    </div>

    <!-- Applicant Pipeline -->
    <div class="col-lg-6">
        <div class="hcm-card p-4 h-100">
            <h6 class="fw-bold mb-3" style="color:#1565C0">Applicant Pipeline ({{ $year }})</h6>
            @php
            $stageOrder = ['applied','screening','interview','offer','hired','rejected'];
            $stageColors = ['applied'=>'#1565C0','screening'=>'#F4A900','interview'=>'#10B981','offer'=>'#6366F1','hired'=>'#0D1B2A','rejected'=>'#EF4444'];
            @endphp
            <div class="d-flex flex-column gap-2">
                @foreach($stageOrder as $stage)
                @php $count = $pipeline[$stage] ?? 0; $total = array_sum($pipeline) ?: 1; @endphp
                <div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold">{{ ucfirst($stage) }}</span>
                        <span>{{ $count }}</span>
                    </div>
                    <div class="progress" style="height:10px;border-radius:6px">
                        <div class="progress-bar" role="progressbar"
                             style="width:{{ round($count/$total*100) }}%;background:{{ $stageColors[$stage] ?? '#6B7280' }};border-radius:6px">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const hiresData   = @json($hiresChartData);
const promoData   = @json($promotionsChartData);
const deptLabels  = @json($headcountByDept->pluck('name'));
const deptCounts  = @json($headcountByDept->pluck('employees_count'));

// Hires Chart
new Chart(document.getElementById('hiresChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{ label: 'New Hires', data: hiresData, backgroundColor: '#1565C0', borderRadius: 4 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

// Promotions Chart
new Chart(document.getElementById('promotionsChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Promotions', data: promoData,
            borderColor: '#F4A900', backgroundColor: '#F4A90022',
            borderWidth: 2, fill: true, tension: 0.4, pointRadius: 4
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

// Headcount Doughnut
if (document.getElementById('headcountChart')) {
    new Chart(document.getElementById('headcountChart'), {
        type: 'doughnut',
        data: {
            labels: deptLabels,
            datasets: [{
                data: deptCounts,
                backgroundColor: ['#1565C0','#F4A900','#10B981','#6366F1','#EC4899','#0EA5E9','#EF4444','#0D1B2A'],
                borderWidth: 2, borderColor: '#fff'
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'right' } } }
    });
}
</script>
@endpush
