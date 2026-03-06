<?php

// File: app/Http/Controllers/Recruitment/ExamAssessmentController.php

namespace App\Http\Controllers\Recruitment;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\ExamAssessment;
use App\Models\JobPosting;
use Illuminate\Http\Request;

class ExamAssessmentController extends Controller
{
    public function index(Request $request)
    {
        $query = ExamAssessment::with(['applicant.jobPosting']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('applicant', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('title', 'like', "%{$search}%");
        }

        if ($request->filled('result')) {
            $query->where('result', $request->result);
        }

        if ($request->filled('applicant_id')) {
            $query->where('applicant_id', $request->applicant_id);
        }

        $assessments = $query->latest()->paginate(24)->withQueryString();
        $applicants  = Applicant::orderByRaw("CONCAT(first_name,' ',last_name)")->get();

        return view('recruitment.exam-assessment.index', compact('assessments', 'applicants'));
    }

    public function create()
    {
        $applicants = Applicant::orderByRaw("CONCAT(first_name,' ',last_name)")->get();
        return view('recruitment.exam-assessment.create', compact('applicants'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'applicant_id'    => 'required|exists:applicants,id',
            'title'           => 'required|string|max:255',
            'exam_date'       => 'nullable|date',
            'score'           => 'nullable|numeric|min:0',
            'max_score'       => 'required|numeric|min:1',
            'result'          => 'required|in:pending,passed,failed',
            'administered_by' => 'nullable|string|max:255',
            'notes'           => 'nullable|string',
        ]);

        ExamAssessment::create($data);

        return redirect()->route('recruitment.exam-assessments.index')
                         ->with('success', 'Exam/Assessment record added successfully.');
    }

    public function show(ExamAssessment $examAssessment)
    {
        $examAssessment->load('applicant.jobPosting');
        return view('recruitment.exam-assessment.show', compact('examAssessment'));
    }

    public function edit(ExamAssessment $examAssessment)
    {
        $applicants = Applicant::orderByRaw("CONCAT(first_name,' ',last_name)")->get();
        return view('recruitment.exam-assessment.edit', compact('examAssessment', 'applicants'));
    }

    public function update(Request $request, ExamAssessment $examAssessment)
    {
        $data = $request->validate([
            'applicant_id'    => 'required|exists:applicants,id',
            'title'           => 'required|string|max:255',
            'exam_date'       => 'nullable|date',
            'score'           => 'nullable|numeric|min:0',
            'max_score'       => 'required|numeric|min:1',
            'result'          => 'required|in:pending,passed,failed',
            'administered_by' => 'nullable|string|max:255',
            'notes'           => 'nullable|string',
        ]);

        $examAssessment->update($data);

        return redirect()->route('recruitment.exam-assessments.index')
                         ->with('success', 'Exam/Assessment record updated successfully.');
    }

    public function destroy(ExamAssessment $examAssessment)
    {
        $examAssessment->delete();

        return redirect()->route('recruitment.exam-assessments.index')
                         ->with('success', 'Exam/Assessment record deleted.');
    }
}
