<!DOCTYPE html>
{{-- File: resources/views/layouts/portal.blade.php --}}
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Applicant Portal') — i360 HCM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/i360-hcm.css') }}">

    <style>
        body { background: #f4f6fb; font-family: 'DM Sans', sans-serif; }

        /* ---- NAV ---- */
        .portal-nav {
            background: #fff;
            border-bottom: 1px solid #e3e8f0;
            padding: 0 2rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 1px 8px rgba(0,0,0,.06);
        }
        .portal-brand {
            display: flex;
            align-items: center;
            gap: .6rem;
            text-decoration: none;
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 1.15rem;
            color: #1a2340;
        }
        .portal-brand-icon {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, #3b5bdb, #7048e8);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: .85rem;
        }
        .portal-nav-links { display: flex; align-items: center; gap: 1.5rem; }
        .portal-nav-link {
            color: #4a5568; font-size: .9rem; font-weight: 500;
            text-decoration: none; transition: color .2s;
        }
        .portal-nav-link:hover, .portal-nav-link.active { color: #3b5bdb; }
        .portal-nav-badge {
            background: #3b5bdb; color: #fff; font-size: .65rem;
            padding: 1px 6px; border-radius: 999px; margin-left: 4px;
        }
        .portal-user-menu { display: flex; align-items: center; gap: .8rem; }
        .portal-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, #3b5bdb, #7048e8);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: .8rem; font-weight: 600;
            cursor: pointer; text-decoration: none;
        }

        /* ---- PAGE ---- */
        .portal-wrap { max-width: 1200px; margin: 0 auto; padding: 2rem 1.5rem; }
        .portal-page-header { margin-bottom: 1.5rem; }
        .portal-page-header h1 {
            font-family: 'Sora', sans-serif; font-size: 1.5rem;
            font-weight: 700; color: #1a2340; margin: 0;
        }
        .portal-page-header p { color: #718096; font-size: .9rem; margin: .25rem 0 0; }

        /* ---- CARD ---- */
        .portal-card {
            background: #fff; border-radius: 12px;
            border: 1px solid #e3e8f0;
            box-shadow: 0 1px 6px rgba(0,0,0,.04);
            padding: 1.5rem;
        }

        /* ---- STAGE BADGE ---- */
        .stage-pill {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 10px; border-radius: 999px; font-size: .78rem; font-weight: 600;
        }
        .stage-applied    { background: #edf2ff; color: #3b5bdb; }
        .stage-screening  { background: #e0f5ff; color: #0ea5e9; }
        .stage-shortlisted{ background: #e0f7fa; color: #0097a7; }
        .stage-interview  { background: #fff8e1; color: #f59e0b; }
        .stage-assessment { background: #ede9fe; color: #7c3aed; }
        .stage-offer      { background: #f0fdf4; color: #16a34a; }
        .stage-hired      { background: #dcfce7; color: #15803d; }
        .stage-rejected   { background: #fef2f2; color: #dc2626; }

        /* ---- TIMELINE ---- */
        .stage-timeline { display: flex; gap: 0; overflow-x: auto; }
        .stage-step {
            flex: 1; text-align: center; position: relative;
            padding: .75rem .5rem .5rem;
        }
        .stage-step::before {
            content: ''; position: absolute; top: 19px; right: 0; left: 50%;
            height: 2px; background: #e3e8f0;
        }
        .stage-step:last-child::before { display: none; }
        .stage-step-dot {
            width: 28px; height: 28px; border-radius: 50%;
            background: #e3e8f0; color: #aaa;
            display: flex; align-items: center; justify-content: center;
            font-size: .7rem; margin: 0 auto .4rem; position: relative; z-index: 1;
        }
        .stage-step.done .stage-step-dot   { background: #22c55e; color: #fff; }
        .stage-step.active .stage-step-dot { background: #3b5bdb; color: #fff; box-shadow: 0 0 0 4px #c7d7fd; }
        .stage-step.rejected .stage-step-dot { background: #ef4444; color: #fff; }
        .stage-step-label { font-size: .7rem; font-weight: 600; color: #718096; white-space: nowrap; }
        .stage-step.done .stage-step-label   { color: #22c55e; }
        .stage-step.active .stage-step-label { color: #3b5bdb; }
        .stage-step.rejected .stage-step-label { color: #ef4444; }

        /* ---- FLASH ---- */
        .portal-flash { border-radius: 10px; padding: .8rem 1rem; font-size: .88rem; margin-bottom: 1.2rem; }

        @media (max-width: 768px) {
            .portal-nav-links { display: none; }
            .portal-wrap { padding: 1rem; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ===================== NAV ===================== --}}
<nav class="portal-nav">
    <a href="{{ route('portal.dashboard') }}" class="portal-brand">
        <span class="portal-brand-icon"><i class="fas fa-people-group"></i></span>
        i360 HCM <span style="font-weight:300;margin-left:4px;color:#718096">| Applicant Portal</span>
    </a>

    <div class="portal-nav-links">
        <a href="{{ route('portal.jobs.index') }}"
           class="portal-nav-link {{ request()->routeIs('portal.jobs.*') ? 'active' : '' }}">
            <i class="fas fa-briefcase me-1"></i> Job Openings
        </a>
        @auth('applicant')
        <a href="{{ route('portal.dashboard') }}"
           class="portal-nav-link {{ request()->routeIs('portal.dashboard') ? 'active' : '' }}">
            <i class="fas fa-gauge-high me-1"></i> Dashboard
        </a>
        <a href="{{ route('portal.applications.index') }}"
           class="portal-nav-link {{ request()->routeIs('portal.applications.*') ? 'active' : '' }}">
            <i class="fas fa-file-lines me-1"></i> My Applications
        </a>
        <a href="{{ route('portal.pds.show') }}"
           class="portal-nav-link {{ request()->routeIs('portal.pds.*') ? 'active' : '' }}">
            <i class="fas fa-id-card me-1"></i> My PDS
        </a>
        @endauth
    </div>

    <div class="portal-user-menu">
        @auth('applicant')
        <div class="dropdown">
            <a class="portal-avatar dropdown-toggle" data-bs-toggle="dropdown" style="text-decoration:none;">
                {{ strtoupper(substr(auth('applicant')->user()->first_name, 0, 1)) }}{{ strtoupper(substr(auth('applicant')->user()->last_name, 0, 1)) }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><span class="dropdown-item-text fw-semibold">{{ auth('applicant')->user()->full_name }}</span></li>
                <li><span class="dropdown-item-text text-muted small">{{ auth('applicant')->user()->email }}</span></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('portal.profile.show') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                <li>
                    <a href="{{ route('portal.logout') }}" class="dropdown-item text-danger">
                        <i class="fas fa-right-from-bracket me-2"></i> Sign Out
                    </a>
                </li>
            </ul>
        </div>
        @else
        <a href="{{ route('portal.login') }}" class="btn btn-sm btn-outline-primary px-3">Sign In</a>
        <a href="{{ route('portal.register') }}" class="btn btn-sm btn-primary px-3">Register</a>
        @endauth
    </div>
</nav>

{{-- ===================== CONTENT ===================== --}}
<div class="portal-wrap">

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="portal-flash alert alert-success">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="portal-flash alert alert-danger">
            <i class="fas fa-circle-exclamation me-2"></i>{{ session('error') }}
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
