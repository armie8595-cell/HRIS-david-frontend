@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">My Profile</h1>
        <p class="hcm-page-subtitle">Manage your account information</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <!-- Sidebar -->
    <div class="col-lg-3">
        <div class="hcm-card p-4 text-center mb-4">
            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                 style="width:80px;height:80px;background:linear-gradient(135deg,#1565C0,#0D1B2A);color:#fff;font-size:28px;font-weight:700">
                {{ strtoupper(substr($user->first_name,0,1).substr($user->last_name,0,1)) }}
            </div>
            <h5 class="fw-bold mb-0">{{ $user->full_name }}</h5>
            <p class="text-muted small">{{ $user->email }}</p>
            @foreach($user->roles as $role)
                <span class="hcm-badge badge-info">{{ ucfirst($role->name) }}</span>
            @endforeach
        </div>

        <div class="hcm-card p-4">
            <dl class="row mb-0">
                <dt class="col-6 text-muted small">Department</dt>
                <dd class="col-6 small fw-semibold">{{ $user->department->name ?? '—' }}</dd>
                <dt class="col-6 text-muted small">Position</dt>
                <dd class="col-6 small fw-semibold">{{ $user->position->title ?? '—' }}</dd>
                <dt class="col-6 text-muted small">Status</dt>
                <dd class="col-6 small">
                    <span class="hcm-badge {{ $user->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                        {{ ucfirst($user->status) }}
                    </span>
                </dd>
                <dt class="col-6 text-muted small">Member Since</dt>
                <dd class="col-6 small">{{ $user->created_at->format('M Y') }}</dd>
            </dl>
        </div>
    </div>

    <!-- Main content -->
    <div class="col-lg-9">
        <!-- Profile Update -->
        <div class="hcm-card p-4 mb-4">
            <h6 class="fw-bold mb-3" style="color:#1565C0"><i class="fas fa-user me-2"></i>Personal Information</h6>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                        <input type="text" name="first_name" class="form-control hcm-input @error('first_name') is-invalid @enderror"
                               value="{{ old('first_name', $user->first_name) }}">
                        @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                        <input type="text" name="last_name" class="form-control hcm-input @error('last_name') is-invalid @enderror"
                               value="{{ old('last_name', $user->last_name) }}">
                        @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control hcm-input @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone" class="form-control hcm-input @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $user->phone) }}">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-hcm-primary">
                            <i class="fas fa-save me-1"></i> Update Profile
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Change Password -->
        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-3" style="color:#1565C0"><i class="fas fa-lock me-2"></i>Change Password</h6>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Current Password <span class="text-danger">*</span></label>
                        <input type="password" name="current_password"
                               class="form-control hcm-input @error('current_password') is-invalid @enderror">
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">New Password <span class="text-danger">*</span></label>
                        <input type="password" name="password"
                               class="form-control hcm-input @error('password') is-invalid @enderror"
                               placeholder="Min. 8 characters, upper + number">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Confirm New Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control hcm-input">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-hcm-outline">
                            <i class="fas fa-key me-1"></i> Change Password
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
