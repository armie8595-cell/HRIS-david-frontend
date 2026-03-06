<?php

// File: app/Http/Controllers/Selection/InterviewController.php

namespace App\Http\Controllers\Selection;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Interview;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Http\Request;

class InterviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Interview::with(['applicant.jobPosting', 'jobPosting']);

        if ($request->filled('type')) {
            $query->where('interview_type', $request->type);
        }
        if ($request->filled('result')) {
            $query->where('result', $request->result);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('scheduled_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('scheduled_date', '<=', $request->date_to);
        }

        $interviews = $query->orderBy('scheduled_date')->paginate(15)->appends(request()->query());

        return view('selection.interviews.index', compact('interviews'));
    }

    public function create(Request $request)
    {
        $applicants  = Applicant::with('jobPosting')->orderBy('first_name')->get();
        $jobPostings = JobPosting::open()->orderBy('title')->get();
        $interviewers = User::active()->orderBy('first_name')->get();
        $selected    = $request->get('applicant_id');
        return view('selection.interviews.create', compact('applicants', 'jobPostings', 'interviewers', 'selected'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'applicant_id'      => 'required|exists:applicants,id',
            'job_posting_id'    => 'required|exists:job_postings,id',
            'type'              => 'required|in:initial,panel,technical,hr,final',
            'scheduled_date'    => 'required|date',
            'scheduled_time'    => 'required',
            'interview_mode'    => 'nullable|in:face-to-face,online,phone',
            'location'          => 'nullable|string|max:255',
            'duration_minutes'  => 'nullable|integer|min:15',
            'interviewer_ids'   => 'nullable|array',
            'interviewer_ids.*' => 'exists:users,id',
            'notes'             => 'nullable|string',
        ]);

        Interview::create([
            'applicant_id'     => $request->applicant_id,
            'job_posting_id'   => $request->job_posting_id,
            'interview_type'   => $request->type,
            'interview_mode'   => $request->interview_mode ?? 'face-to-face',
            'scheduled_date'   => $request->scheduled_date,
            'scheduled_time'   => $request->scheduled_time,
            'duration_minutes' => $request->duration_minutes ?? 60,
            'location_or_link' => $request->location,
            'interviewer_ids'  => $request->interviewer_ids,
            'notes'            => $request->notes,
            'status'           => 'scheduled',
            'result'           => 'pending',
        ]);

        return redirect()->route('selection.interviews.index')
            ->with('success', 'Interview scheduled successfully.');
    }

    public function show(Interview $interview)
    {
        $interview->load(['applicant.jobPosting', 'jobPosting']);
        return view('selection.interviews.show', compact('interview'));
    }

    public function edit(Interview $interview)
    {
        $applicants   = Applicant::with('jobPosting')->orderBy('first_name')->get();
        $jobPostings  = JobPosting::orderBy('title')->get();
        $interviewers = User::active()->orderBy('first_name')->get();
        return view('selection.interviews.edit', compact('interview', 'applicants', 'jobPostings', 'interviewers'));
    }

    public function update(Request $request, Interview $interview)
    {
        $request->validate([
            'applicant_id'      => 'required|exists:applicants,id',
            'job_posting_id'    => 'required|exists:job_postings,id',
            'type'              => 'required|in:initial,panel,technical,hr,final',
            'scheduled_date'    => 'required|date',
            'scheduled_time'    => 'required',
            'interview_mode'    => 'nullable|in:face-to-face,online,phone',
            'location'          => 'nullable|string|max:255',
            'duration_minutes'  => 'nullable|integer|min:15',
            'interviewer_ids'   => 'nullable|array',
            'interviewer_ids.*' => 'exists:users,id',
            'notes'             => 'nullable|string',
            'result'            => 'nullable|in:passed,failed,pending',
            'feedback'          => 'nullable|string',
        ]);

        $interview->update([
            'applicant_id'     => $request->applicant_id,
            'job_posting_id'   => $request->job_posting_id,
            'interview_type'   => $request->type,
            'interview_mode'   => $request->interview_mode ?? $interview->interview_mode,
            'scheduled_date'   => $request->scheduled_date,
            'scheduled_time'   => $request->scheduled_time,
            'duration_minutes' => $request->duration_minutes ?? $interview->duration_minutes,
            'location_or_link' => $request->location,
            'interviewer_ids'  => $request->interviewer_ids,
            'notes'            => $request->notes,
            'result'           => $request->result ?? $interview->result,
            'interviewer_notes'=> $request->feedback,
        ]);

        return redirect()->route('selection.interviews.show', $interview)
            ->with('success', 'Interview updated successfully.');
    }

    public function destroy(Interview $interview)
    {
        $interview->delete();
        return redirect()->route('selection.interviews.index')
            ->with('success', 'Interview deleted.');
    }

    public function recordResult(Request $request, $id)
    {
        $interview = Interview::findOrFail($id);
        $request->validate([
            'result'   => 'required|in:passed,failed,pending',
            'feedback' => 'nullable|string',
            'rating'   => 'nullable|integer|min:1|max:5',
        ]);
        $interview->update([
            'result'            => $request->result,
            'interviewer_notes' => $request->feedback,
            'rating'            => $request->rating,
            'status'            => 'completed',
        ]);
        return back()->with('success', 'Interview result recorded.');
    }

    public function cancel(Request $request, $id)
    {
        $interview = Interview::findOrFail($id);
        $interview->update(['status' => 'cancelled']);
        return back()->with('success', 'Interview cancelled.');
    }
}
