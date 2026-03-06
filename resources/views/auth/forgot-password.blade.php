{{-- File: resources/views/auth/forgot-password.blade.php --}}
@extends('layouts.auth')

@section('title', 'Forgot Password')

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

    /* ── Forgot Password Panel ── */
    .fp-icon {
        width: 58px;
        height: 58px;
        background: rgba(10, 31, 68, 0.08);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        color: #0a1f44;
    }
    .fp-header h2 {
        font-family: 'Libre Baskerville', serif;
        font-size: 1.75rem;
        font-weight: 700;
        color: #0a1f44;
        margin: 0 0 6px;
    }
    .fp-header p {
        font-size: 0.88rem;
        color: #666;
        margin: 0 0 24px;
        line-height: 1.55;
    }

    /* Success banner */
    .fp-success {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: #edfbf3;
        border: 1px solid #6fcf97;
        border-radius: 8px;
        padding: 12px 14px;
        margin-bottom: 20px;
        font-size: 0.85rem;
        color: #1a6638;
        line-height: 1.5;
        font-family: 'DM Sans', sans-serif;
    }
    .fp-success svg { flex-shrink: 0; margin-top: 1px; }

    /* Back link */
    .fp-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 18px;
        font-size: 0.83rem;
        font-family: 'DM Sans', sans-serif;
        font-weight: 600;
        color: #0a1f44;
        text-decoration: none;
        transition: color 0.2s;
    }
    .fp-back:hover { color: #ff2802; }

    /* Send button loading state */
    .btn-login.loading {
        opacity: 0.7;
        pointer-events: none;
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')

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

    {{-- ── Forgot Password Right Panel ── --}}
    <div class="login-panel">
        <div class="login-panel-bg"></div>

        <div class="fp-header">
            <div class="fp-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 9.9-1"/>
                </svg>
            </div>
            <h2>Reset Password</h2>
            <p>Enter your registered email address and we'll send you a link to reset your password.</p>
        </div>

        {{-- Success message --}}
        @if(session('success'))
            <div class="fp-success">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" id="fp-form">
            @csrf

            {{-- Email --}}
            <div class="login-form-group">
                <label class="login-label" for="email">Email Address</label>
                <div class="login-input-wrapper">
                    <span class="login-input-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <input
                        class="login-input @error('email') is-invalid @enderror"
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your registered email"
                        autocomplete="email"
                        value="{{ old('email') }}"
                        autofocus
                    >
                </div>
            </div>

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

            <button class="btn-login" type="submit" id="fp-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:6px; vertical-align:-2px;">
                    <line x1="22" y1="2" x2="11" y2="13"/>
                    <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                </svg>
                Send Reset Link
            </button>

        </form>

        <a href="{{ route('login') }}" class="fp-back">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"/>
                <polyline points="12 19 5 12 12 5"/>
            </svg>
            Back to Sign In
        </a>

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
document.getElementById('fp-form').addEventListener('submit', function () {
    const btn = document.getElementById('fp-btn');
    btn.classList.add('loading');
    btn.innerHTML = `
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round"
             style="margin-right:6px; vertical-align:-2px; animation: loginSpin 0.75s linear infinite; display:inline-block;">
            <path d="M12 2a10 10 0 0 1 10 10" />
            <circle cx="12" cy="12" r="10" stroke-opacity="0.2"/>
        </svg>
        Sending&hellip;`;
});
</script>
@endpush
