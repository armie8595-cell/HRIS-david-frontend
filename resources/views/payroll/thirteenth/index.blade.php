{{-- resources/views/payroll/thirteenth/index.blade.php --}}
@extends('layouts.app')
@section('title', '13th Month Pay')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">13th Month Pay Computation</h1>
    </div>
    <div class="page-header-right">
        <form method="GET" class="d-flex gap-2">
            <select name="year" class="form-select hcm-input">
                @for($y = now()->year; $y >= now()->year - 4; $y--)
                    <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="hcm-btn hcm-btn-primary">Compute</button>
        </form>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Employee</th><th>Total Basic Pay Earned</th><th>Months</th><th>13th Month Amount</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse($computations as $comp)
            <tr>
                <td class="fw-600">{{ $comp->employee_name }}</td>
                <td>₱ {{ number_format($comp->total_basic, 2) }}</td>
                <td>{{ $comp->months_worked }}</td>
                <td class="fw-700 text-success">₱ {{ number_format($comp->thirteenth_month, 2) }}</td>
                <td><span class="hcm-badge hcm-badge-{{ $comp->released ? 'green' : 'gray' }}">{{ $comp->released ? 'Released' : 'Pending' }}</span></td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No data for selected year.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
