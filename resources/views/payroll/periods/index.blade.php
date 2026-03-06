{{-- resources/views/payroll/periods/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Payroll Periods')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Payroll Periods</h1>
    </div>
    <div class="page-header-right">
        <a href="{{ route('payroll.periods.create') }}" class="hcm-btn hcm-btn-primary">
            <i class="fas fa-plus me-1"></i> New Period
        </a>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Period</th><th>Type</th><th>Start</th><th>End</th><th>Pay Date</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($periods as $period)
            <tr>
                <td class="fw-600">{{ $period->name }}</td>
                <td><span class="hcm-badge hcm-badge-blue">{{ ucfirst($period->type) }}</span></td>
                <td>{{ $period->start_date->format('M d, Y') }}</td>
                <td>{{ $period->end_date->format('M d, Y') }}</td>
                <td>{{ $period->pay_date ? $period->pay_date->format('M d, Y') : '—' }}</td>
                <td>
                    @php $cls = ['draft'=>'gray','processing'=>'gold','processed'=>'green','posted'=>'blue'][$period->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $cls }}">{{ ucfirst($period->status) }}</span>
                </td>
                <td class="text-end">
                    <a href="{{ route('payroll.periods.show', $period) }}" class="hcm-btn hcm-btn-sm hcm-btn-ghost">
                        <i class="fas fa-eye me-1"></i> View
                    </a>
                    @if($period->status === 'draft')
                    <form action="{{ route('payroll.periods.process', $period) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="hcm-btn hcm-btn-sm hcm-btn-primary"><i class="fas fa-cogs me-1"></i>Process</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No payroll periods created.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $periods->links() }}</div>
</div>
@endsection
