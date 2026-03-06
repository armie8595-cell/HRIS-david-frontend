{{-- resources/views/payroll/periods/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Payroll Records')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('payroll.periods.index') }}" class="back-link"><i class="fas fa-arrow-left me-1"></i>Payroll Periods</a>
        <h1 class="page-title">{{ $period->name }}</h1>
        <p class="page-subtitle">{{ $period->start_date->format('M d') }} – {{ $period->end_date->format('M d, Y') }}</p>
    </div>
    <div class="page-header-right">
        @php $cls = ['draft'=>'gold','processing'=>'gold','processed'=>'green','posted'=>'blue'][$period->status] ?? 'gray'; @endphp
        <span class="hcm-badge hcm-badge-{{ $cls }} me-2">{{ ucfirst($period->status) }}</span>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr>
                    <th>Employee</th><th>Basic Pay</th><th>Allowances</th><th>Overtime</th>
                    <th>Tax</th><th>SSS</th><th>PhilHealth</th><th>Pag-IBIG</th><th>Net Pay</th>
                    <th class="text-end">Payslip</th>
                </tr>
            </thead>
            <tbody>
            @forelse($records as $rec)
            <tr>
                <td class="fw-600">{{ $rec->employee->full_name }}</td>
                <td>₱ {{ number_format($rec->basic_pay, 2) }}</td>
                <td>₱ {{ number_format($rec->allowances ?? 0, 2) }}</td>
                <td>₱ {{ number_format($rec->overtime_pay ?? 0, 2) }}</td>
                <td class="text-danger">₱ {{ number_format($rec->withholding_tax ?? 0, 2) }}</td>
                <td class="text-danger">₱ {{ number_format($rec->sss_contribution ?? 0, 2) }}</td>
                <td class="text-danger">₱ {{ number_format($rec->philhealth_contribution ?? 0, 2) }}</td>
                <td class="text-danger">₱ {{ number_format($rec->pagibig_contribution ?? 0, 2) }}</td>
                <td class="fw-700 text-success">₱ {{ number_format($rec->net_pay, 2) }}</td>
                <td class="text-end">
                    <a href="{{ route('payroll.payslip', $rec) }}" class="hcm-btn hcm-btn-sm hcm-btn-ghost" target="_blank">
                        <i class="fas fa-file-alt"></i>
                    </a>
                </td>
            </tr>
            @empty
            <tr><td colspan="10" class="text-center text-muted py-4">No payroll records. Process this period first.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $records->links() }}</div>
</div>
@endsection
