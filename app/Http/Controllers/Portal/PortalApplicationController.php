<?php

// File: app/Http/Controllers/Portal/PortalApplicationController.php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PortalApplicationController extends Controller
{
    private function applicant(): \App\Models\ApplicantAccount
    {
        return Auth::guard('applicant')->user();
    }

    /**
     * My Applications dashboard — show all submitted applications.
     */
    public function index()
    {
        $applications = $this->applicant()
            ->applicants()
            ->with('jobPosting.department')
            ->latest('applied_at')
            ->get();

        return view('portal.applications.index', compact('applications'));
    }

    /**
     * Show the application form for a specific job.
     */
    public function create($jobId)
    {
        $job = JobPosting::where('status', 'open')->findOrFail($jobId);

        // Prevent duplicate applications
        $exists = $this->applicant()
            ->applicants()
            ->where('job_posting_id', $jobId)
            ->exists();

        if ($exists) {
            return redirect()->route('portal.jobs.show', $jobId)
                ->with('error', 'You have already applied for this position.');
        }

        // --- PDS gate ---
        $pds     = $this->applicant()->pds;
        $missing = $pds ? $pds->missingRequiredFields() : array_values(\App\Models\ApplicantPds::$requiredFields);

        if (!empty($missing)) {
            return redirect()->route('portal.pds.show')
                ->with('pds_required', true)
                ->with('pds_missing', $missing)
                ->with('apply_after', $jobId);
        }

        return view('portal.applications.create', compact('job', 'pds'));
    }

    /**
     * Store the new application.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'job_posting_id'    => 'required|exists:job_postings,id',
            'first_name'        => 'required|string|max:100',
            'last_name'         => 'required|string|max:100',
            'email'             => 'required|email|max:191',
            'phone'             => 'nullable|string|max:20',
            'address'           => 'nullable|string',
            'date_of_birth'     => 'nullable|date',
            'gender'            => 'nullable|in:male,female,other',
            'civil_status'      => 'nullable|in:single,married,widowed,separated',
            'highest_education' => 'nullable|string|max:191',
            'years_of_experience' => 'nullable|integer|min:0',
            'resume'            => 'required|file|mimes:pdf,doc,docx|max:5120',
            'cover_letter'      => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $job = JobPosting::where('status', 'open')->findOrFail($data['job_posting_id']);

        // --- PDS gate (second line of defence) ---
        $pds     = $this->applicant()->pds;
        $missing = $pds ? $pds->missingRequiredFields() : array_values(\App\Models\ApplicantPds::$requiredFields);
        if (!empty($missing)) {
            return redirect()->route('portal.pds.show')
                ->with('pds_required', true)
                ->with('pds_missing', $missing);
        }

        // Prevent duplicate
        $exists = $this->applicant()
            ->applicants()
            ->where('job_posting_id', $job->id)
            ->exists();

        if ($exists) {
            return redirect()->route('portal.jobs.show', $job->id)
                ->with('error', 'You have already applied for this position.');
        }

        // Store resume
        $resumePath = $request->file('resume')
            ->store('resumes', 'public');

        $coverPath = $request->hasFile('cover_letter')
            ? $request->file('cover_letter')->store('cover_letters', 'public')
            : null;

        // Create applicant record
        $applicant = Applicant::create([
            'applicant_account_id' => $this->applicant()->id,
            'job_posting_id'       => $job->id,
            'first_name'           => $data['first_name'],
            'last_name'            => $data['last_name'],
            'email'                => $data['email'],
            'phone'                => $data['phone'] ?? null,
            'address'              => $data['address'] ?? null,
            'date_of_birth'        => $data['date_of_birth'] ?? null,
            'gender'               => $data['gender'] ?? null,
            'civil_status'         => $data['civil_status'] ?? null,
            'highest_education'    => $data['highest_education'] ?? null,
            'years_of_experience'  => $data['years_of_experience'] ?? 0,
            'resume_path'          => $resumePath,
            'cover_letter_path'    => $coverPath,
            'source'               => 'job-portal',
            'stage'                => 'applied',
            'applied_at'           => now(),
        ]);

        return redirect()->route('portal.applications.index')
            ->with('success', "Application submitted for {$job->title}! We'll be in touch.");
    }

    /**
     * Show a single application's detail & status timeline.
     */
    public function show($id)
    {
        $application = $this->applicant()
            ->applicants()
            ->with('jobPosting.department')
            ->findOrFail($id);

        return view('portal.applications.show', compact('application'));
    }

    /**
     * Cancel an application — only allowed when stage is 'applied'.
     */
    public function cancel($id)
    {
        $application = $this->applicant()
            ->applicants()
            ->findOrFail($id);

        if ($application->stage !== 'applied') {
            return back()->with('error', 'This application can no longer be cancelled because it is already in the "' . ucfirst($application->stage) . '" stage.');
        }

        $application->delete();

        return redirect()->route('portal.applications.index')
            ->with('success', 'Your application has been cancelled successfully.');
    }
}
