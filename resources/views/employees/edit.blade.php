{{-- File: resources/views/employees/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit — ' . $employee->full_name)

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('employees.show', $employee) }}" class="back-link"><i class="fas fa-arrow-left me-1"></i>201 File</a>
        <h1 class="page-title">Edit — {{ $employee->full_name }}</h1>
    </div>
</div>

<div class="hcm-card">
    <form action="{{ route('employees.update', $employee) }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Employee ID <span class="text-danger">*</span></label>
                <input type="text" name="employee_id" class="form-control hcm-input @error('employee_id') is-invalid @enderror"
                       value="{{ old('employee_id', $employee->employee_id) }}" required>
                @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">First Name <span class="text-danger">*</span></label>
                <input type="text" name="first_name" class="form-control hcm-input"
                       value="{{ old('first_name', $employee->first_name) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                <input type="text" name="last_name" class="form-control hcm-input"
                       value="{{ old('last_name', $employee->last_name) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control hcm-input"
                       value="{{ old('email', $employee->email) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control hcm-input" value="{{ old('phone', $employee->phone) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select hcm-input">
                    <option value="">— None —</option>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" {{ old('department_id', $employee->department_id) == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Position</label>
                <select name="position_id" class="form-select hcm-input">
                    <option value="">— None —</option>
                    @foreach($positions as $p)
                        <option value="{{ $p->id }}" {{ old('position_id', $employee->position_id) == $p->id ? 'selected' : '' }}>{{ $p->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select hcm-input" required>
                    @foreach(['active','inactive','on_leave','terminated'] as $s)
                        <option value="{{ $s }}" {{ old('status', $employee->status) == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Role</label>
                <input type="text" name="role" class="form-control hcm-input" value="{{ old('role', $employee->role) }}">
            </div>
        </div>
        <hr class="my-4">
        <div class="d-flex gap-2">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-save me-1"></i>Update</button>
            <a href="{{ route('employees.show', $employee) }}" class="hcm-btn hcm-btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
