@extends('layouts.app')

@section('title', 'Create Department')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Create Department</h1>
        <p class="hcm-page-subtitle">Add a new organizational department</p>
    </div>
    <a href="{{ route('organization.departments.index') }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('organization.departments.store') }}">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Department Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control hcm-input @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="e.g. Human Resources">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Code</label>
                        <input type="text" name="code" class="form-control hcm-input @error('code') is-invalid @enderror"
                               value="{{ old('code') }}" placeholder="e.g. HR">
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Manager</label>
                        <select name="manager_id" class="form-select hcm-input @error('manager_id') is-invalid @enderror">
                            <option value="">— No Manager —</option>
                            @foreach($managers as $mgr)
                                <option value="{{ $mgr->id }}" {{ old('manager_id') == $mgr->id ? 'selected' : '' }}>
                                    {{ $mgr->full_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('manager_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" rows="4" class="form-control hcm-input @error('description') is-invalid @enderror"
                                  placeholder="Brief description of this department...">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="hcm-card p-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-hcm-primary">
                        <i class="fas fa-save me-1"></i> Create Department
                    </button>
                    <a href="{{ route('organization.departments.index') }}" class="btn btn-hcm-outline">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
