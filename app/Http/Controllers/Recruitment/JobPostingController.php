<?php

// File: app/Http/Controllers/Recruitment/JobPostingController.php

namespace App\Http\Controllers\Recruitment;

use App\Http\Controllers\Controller;
use App\Http\Requests\JobPostingRequest;
use App\Models\Department;
use App\Models\JobPosting;
use App\Models\Position;
use Illuminate\Http\Request;

class JobPostingController extends Controller
{
    public function index(Request $request)
    {
        $query = JobPosting::with(['department', 'position', 'postedBy'])
            ->withCount('applicants');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        $jobPostings = $query->latest()->paginate(15)->withQueryString();
        $departments = Department::active()->orderBy('name')->get();

        return view('recruitment.job-postings.index', compact('jobPostings', 'departments'));
    }

    public function create()
    {
        $departments = Department::active()->orderBy('name')->get();
        $positions   = Position::orderBy('title')->get();
        return view('recruitment.job-postings.create', compact('departments', 'positions'));
    }

    public function store(JobPostingRequest $request)
    {
        $data = $request->validated();
        $data['posted_by'] = auth()->id();
        JobPosting::create($data);
        return redirect()->route('recruitment.job-postings.index')
            ->with('success', 'Job posting created successfully.');
    }

    public function show(JobPosting $jobPosting)
    {
        $jobPosting->load(['department', 'position', 'postedBy', 'applicants']);
        return view('recruitment.job-postings.show', compact('jobPosting'));
    }

    public function edit(JobPosting $jobPosting)
    {
        $departments = Department::active()->orderBy('name')->get();
        $positions   = Position::orderBy('title')->get();
        return view('recruitment.job-postings.edit', compact('jobPosting', 'departments', 'positions'));
    }

    public function update(JobPostingRequest $request, JobPosting $jobPosting)
    {
        $jobPosting->update($request->validated());
        return redirect()->route('recruitment.job-postings.show', $jobPosting)
            ->with('success', 'Job posting updated successfully.');
    }

    public function destroy(JobPosting $jobPosting)
    {
        if ($jobPosting->applicants()->count() > 0) {
            return back()->with('error', 'Cannot delete a job posting that has applicants.');
        }
        $jobPosting->delete();
        return redirect()->route('recruitment.job-postings.index')
            ->with('success', 'Job posting deleted.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:draft,open,closed,on-hold']);
        $jp = JobPosting::findOrFail($id);
        $jp->update(['status' => $request->status]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $jp->status]);
        }
        return back()->with('success', 'Job posting status updated.');
    }

    /**
     * AJAX — return positions filtered by department_id.
     */
    public function positionsByDept(Request $request)
    {
        $positions = Position::where('department_id', $request->department_id)
            ->orderBy('title')
            ->get(['id', 'title', 'level', 'description', 'requirements']);

        return response()->json($positions);
    }

    /**
     * AJAX — return a single position's template data.
     */
    public function positionTemplate($id)
    {
        $position = Position::findOrFail($id);
        return response()->json([
            'title'        => $position->title,
            'level'        => $position->level,
            'description'  => $position->description,
            'requirements' => $position->requirements,
        ]);
    }
}
