{{-- resources/views/employees/contracts.blade.php --}}
@extends('layouts.app')
@section('title', 'Employee Contracts')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Employee Contracts</h1>
        <p class="page-subtitle">All employment contracts</p>
    </div>
    <div class="page-header-right">
        <a href="{{ route('employees.index') }}" class="hcm-btn hcm-btn-ghost"><i class="fas fa-users me-1"></i>Directory</a>
    </div>
</div>

<div class="hcm-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control hcm-input" placeholder="Search employee…">
        </div>
        <div class="col-md-3">
            <select name="contract_type" class="form-select hcm-input">
                <option value="">All Contract Types</option>
                @foreach(['Regular','Probationary','Project-Based','Seasonal','Part-Time','Fixed-Term','Job Order','Consultant'] as $t)
                    <option value="{{ $t }}" {{ request('contract_type')==$t ? 'selected':'' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select hcm-input">
                <option value="">All Status</option>
                <option value="active"     {{ request('status')=='active'     ? 'selected':'' }}>Active</option>
                <option value="expired"    {{ request('status')=='expired'    ? 'selected':'' }}>Expired</option>
                <option value="terminated" {{ request('status')=='terminated' ? 'selected':'' }}>Terminated</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-search me-1"></i>Filter</button>
            <a href="{{ route('employees.contracts.index') }}" class="hcm-btn hcm-btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Contract Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Duration</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($contracts as $contract)
            <tr>
                <td>
                    <a href="{{ route('employees.show', $contract->employee) }}" class="text-decoration-none fw-600">
                        {{ $contract->employee->full_name }}
                    </a>
                    <div class="text-muted" style="font-size:11px;">{{ $contract->employee->employee_id }}</div>
                </td>
                <td><span class="hcm-badge hcm-badge-blue">{{ $contract->contract_type }}</span></td>
                <td>{{ \Carbon\Carbon::parse($contract->start_date)->format('M d, Y') }}</td>
                <td>
                    @if($contract->end_date)
                        @php $end = \Carbon\Carbon::parse($contract->end_date); @endphp
                        <span class="{{ $end->isPast() && $contract->status === 'active' ? 'text-danger fw-600' : '' }}">{{ $end->format('M d, Y') }}</span>
                    @else
                        <span class="hcm-badge hcm-badge-green">Open-ended</span>
                    @endif
                </td>
                <td class="text-muted" style="font-size:12px;">
                    @if($contract->end_date)
                        {{ \Carbon\Carbon::parse($contract->start_date)->diffInMonths($contract->end_date) }} months
                    @else
                        —
                    @endif
                </td>
                <td>
                    @php $cls = ['active'=>'green','expired'=>'gray','terminated'=>'red'][$contract->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $cls }}">{{ ucfirst($contract->status) }}</span>
                </td>
                <td class="text-end">
                    <a href="{{ route('employees.show', $contract->employee) }}#tab-contracts" class="hcm-btn hcm-btn-sm hcm-btn-ghost" title="View in 201 File">
                        <i class="fas fa-eye"></i>
                    </a>
                    @if($contract->file_path)
                    <a href="{{ Storage::url($contract->file_path) }}" target="_blank" class="hcm-btn hcm-btn-sm hcm-btn-ghost" title="Download Contract">
                        <i class="fas fa-download"></i>
                    </a>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-5">
                    <i class="fas fa-file-contract fa-2x mb-2 d-block"></i>
                    No contracts found.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $contracts->links() }}</div>
</div>
@endsection
