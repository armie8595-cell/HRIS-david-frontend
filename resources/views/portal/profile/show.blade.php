{{-- File: resources/views/portal/profile/show.blade.php --}}
@extends('layouts.portal')

@section('title', 'My Profile')

@section('content')
<div class="portal-page-header">
    <h1><i class="fas fa-user me-2" style="color:#3b5bdb;"></i>My Profile</h1>
    <p>Manage your account information and security settings.</p>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
    {{-- Account Info --}}
    <div class="portal-card">
        <h6 style="font-weight:700;color:#1a2340;margin-bottom:1.2rem;">Account Information</h6>
        <form action="{{ route('portal.profile.update') }}" method="POST">
            @csrf @method('PUT')

            <div style="margin-bottom:1rem;">
                <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">First Name</label>
                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                    value="{{ old('first_name', $account->first_name) }}" style="border-radius:8px;" required>
                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:1rem;">
                <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Last Name</label>
                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                    value="{{ old('last_name', $account->last_name) }}" style="border-radius:8px;" required>
                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:1rem;">
                <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Email Address</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $account->email) }}" style="border-radius:8px;" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:1.5rem;">
                <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Mobile Number</label>
                <input type="text" name="phone" class="form-control"
                    value="{{ old('phone', $account->phone) }}" placeholder="09XX XXX XXXX" style="border-radius:8px;">
            </div>

            <button type="submit" class="btn btn-primary" style="border-radius:8px;">
                <i class="fas fa-save me-2"></i> Save Changes
            </button>
        </form>
    </div>

    {{-- Change Password --}}
    <div style="display:flex;flex-direction:column;gap:1rem;">
        <div class="portal-card">
            <h6 style="font-weight:700;color:#1a2340;margin-bottom:1.2rem;">Change Password</h6>
            <form action="{{ route('portal.profile.password') }}" method="POST">
                @csrf

                <div style="margin-bottom:1rem;">
                    <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Current Password</label>
                    <input type="password" name="current_password"
                        class="form-control @error('current_password') is-invalid @enderror"
                        style="border-radius:8px;" placeholder="Current password">
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div style="margin-bottom:1rem;">
                    <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">New Password</label>
                    <input type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        style="border-radius:8px;" placeholder="Minimum 8 characters">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div style="margin-bottom:1.5rem;">
                    <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151;display:block;margin-bottom:.3rem;">Confirm New Password</label>
                    <input type="password" name="password_confirmation"
                        class="form-control" style="border-radius:8px;" placeholder="Re-enter new password">
                </div>

                <button type="submit" class="btn btn-outline-primary" style="border-radius:8px;">
                    <i class="fas fa-lock me-2"></i> Update Password
                </button>
            </form>
        </div>

        <div class="portal-card">
            <h6 style="font-weight:700;color:#1a2340;margin-bottom:.5rem;">Account Details</h6>
            <div style="font-size:.85rem;color:#718096;">
                <p style="margin:0 0 .25rem;"><strong style="color:#374151;">Member since:</strong> {{ $account->created_at->format('F d, Y') }}</p>
                <p style="margin:0;"><strong style="color:#374151;">Total Applications:</strong> {{ $account->applicants()->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
