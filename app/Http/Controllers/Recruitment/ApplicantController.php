<?php

// File: app/Http/Controllers/Recruitment/ApplicantController.php

namespace App\Http\Controllers\Recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplicantRequest;
use App\Models\Applicant;
use App\Models\ApplicantPds;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicantController extends Controller
{
    public function index(Request $request)
    {
        $query = Applicant::with(['jobPosting.department']);

        if ($request->filled('job_posting_id')) {
            $query->where('job_posting_id', $request->job_posting_id);
        }
        if ($request->filled('stage')) {
            $query->where('stage', $request->stage);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->search . '%')
                  ->orWhere('last_name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $applicants  = $query->latest()->paginate(24)->withQueryString();
        $jobPostings = JobPosting::orderBy('title')->get();

        $stages = ['applied', 'screening', 'exam', 'interview', 'job-offer', 'hired', 'rejected'];

        // For Kanban view — group by stage
        $kanbanGroups = [];
        if ($request->get('view') === 'kanban') {
            $allApplicants = Applicant::with(['jobPosting'])->get();
            foreach ($stages as $stage) {
                $kanbanGroups[$stage] = $allApplicants->where('stage', $stage)->values();
            }
        }

        return view('recruitment.applicants.index', compact('applicants', 'jobPostings', 'stages', 'kanbanGroups'));
    }

    public function create(Request $request)
    {
        $jobPostings = JobPosting::open()->orderBy('title')->get();
        $selected    = $request->get('job_posting_id');
        return view('recruitment.applicants.create', compact('jobPostings', 'selected'));
    }

    public function store(ApplicantRequest $request)
    {
        $data = $request->validated();
        $data['stage'] = $data['stage'] ?? 'applied';

        if ($request->hasFile('resume_path')) {
            $data['resume_path'] = $request->file('resume_path')->store('resumes', 'public');
        }

        Applicant::create($data);
        return redirect()->route('recruitment.applicants.index')
            ->with('success', 'Applicant added successfully.');
    }

    public function show(Applicant $applicant)
    {
        $applicant->load(['jobPosting.department', 'interviews', 'offerLetters']);
        return view('recruitment.applicants.show', compact('applicant'));
    }

    public function pds(Applicant $applicant)
    {
        // Load the portal account linked to this applicant record, then its PDS
        $applicant->load(['portalAccount.pds']);
        $pds = optional($applicant->portalAccount)->pds ?? new ApplicantPds();

        return view('recruitment.applicants.pds', compact('applicant', 'pds'));
    }

    public function edit(Applicant $applicant)
    {
        $jobPostings = JobPosting::orderBy('title')->get();
        return view('recruitment.applicants.edit', compact('applicant', 'jobPostings'));
    }

    public function update(ApplicantRequest $request, Applicant $applicant)
    {
        $data = $request->validated();

        if ($request->hasFile('resume_path')) {
            if ($applicant->resume_path) {
                Storage::disk('public')->delete($applicant->resume_path);
            }
            $data['resume_path'] = $request->file('resume_path')->store('resumes', 'public');
        } else {
            unset($data['resume_path']);
        }

        $applicant->update($data);
        return redirect()->route('recruitment.applicants.show', $applicant)
            ->with('success', 'Applicant updated successfully.');
    }

    public function destroy(Applicant $applicant)
    {
        if ($applicant->resume_path) {
            Storage::disk('public')->delete($applicant->resume_path);
        }
        $applicant->delete();
        return redirect()->route('recruitment.applicants.index')
            ->with('success', 'Applicant deleted.');
    }

    public function updateStage(Request $request, $id)
    {
        $applicant = \App\Models\Applicant::findOrFail($id);
        $request->validate([
            'stage' => 'required|in:applied,screening,exam,interview,job-offer,hired,rejected',
        ]);
        $applicant->update(['stage' => $request->stage]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'stage' => $applicant->stage]);
        }
        return back()->with('success', 'Applicant stage updated.');
    }
}
