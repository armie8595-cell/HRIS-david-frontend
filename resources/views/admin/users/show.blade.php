@extends('layouts.app')

@section('title', $user->full_name)

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">{{ $user->full_name }}</h1>
        <p class="hcm-page-subtitle">
            @foreach($user->roles as $role)
                <span class="hcm-badge badge-info me-1">{{ ucfirst($role->name) }}</span>
            @endforeach
            <span class="hcm-badge {{ $user->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                {{ ucfirst($user->status) }}
            </span>
        </p>
    </div>
    <div class="d-flex gap-2">
        @can('edit users')
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-hcm-primary">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
        @endcan
        <a href="{{ route('admin.users.index') }}" class="btn btn-hcm-outline">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="row g-4">
    <div class="col-lg-4">
        <div class="hcm-card p-4 text-center mb-4">
            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                 style="width:80px;height:80px;background:linear-gradient(135deg,#1565C0,#0D1B2A);color:#fff;font-size:28px;font-weight:700">
                {{ strtoupper(substr($user->first_name,0,1).substr($user->last_name,0,1)) }}
            </div>
            <h5 class="fw-bold">{{ $user->full_name }}</h5>
            <p class="text-muted small mb-0">{{ $user->email }}</p>
            @if($user->phone)
                <p class="text-muted small">{{ $user->phone }}</p>
            @endif
        </div>

        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-3" style="color:#1565C0">Details</h6>
            <dl class="row mb-0">
                <dt class="col-5 text-muted small">Department</dt>
                <dd class="col-7">{{ $user->department->name ?? '—' }}</dd>
                <dt class="col-5 text-muted small">Position</dt>
                <dd class="col-7">{{ $user->position->title ?? '—' }}</dd>
                <dt class="col-5 text-muted small">Status</dt>
                <dd class="col-7">
                    <span class="hcm-badge {{ $user->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                        {{ ucfirst($user->status) }}
                    </span>
                </dd>
                <dt class="col-5 text-muted small">Joined</dt>
                <dd class="col-7 small">{{ $user->created_at->format('M d, Y') }}</dd>
                <dt class="col-5 text-muted small">Last Login</dt>
                <dd class="col-7 small">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : '—' }}</dd>
            </dl>
        </div>
    </div>

    <div class="col-lg-8">
        @can('edit users')
        <div class="hcm-card p-4 mb-4">
            <h6 class="fw-bold mb-3" style="color:#1565C0">Reset Password</h6>
            <form method="POST" action="{{ route('admin.users.reset-password', $user) }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="password" name="password" class="form-control hcm-input @error('password') is-invalid @enderror"
                               placeholder="New password (min. 8 chars)">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <input type="password" name="password_confirmation" class="form-control hcm-input"
                               placeholder="Confirm new password">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-hcm-outline">
                            <i class="fas fa-key me-1"></i> Reset Password
                        </button>
                    </div>
                </div>
            </form>
        </div>
        @endcan

        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-3" style="color:#1565C0">Permissions Overview</h6>
            @if($user->getAllPermissions()->isEmpty())
                <p class="text-muted text-center py-3">No permissions assigned.</p>
            @else
                <div class="d-flex flex-wrap gap-2">
                    @foreach($user->getAllPermissions() as $perm)
                        <span class="badge" style="background:#F5F7FA;color:#0D1B2A;font-size:12px">{{ $perm->name }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
