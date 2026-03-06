{{-- resources/views/attendance/dtr/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Daily Time Record')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Daily Time Record (DTR)</h1>
    </div>
</div>

<div class="hcm-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small">Employee</label>
            <select name="user_id" class="form-select hcm-input">
                <option value="">— Select Employee —</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('user_id') == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Month</label>
            <select name="month" class="form-select hcm-input">
                @for($m=1;$m<=12;$m++)
                    <option value="{{ $m }}" {{ request('month', now()->month) == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                @endfor
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Year</label>
            <input type="number" name="year" value="{{ request('year', now()->year) }}" class="form-control hcm-input">
        </div>
        <div class="col-auto" style="padding-top:1.5rem">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-search me-1"></i>View DTR</button>
        </div>
    </form>
</div>

@if(isset($employee))
<div class="hcm-card">
    <div class="d-flex justify-content-between mb-3">
        <div>
            <strong>{{ $employee->full_name }}</strong> &nbsp;|&nbsp; {{ request('month') ? date('F', mktime(0,0,0,request('month'),1)) : '' }} {{ request('year') }}
        </div>
        <div class="text-muted" style="font-size:13px;">
            Present: <strong>{{ $summary['present'] ?? 0 }}</strong> &nbsp;|&nbsp;
            Late: <strong class="text-warning">{{ $summary['late'] ?? 0 }}</strong> &nbsp;|&nbsp;
            Absent: <strong class="text-danger">{{ $summary['absent'] ?? 0 }}</strong>
        </div>
    </div>
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Date</th><th>Day</th><th>AM In</th><th>AM Out</th><th>PM In</th><th>PM Out</th><th>Total Hrs</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse($dtr as $row)
            <tr>
                <td>{{ $row->date->format('M d, Y') }}</td>
                <td>{{ $row->date->format('D') }}</td>
                <td>{{ $row->time_in   ? \Carbon\Carbon::parse($row->time_in)->format('h:i A')  : '—' }}</td>
                <td>—</td>
                <td>—</td>
                <td>{{ $row->time_out  ? \Carbon\Carbon::parse($row->time_out)->format('h:i A') : '—' }}</td>
                <td>{{ $row->hours_worked ?? '—' }}</td>
                <td>
                    @php $st = ['present'=>'green','absent'=>'red','late'=>'gold','half_day'=>'blue'][$row->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $st }}">{{ ucwords(str_replace('_',' ',$row->status)) }}</span>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center text-muted py-4">No records for selected period.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
