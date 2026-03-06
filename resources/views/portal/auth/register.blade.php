{{-- File: resources/views/portal/auth/register.blade.php --}}
@extends('layouts.auth')

@section('title', 'Applicant Portal — Register')

@section('content')
<div class="auth-split">
    {{-- Left panel --}}
    <div class="auth-panel-left">
        <div class="auth-left-content">
            <div class="auth-logo">
                <div class="auth-logo-icon"><i class="fas fa-people-group"></i></div>
                <span class="auth-logo-name">i360 HCM</span>
            </div>
            <h2 class="auth-tagline">CREATE YOUR APPLICANT ACCOUNT</h2>
        </div>
    </div>

    {{-- Right panel --}}
    <div class="auth-panel-right">
        <div style="width:100%;max-width:420px;">
            <h1 class="auth-form-title">Create Account</h1>
            <p class="auth-form-subtitle">Register to start applying for positions</p>

            <form action="{{ route('portal.register') }}" method="POST">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div class="auth-form-group">
                        <label class="hcm-label" for="first_name">First Name</label>
                        <div class="auth-input-wrap">
                            <i class="fas fa-user auth-input-icon"></i>
                            <input type="text" id="first_name" name="first_name"
                                class="auth-input {{ $errors->has('first_name') ? 'is-invalid' : '' }}"
                                value="{{ old('first_name') }}" placeholder="Juan" autofocus>
                        </div>
                        @error('first_name')<div class="hcm-input-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="auth-form-group">
                        <label class="hcm-label" for="last_name">Last Name</label>
                        <div class="auth-input-wrap">
                            <i class="fas fa-user auth-input-icon"></i>
                            <input type="text" id="last_name" name="last_name"
                                class="auth-input {{ $errors->has('last_name') ? 'is-invalid' : '' }}"
                                value="{{ old('last_name') }}" placeholder="Dela Cruz">
                        </div>
                        @error('last_name')<div class="hcm-input-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="auth-form-group">
                    <label class="hcm-label" for="email">Email Address</label>
                    <div class="auth-input-wrap">
                        <i class="fas fa-envelope auth-input-icon"></i>
                        <input type="email" id="email" name="email"
                            class="auth-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            value="{{ old('email') }}" placeholder="juan@email.com">
                    </div>
                    @error('email')<div class="hcm-input-error">{{ $message }}</div>@enderror
                </div>

                <div class="auth-form-group">
                    <label class="hcm-label" for="phone">Mobile Number <span style="color:#aaa;font-weight:400;">(optional)</span></label>
                    <div class="auth-input-wrap">
                        <i class="fas fa-phone auth-input-icon"></i>
                        <input type="text" id="phone" name="phone"
                            class="auth-input"
                            value="{{ old('phone') }}" placeholder="09XX XXX XXXX">
                    </div>
                </div>

                <div class="auth-form-group">
                    <label class="hcm-label" for="password">Password</label>
                    <div class="auth-input-wrap">
                        <i class="fas fa-lock auth-input-icon"></i>
                        <input type="password" id="password" name="password"
                            class="auth-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Minimum 8 characters">
                        <button type="button" class="auth-toggle-btn" title="Show/hide">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')<div class="hcm-input-error">{{ $message }}</div>@enderror
                </div>

                <div class="auth-form-group">
                    <label class="hcm-label" for="password_confirmation">Confirm Password</label>
                    <div class="auth-input-wrap">
                        <i class="fas fa-lock auth-input-icon"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="auth-input" placeholder="Re-enter password">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2" style="border-radius:8px;margin-top:.5rem;">
                    <i class="fas fa-user-plus me-2"></i> Create Account
                </button>
            </form>

            <p style="text-align:center;margin-top:1.5rem;font-size:.87rem;color:#718096;">
                Already have an account?
                <a href="{{ route('portal.login') }}" style="color:#3b5bdb;font-weight:600;">Sign in here</a>
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelector('.auth-toggle-btn')?.addEventListener('click', function() {
    const input = document.getElementById('password');
    const icon  = this.querySelector('i');
    if (input.type === 'password') { input.type = 'text'; icon.classList.replace('fa-eye','fa-eye-slash'); }
    else { input.type = 'password'; icon.classList.replace('fa-eye-slash','fa-eye'); }
});
</script>
@endpush
