<?php

// File: app/Http/Middleware/ApplicantGuest.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicantGuest
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('applicant')->check()) {
            return redirect()->route('portal.dashboard');
        }

        return $next($request);
    }
}
