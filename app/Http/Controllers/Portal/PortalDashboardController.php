<?php

// File: app/Http/Controllers/Portal/PortalDashboardController.php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use Illuminate\Support\Facades\Auth;

class PortalDashboardController extends Controller
{
    public function index()
    {
        $account = Auth::guard('applicant')->user();

        $applications = $account->applicants()->with('jobPosting')->latest('applied_at')->get();
        $openJobs     = JobPosting::where('status', 'open')
            ->where(function ($q) { $q->whereNull('deadline')->orWhere('deadline', '>=', today()); })
            ->count();
        $pds          = $account->pds;

        return view('portal.dashboard', compact('account', 'applications', 'openJobs', 'pds'));
    }
}
