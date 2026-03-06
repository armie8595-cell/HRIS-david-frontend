{{-- resources/views/employees/dependents.blade.php --}}
@extends('layouts.app')
@section('title', 'Dependents & Beneficiaries')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Dependents &amp; Beneficiaries</h1>
        <p class="page-subtitle">All declared dependents across employees</p>
    </div>
    <div class="page-header-right">
        <a href="{{ route('employees.index') }}" class="hcm-btn hcm-btn-ghost"><i class="fas fa-users me-1"></i>Directory</a>
    </div>
</div>

<div class="hcm-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control hcm-input" placeholder="Search dependent or employee…">
        </div>
        <div class="col-md-3">
            <select name="relationship" class="form-select hcm-input">
                <option value="">All Relationships</option>
                @foreach(['Spouse','Child','Parent','Sibling','Other'] as $r)
                    <option value="{{ $r }}" {{ request('relationship')==$r ? 'selected':'' }}>{{ $r }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-search me-1"></i>Filter</button>
            <a href="{{ route('employees.dependents.index') }}" class="hcm-btn hcm-btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Dependent Name</th>
                    <th>Relationship</th>
                    <th>Birthdate</th>
                    <th>Civil Status</th>
                    <th>Beneficiary</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($dependents as $dep)
            <tr>
                <td>
                    <a href="{{ route('employees.show', $dep->employee) }}" class="text-decoration-none fw-600">
                        {{ $dep->employee->full_name }}
                    </a>
                </td>
                <td class="fw-600">{{ $dep->name }}</td>
                <td><span class="hcm-badge hcm-badge-blue">{{ $dep->relationship }}</span></td>
                <td>
                    @if($dep->birthdate)
                        {{ \Carbon\Carbon::parse($dep->birthdate)->format('M d, Y') }}
                        <span class="text-muted" style="font-size:11px;">({{ \Carbon\Carbon::parse($dep->birthdate)->age }} yrs)</span>
                    @else
                        —
                    @endif
                </td>
                <td>{{ $dep->civil_status ?? '—' }}</td>
                <td>
                    @if($dep->is_beneficiary)
                        <span class="hcm-badge hcm-badge-green"><i class="fas fa-check me-1"></i>Yes</span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td class="text-end">
                    <a href="{{ route('employees.show', $dep->employee) }}#tab-dependents" class="hcm-btn hcm-btn-sm hcm-btn-ghost" title="View in 201 File">
                        <i class="fas fa-eye"></i>
                    </a>
                    <form action="{{ route('employees.dependents.destroy', $dep) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Remove this dependent?')">
                        @csrf @method('DELETE')
                        <button class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" title="Remove">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-5">
                    <i class="fas fa-people-roof fa-2x mb-2 d-block"></i>
                    No dependents recorded.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $dependents->links() }}</div>
</div>
@endsection
