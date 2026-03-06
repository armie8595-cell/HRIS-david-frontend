<?php

// File: app/Http/Middleware/ApplicantAuthenticate.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicantAuthenticate
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::guard('applicant')->check()) {
            return redirect()->route('portal.login')
                ->with('error', 'Please log in to access the applicant portal.');
        }

        return $next($request);
    }
}
