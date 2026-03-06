<?php

// File: app/Http/Controllers/Portal/PortalJobController.php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalJobController extends Controller
{
    /**
     * Public job board — no login required.
     */
    public function index(Request $request)
    {
        $query = JobPosting::with(['department', 'position'])
            ->where('status', 'open')
            ->where(function ($q) {
                $q->whereNull('deadline')->orWhere('deadline', '>=', today());
            });

        // Filter by department
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        // Keyword search
        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        // Employment type filter
        if ($request->filled('type')) {
            $query->where('employment_type', $request->type);
        }

        $jobs        = $query->latest()->paginate(12)->withQueryString();
        $departments = Department::orderBy('name')->get();

        return view('portal.jobs.index', compact('jobs', 'departments'));
    }

    /**
     * Show single job posting detail.
     */
    public function show($id)
    {
        $job = JobPosting::with(['department', 'position'])
            ->where('status', 'open')
            ->findOrFail($id);

        // Check if current portal user already applied
        $alreadyApplied = false;
        if (Auth::guard('applicant')->check()) {
            $alreadyApplied = Auth::guard('applicant')->user()
                ->applicants()
                ->where('job_posting_id', $id)
                ->exists();
        }

        return view('portal.jobs.show', compact('job', 'alreadyApplied'));
    }
}
