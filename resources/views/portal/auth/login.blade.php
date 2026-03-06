{{-- File: resources/views/portal/auth/login.blade.php --}}
@extends('layouts.auth')

@section('title', 'Applicant Portal — Sign In')

@section('content')
<div class="auth-split">
    {{-- Left panel --}}
    <div class="auth-panel-left">
        <div class="auth-left-content">
            <div class="auth-logo">
                <div class="auth-logo-icon"><i class="fas fa-people-group"></i></div>
                <span class="auth-logo-name">i360 HCM</span>
            </div>
            <h2 class="auth-tagline">APPLICANT PORTAL</h2>
            <ul class="auth-features" style="list-style:none;padding:0;margin-top:2rem;">
                <li style="display:flex;gap:.75rem;align-items:flex-start;margin-bottom:1rem;color:#c1d0f5">
                    <i class="fas fa-briefcase" style="margin-top:3px;color:#7b9ef8"></i>
                    <span>Browse and apply for open positions online</span>
                </li>
                <li style="display:flex;gap:.75rem;align-items:flex-start;margin-bottom:1rem;color:#c1d0f5">
                    <i class="fas fa-id-card" style="margin-top:3px;color:#7b9ef8"></i>
                    <span>Complete your Personal Data Sheet (PDS)</span>
                </li>
                <li style="display:flex;gap:.75rem;align-items:flex-start;color:#c1d0f5">
                    <i class="fas fa-radar" style="margin-top:3px;color:#7b9ef8"></i>
                    <span>Track your application status in real time</span>
                </li>
            </ul>
        </div>
    </div>

    {{-- Right panel --}}
    <div class="auth-panel-right">
        <div style="width:100%;max-width:380px;">
            <h1 class="auth-form-title">Applicant Sign In</h1>
            <p class="auth-form-subtitle">Access your i360 HCM applicant account</p>

            <form action="{{ route('portal.login') }}" method="POST">
                @csrf

                <div class="auth-form-group">
                    <label class="hcm-label" for="email">Email Address</label>
                    <div class="auth-input-wrap">
                        <i class="fas fa-envelope auth-input-icon"></i>
                        <input type="email" id="email" name="email"
                            class="auth-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            value="{{ old('email') }}" placeholder="your@email.com" autofocus>
                    </div>
                    @error('email')<div class="hcm-input-error">{{ $message }}</div>@enderror
                </div>

                <div class="auth-form-group">
                    <label class="hcm-label" for="password">Password</label>
                    <div class="auth-input-wrap">
                        <i class="fas fa-lock auth-input-icon"></i>
                        <input type="password" id="password" name="password"
                            class="auth-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Your password">
                        <button type="button" class="auth-toggle-btn" title="Show/hide">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')<div class="hcm-input-error">{{ $message }}</div>@enderror
                </div>

                <div class="auth-check-row" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.2rem;">
                    <label style="display:flex;align-items:center;gap:.5rem;font-size:.87rem;cursor:pointer;">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2" style="border-radius:8px;">
                    <i class="fas fa-right-to-bracket me-2"></i> Sign In
                </button>
            </form>

            <p style="text-align:center;margin-top:1.5rem;font-size:.87rem;color:#718096;">
                Don't have an account?
                <a href="{{ route('portal.register') }}" style="color:#3b5bdb;font-weight:600;">Create one here</a>
            </p>
            <p style="text-align:center;margin-top:.5rem;font-size:.82rem;color:#718096;">
                Are you an HR staff?
                <a href="{{ route('login') }}" style="color:#3b5bdb;">HR System Login →</a>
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
