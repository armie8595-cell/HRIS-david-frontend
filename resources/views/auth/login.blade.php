{{-- File: resources/views/auth/login.blade.php --}}
@extends('layouts.auth')

@section('title', 'Sign In')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
<style>
    .auth-body {
        display: block;
        background: transparent;
        overflow: hidden;
    }
    @media (max-height: 700px), (max-width: 960px) {
        .auth-body { overflow: auto; }
    }

    /* ── Login Loading Overlay ── */
    #login-loading-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(10, 31, 68, 0.75);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 18px;
    }
    #login-loading-overlay.active {
        display: flex;
    }
    .login-spinner {
        width: 52px;
        height: 52px;
        border: 4px solid rgba(255,255,255,0.2);
        border-top-color: #ff2802;
        border-radius: 50%;
        animation: loginSpin 0.75s linear infinite;
    }
    @keyframes loginSpin {
        to { transform: rotate(360deg); }
    }
    .login-loading-text {
        color: #fff;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.95rem;
        letter-spacing: 0.04em;
        opacity: 0.9;
    }
    .btn-login.loading {
        opacity: 0.7;
        pointer-events: none;
        cursor: not-allowed;
    }

    /* ── Remember me / Forgot password row ── */
    .login-meta-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.82rem;
    }
    .login-remember {
        display: flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        user-select: none;
        color: #444;
    }
    .login-remember input[type="checkbox"] {
        width: 15px;
        height: 15px;
        accent-color: #0a1f44;
        cursor: pointer;
        flex-shrink: 0;
    }
    .login-forgot {
        color: #0a1f44;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s;
    }
    .login-forgot:hover {
        color: #0a1e44;
        text-decoration: underline;
    }
</style>
@endpush

@section('content')

{{-- ── Login Loading Overlay ── --}}
<div id="login-loading-overlay" role="status" aria-live="polite">
    <div class="login-spinner"></div>
    <span class="login-loading-text">Signing in, please wait&hellip;</span>
</div>

<div class="bg-layer"></div>
<div class="bg-radial"></div>

<div class="login-container">

    {{-- ── Hero Left Panel ── --}}
    <div class="hero">

        <div class="republic-emblem">
            <div class="emblem-img">
                <img src="{{ asset('assets/dpwh-logo.png') }}" alt="Agency Logo">
            </div>
            <div class="emblem-text">
                <span class="republic">Republic of the Philippines</span>
                <span class="agency">Department of Public Works and Highways</span>
            </div>
        </div>

        <h1 class="hero-title">
            Human Capital
            <span class="acc">Management System</span>
        </h1>

        <p class="hero-desc">A unified digital platform for managing the complete employee lifecycle across all offices nationwide.</p>

        <div class="stats-row">
            <div class="stat-item">
                <span class="stat-number">16+</span>
                <span class="stat-label">Regions</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number">180+</span>
                <span class="stat-label">District Offices</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number">19,999+</span>
                <span class="stat-label">Personnels</span>
            </div>
        </div>

    </div>

    {{-- ── Login Right Panel ── --}}
    <div class="login-panel">
        <div class="login-panel-bg"></div>

        <div class="login-header">
            <h2>Welcome Back</h2>
            <p>Sign in to access your account</p>
        </div>

        <form method="POST" action="{{ route('login') }}" id="login-form">
            @csrf

            {{-- Account ID --}}
            <div class="login-form-group">
                <label class="login-label" for="employee-id">Account ID</label>
                <div class="login-input-wrapper">
                    <span class="login-input-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <input
                        class="login-input @error('email') is-invalid @enderror"
                        type="text"
                        id="employee-id"
                        name="email"
                        placeholder="DPWH-2026-00001"
                        autocomplete="username"
                        value="{{ old('email') }}"
                        autofocus
                    >
                </div>
            </div>

            {{-- Password --}}
            <div class="login-form-group">
                <label class="login-label" for="password">Password</label>
                <div class="login-input-wrapper">
                    <span class="login-input-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input
                        class="login-input @error('password') is-invalid @enderror"
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                    >
                    <button class="login-toggle-pw" type="button" id="togglePassword">
                        <svg id="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Remember me & Forgot password --}}
            <div class="login-meta-row">
                <label class="login-remember">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    Remember me
                </label>
                @if (Route::has('password.request'))
                    <a class="login-forgot" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>

            <button class="btn-login" type="submit">Login</button>

            {{-- Error alert --}}
            @if ($errors->any())
                <div class="login-alert">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="security-note">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                <p>This is a government system. Unauthorized access is prohibited and subject to penalties under Republic Act No. 10175.</p>
            </div>

        </form>

        <div class="login-footer">
            <div class="login-footer-logo">
                <img src="{{ asset('assets/i360HCM.svg') }}" alt="i360 HCM">
            </div>
            <p>&copy; {{ date('Y') }} i360 HCM</p>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
// Show loading overlay on form submit
document.getElementById('login-form').addEventListener('submit', function () {
    const overlay = document.getElementById('login-loading-overlay');
    const btn     = this.querySelector('.btn-login');
    overlay.classList.add('active');
    btn.classList.add('loading');
    btn.textContent = 'Signing in…';
});

document.getElementById('togglePassword').addEventListener('click', function () {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = `
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
            <line x1="1" y1="1" x2="23" y2="23"/>`;
    } else {
        input.type = 'password';
        icon.innerHTML = `
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
            <circle cx="12" cy="12" r="3"/>`;
    }
});
</script>
@endpush
