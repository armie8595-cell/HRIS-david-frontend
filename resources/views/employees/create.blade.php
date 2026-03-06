{{-- File: resources/views/employees/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Add Employee')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('employees.index') }}" class="back-link"><i class="fas fa-arrow-left me-1"></i>Directory</a>
        <h1 class="page-title">Add Employee</h1>
    </div>
</div>

<div class="hcm-card">
    <form action="{{ route('employees.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Employee ID <span class="text-danger">*</span></label>
                <input type="text" name="employee_id" class="form-control hcm-input @error('employee_id') is-invalid @enderror"
                       value="{{ old('employee_id') }}" required>
                @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">First Name <span class="text-danger">*</span></label>
                <input type="text" name="first_name" class="form-control hcm-input @error('first_name') is-invalid @enderror"
                       value="{{ old('first_name') }}" required>
                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                <input type="text" name="last_name" class="form-control hcm-input @error('last_name') is-invalid @enderror"
                       value="{{ old('last_name') }}" required>
                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control hcm-input @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control hcm-input" value="{{ old('phone') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select hcm-input">
                    <option value="">— Select —</option>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" {{ old('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Position</label>
                <select name="position_id" class="form-select hcm-input">
                    <option value="">— Select —</option>
                    @foreach($positions as $p)
                        <option value="{{ $p->id }}" {{ old('position_id') == $p->id ? 'selected' : '' }}>{{ $p->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select hcm-input" required>
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="on_leave">On Leave</option>
                    <option value="terminated">Terminated</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Role</label>
                <input type="text" name="role" class="form-control hcm-input" value="{{ old('role', 'Employee') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control hcm-input @error('password') is-invalid @enderror" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <hr class="my-4">
        <div class="d-flex gap-2">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-save me-1"></i>Save Employee</button>
            <a href="{{ route('employees.index') }}" class="hcm-btn hcm-btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
