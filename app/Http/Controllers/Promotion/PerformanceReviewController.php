<?php

// File: app/Http/Controllers/Promotion/PerformanceReviewController.php

namespace App\Http\Controllers\Promotion;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\PerformanceReview;
use App\Models\User;
use Illuminate\Http\Request;

class PerformanceReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = PerformanceReview::with(['employee', 'reviewer']);

        if ($request->filled('department_id')) {
            $query->whereHas('employee', fn($q) => $q->where('department_id', $request->department_id));
        }
        if ($request->filled('period')) {
            $query->where('review_period', $request->period);
        }
        if ($request->filled('rating')) {
            $query->where('overall_rating', $request->rating);
        }

        $reviews     = $query->latest()->paginate(15)->appends(request()->query());
        $departments = Department::active()->orderBy('name')->get();
        return view('promotion.reviews.index', compact('reviews', 'departments'));
    }

    public function create()
    {
        $employees   = User::active()->orderBy('first_name')->get();
        $reviewers   = User::active()->orderBy('first_name')->get();
        $departments = Department::active()->orderBy('name')->get();
        return view('promotion.reviews.create', compact('employees', 'reviewers', 'departments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id'      => 'required|exists:users,id',
            'reviewer_id'      => 'required|exists:users,id',
            'review_period'    => 'required|in:Q1,Q2,Q3,Q4,Annual',
            'review_date'      => 'required|date',
            'kpi_score'        => 'required|numeric|min:1|max:5',
            'attitude_score'   => 'required|numeric|min:1|max:5',
            'skills_score'     => 'required|numeric|min:1|max:5',
            'attendance_score' => 'required|numeric|min:1|max:5',
            'overall_rating'   => 'required|numeric|min:1|max:5',
            'comments'         => 'nullable|string',
            'goals'            => 'nullable|string',
        ]);

        $data['review_year']  = \Carbon\Carbon::parse($request->review_date)->year;
        $data['rating_label'] = PerformanceReview::computeRatingLabel((float) $request->overall_rating);

        PerformanceReview::create($data);
        return redirect()->route('promotion.reviews.index')
            ->with('success', 'Performance review submitted successfully.');
    }

    public function show(PerformanceReview $review)
    {
        $review->load(['employee.department', 'reviewer']);
        return view('promotion.reviews.show', compact('review'));
    }

    public function edit(PerformanceReview $review)
    {
        $employees = User::active()->orderBy('first_name')->get();
        $reviewers = User::active()->orderBy('first_name')->get();
        return view('promotion.reviews.edit', compact('review', 'employees', 'reviewers'));
    }

    public function update(Request $request, PerformanceReview $review)
    {
        $data = $request->validate([
            'employee_id'      => 'required|exists:users,id',
            'reviewer_id'      => 'required|exists:users,id',
            'review_period'    => 'required|in:Q1,Q2,Q3,Q4,Annual',
            'review_date'      => 'required|date',
            'kpi_score'        => 'required|numeric|min:1|max:5',
            'attitude_score'   => 'required|numeric|min:1|max:5',
            'skills_score'     => 'required|numeric|min:1|max:5',
            'attendance_score' => 'required|numeric|min:1|max:5',
            'overall_rating'   => 'required|numeric|min:1|max:5',
            'comments'         => 'nullable|string',
            'goals'            => 'nullable|string',
        ]);

        $data['review_year']  = \Carbon\Carbon::parse($request->review_date)->year;
        $data['rating_label'] = PerformanceReview::computeRatingLabel((float) $request->overall_rating);

        $review->update($data);
        return redirect()->route('promotion.reviews.show', $review)
            ->with('success', 'Performance review updated.');
    }

    public function destroy(PerformanceReview $review)
    {
        $review->delete();
        return redirect()->route('promotion.reviews.index')
            ->with('success', 'Performance review deleted.');
    }

    public function submit(Request $request, $id)
    {
        $review = PerformanceReview::findOrFail($id);
        if ($review->status !== 'draft') {
            return back()->with('error', 'Only draft reviews can be submitted.');
        }
        $review->update([
            'status'       => 'submitted',
            'submitted_at' => now(),
        ]);
        return back()->with('success', 'Performance review submitted.');
    }
}
