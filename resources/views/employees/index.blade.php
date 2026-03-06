{{-- File: resources/views/employees/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Employee Directory')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Employee Directory</h1>
        <p class="page-subtitle">{{ $employees->total() }} employee{{ $employees->total() != 1 ? 's' : '' }} found</p>
    </div>
    <div class="page-header-right">
        <a href="{{ route('employees.create') }}" class="hcm-btn hcm-btn-primary">
            <i class="fas fa-user-plus me-1"></i> Add Employee
        </a>
    </div>
</div>

{{-- Filters --}}
<div class="hcm-card mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control hcm-input"
                   placeholder="Search name, ID, email…" value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="department_id" class="form-select hcm-input">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                        {{ $dept->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select hcm-input">
                <option value="">All Status</option>
                <option value="active"     {{ request('status') == 'active'     ? 'selected' : '' }}>Active</option>
                <option value="inactive"   {{ request('status') == 'inactive'   ? 'selected' : '' }}>Inactive</option>
                <option value="on_leave"   {{ request('status') == 'on_leave'   ? 'selected' : '' }}>On Leave</option>
                <option value="terminated" {{ request('status') == 'terminated' ? 'selected' : '' }}>Terminated</option>
            </select>
        </div>
        <div class="col-md-auto">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-search me-1"></i>Search</button>
            <a href="{{ route('employees.index') }}" class="hcm-btn hcm-btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>ID</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $emp->profile_photo_url }}" class="rounded-circle" width="36" height="36" alt="">
                            <div>
                                <div class="fw-600">{{ $emp->full_name }}</div>
                                <div class="text-muted" style="font-size:12px;">{{ $emp->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="hcm-badge hcm-badge-blue">{{ $emp->employee_id }}</span></td>
                    <td>{{ $emp->department->name ?? '—' }}</td>
                    <td>{{ $emp->position->title ?? '—' }}</td>
                    <td>
                        @php
                            $statusMap = ['active'=>'green','inactive'=>'gray','on_leave'=>'gold','terminated'=>'red'];
                            $cls = $statusMap[$emp->status] ?? 'gray';
                        @endphp
                        <span class="hcm-badge hcm-badge-{{ $cls }}">{{ ucfirst(str_replace('_',' ',$emp->status)) }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('employees.show', $emp) }}" class="hcm-btn hcm-btn-sm hcm-btn-ghost" title="View 201 File">
                            <i class="fas fa-id-card"></i>
                        </a>
                        <a href="{{ route('employees.edit', $emp) }}" class="hcm-btn hcm-btn-sm hcm-btn-ghost" title="Edit">
                            <i class="fas fa-pen"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">
                        <i class="fas fa-users fa-2x mb-2 d-block"></i>No employees found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $employees->links() }}</div>
</div>
@endsection
