<?php

// File: app/Http/Controllers/Hiring/OnboardingController.php

namespace App\Http\Controllers\Hiring;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Department;
use App\Models\NewHire;
use App\Models\NewHireDocument;
use App\Models\OnboardingChecklist;
use App\Models\Position;
use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function index(Request $request)
    {
        $query = NewHire::with(['user', 'department', 'position', 'applicant']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $newHires    = $query->latest()->paginate(12)->appends(request()->query());
        $departments = Department::active()->orderBy('name')->get();
        return view('hiring.onboarding.index', compact('newHires', 'departments'));
    }

    public function create()
    {
        $applicants  = Applicant::where('stage', 'hired')->orWhere('stage', 'job-offer')->orderBy('first_name')->get();
        $departments = Department::active()->orderBy('name')->get();
        $positions   = Position::orderBy('title')->get();
        $checklists  = OnboardingChecklist::active()->orderBy('name')->get();
        return view('hiring.onboarding.create', compact('applicants', 'departments', 'positions', 'checklists'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'applicant_id'            => 'nullable|exists:applicants,id',
            'department_id'           => 'required|exists:departments,id',
            'position_id'             => 'required|exists:positions,id',
            'onboarding_checklist_id' => 'nullable|exists:onboarding_checklists,id',
            'start_date'              => 'required|date',
            'end_of_probation'        => 'nullable|date|after_or_equal:start_date',
            'status'                  => 'required|in:pre-boarding,onboarding,probationary,regularized',
        ]);

        NewHire::create($data);
        return redirect()->route('hiring.onboarding.index')
            ->with('success', 'New hire onboarding record created.');
    }

    public function show(NewHire $newHire)
    {
        $newHire->load(['user', 'department', 'position', 'applicant', 'onboardingChecklist', 'documents']);
        return view('hiring.onboarding.show', compact('newHire'));
    }

    public function edit(NewHire $newHire)
    {
        $departments = Department::active()->orderBy('name')->get();
        $positions   = Position::orderBy('title')->get();
        $checklists  = OnboardingChecklist::active()->orderBy('name')->get();
        return view('hiring.onboarding.edit', compact('newHire', 'departments', 'positions', 'checklists'));
    }

    public function update(Request $request, NewHire $newHire)
    {
        $data = $request->validate([
            'department_id'           => 'required|exists:departments,id',
            'position_id'             => 'required|exists:positions,id',
            'onboarding_checklist_id' => 'nullable|exists:onboarding_checklists,id',
            'start_date'              => 'required|date',
            'end_of_probation'        => 'nullable|date|after_or_equal:start_date',
            'status'                  => 'required|in:pre-boarding,onboarding,probationary,regularized',
        ]);

        $newHire->update($data);
        return redirect()->route('hiring.onboarding.show', $newHire)
            ->with('success', 'Onboarding record updated.');
    }

    public function destroy(NewHire $newHire)
    {
        $newHire->delete();
        return redirect()->route('hiring.onboarding.index')
            ->with('success', 'Onboarding record deleted.');
    }

    public function updateChecklistItem(Request $request, $id)
    {
        $newHire = NewHire::findOrFail($id);
        $request->validate([
            'item_key' => 'required|string',
            'done'     => 'required|boolean',
        ]);

        $progress = $newHire->checklist_progress ?? [];
        $progress[$request->item_key] = (bool) $request->done;
        $newHire->update(['checklist_progress' => $progress]);

        return back()->with('success', 'Checklist item updated.');
    }

    public function regularize(Request $request, $id)
    {
        $newHire = NewHire::findOrFail($id);
        $newHire->update(['status' => 'regularized']);
        return back()->with('success', 'Employee regularized successfully.');
    }

    // Documents
    public function uploadDocument(Request $request, NewHire $newHire)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'file_path' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:10240',
            'type'      => 'nullable|string|max:100',
        ]);

        $data['new_hire_id'] = $newHire->id;
        $data['file_path']   = $request->file('file_path')->store('onboarding-docs', 'public');
        $data['status']      = 'submitted';
        $data['submitted_at'] = now();

        NewHireDocument::create($data);
        return back()->with('success', 'Document uploaded successfully.');
    }

    public function updateDocumentStatus(Request $request, NewHireDocument $document)
    {
        $request->validate(['status' => 'required|in:pending,submitted,verified,rejected']);
        $document->update(['status' => $request->status]);
        return back()->with('success', 'Document status updated.');
    }
}
