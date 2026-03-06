<?php

// File: app/Http/Controllers/Selection/OfferLetterController.php

namespace App\Http\Controllers\Selection;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\JobPosting;
use App\Models\OfferLetter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OfferLetterController extends Controller
{
    public function index(Request $request)
    {
        $query = OfferLetter::with(['applicant', 'jobPosting']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $offerLetters = $query->latest()->paginate(15)->appends(request()->query());
        return view('selection.offer-letters.index', compact('offerLetters'));
    }

    public function create(Request $request)
    {
        $applicants  = Applicant::with('jobPosting')->orderBy('first_name')->get();
        $jobPostings = JobPosting::orderBy('title')->get();
        $selected    = $request->get('applicant_id');
        return view('selection.offer-letters.create', compact('applicants', 'jobPostings', 'selected'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'applicant_id'      => 'required|exists:applicants,id',
            'job_posting_id'    => 'required|exists:job_postings,id',
            'salary_offered'    => 'required|numeric|min:0',
            'start_date'        => 'required|date',
            'response_deadline' => 'required|date|after_or_equal:today',
            'benefits'          => 'nullable|array',
            'notes'             => 'nullable|string',
        ]);

        OfferLetter::create([
            'applicant_id'   => $request->applicant_id,
            'job_posting_id' => $request->job_posting_id,
            'offered_salary' => $request->salary_offered,
            'start_date'     => $request->start_date,
            'expiry_date'    => $request->response_deadline,
            'benefits'       => $request->benefits,
            'notes'          => $request->notes,
            'status'         => 'draft',
            'offer_date'     => now()->toDateString(),
            'generated_by'   => auth()->id(),
        ]);

        return redirect()->route('selection.offer-letters.index')
            ->with('success', 'Offer letter created successfully.');
    }

    public function show(OfferLetter $offerLetter)
    {
        $offerLetter->load(['applicant.jobPosting', 'jobPosting', 'generatedBy']);
        return view('selection.offer-letters.show', compact('offerLetter'));
    }

    public function edit(OfferLetter $offerLetter)
    {
        $applicants  = Applicant::with('jobPosting')->orderBy('first_name')->get();
        $jobPostings = JobPosting::orderBy('title')->get();
        return view('selection.offer-letters.edit', compact('offerLetter', 'applicants', 'jobPostings'));
    }

    public function update(Request $request, OfferLetter $offerLetter)
    {
        $request->validate([
            'applicant_id'      => 'required|exists:applicants,id',
            'job_posting_id'    => 'required|exists:job_postings,id',
            'salary_offered'    => 'required|numeric|min:0',
            'start_date'        => 'required|date',
            'response_deadline' => 'required|date',
            'benefits'          => 'nullable|array',
            'notes'             => 'nullable|string',
            'status'            => 'required|in:draft,sent,accepted,declined,expired',
        ]);

        $offerLetter->update([
            'applicant_id'   => $request->applicant_id,
            'job_posting_id' => $request->job_posting_id,
            'offered_salary' => $request->salary_offered,
            'start_date'     => $request->start_date,
            'expiry_date'    => $request->response_deadline,
            'benefits'       => $request->benefits,
            'notes'          => $request->notes,
            'status'         => $request->status,
        ]);

        return redirect()->route('selection.offer-letters.show', $offerLetter)
            ->with('success', 'Offer letter updated.');
    }

    public function destroy(OfferLetter $offerLetter)
    {
        $offerLetter->delete();
        return redirect()->route('selection.offer-letters.index')
            ->with('success', 'Offer letter deleted.');
    }

    public function downloadPdf($id)
    {
        $offerLetter = OfferLetter::findOrFail($id);
        $offerLetter->load(['applicant', 'jobPosting', 'issuedBy']);
        $pdf = Pdf::loadView('selection.offer-letters.pdf', compact('offerLetter'))
                   ->setPaper('a4', 'portrait');
        return $pdf->download('offer-letter-' . $offerLetter->applicant->last_name . '.pdf');
    }

    public function updateStatus(Request $request, $id)
    {
        $offerLetter = OfferLetter::findOrFail($id);
        $request->validate(['status' => 'required|in:draft,sent,accepted,declined,expired']);
        $offerLetter->update(['status' => $request->status]);
        return back()->with('success', 'Offer letter status updated.');
    }
}
