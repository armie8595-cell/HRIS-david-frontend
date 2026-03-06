<?php

// File: app/Http/Controllers/Promotion/PromotionController.php

namespace App\Http\Controllers\Promotion;

use App\Http\Controllers\Controller;
use App\Models\Position;
use App\Models\PromotionRequest;
use App\Models\User;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $query = PromotionRequest::with(['employee', 'requestedBy', 'approvedBy', 'proposedPosition']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $promotions = $query->latest()->paginate(15)->appends(request()->query());
        return view('promotion.promotions.index', compact('promotions'));
    }

    public function create()
    {
        $employees  = User::active()->orderBy('first_name')->get();
        $positions  = Position::orderBy('title')->get();
        return view('promotion.promotions.create', compact('employees', 'positions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id'     => 'required|exists:users,id',
            'new_position_id' => 'required|exists:positions,id',
            'effective_date'  => 'required|date',
            'new_salary'      => 'nullable|numeric|min:0',
            'reason'          => 'required|string',
            'recommended_by'  => 'nullable|exists:users,id',
        ]);

        PromotionRequest::create([
            'employee_id'          => $request->employee_id,
            'proposed_position_id' => $request->new_position_id,
            'effective_date'       => $request->effective_date,
            'proposed_salary'      => $request->new_salary,
            'justification'        => $request->reason,
            'requested_by'         => $request->recommended_by ?? auth()->id(),
            'status'               => 'draft',
        ]);

        return redirect()->route('promotion.promotions.index')
            ->with('success', 'Promotion request submitted.');
    }

    public function show(PromotionRequest $promotion)
    {
        $promotion->load(['employee.department', 'employee.position', 'requestedBy', 'approvedBy', 'proposedPosition']);
        return view('promotion.promotions.show', compact('promotion'));
    }

    public function edit(PromotionRequest $promotion)
    {
        $employees = User::active()->orderBy('first_name')->get();
        $positions = Position::orderBy('title')->get();
        return view('promotion.promotions.edit', compact('promotion', 'employees', 'positions'));
    }

    public function update(Request $request, PromotionRequest $promotion)
    {
        $request->validate([
            'employee_id'     => 'required|exists:users,id',
            'new_position_id' => 'required|exists:positions,id',
            'effective_date'  => 'required|date',
            'new_salary'      => 'nullable|numeric|min:0',
            'reason'          => 'required|string',
            'status'          => 'required|in:draft,for_review,approved,disapproved,implemented',
        ]);

        $promotion->update([
            'employee_id'          => $request->employee_id,
            'proposed_position_id' => $request->new_position_id,
            'effective_date'       => $request->effective_date,
            'proposed_salary'      => $request->new_salary,
            'justification'        => $request->reason,
            'status'               => $request->status,
        ]);

        return redirect()->route('promotion.promotions.show', $promotion)
            ->with('success', 'Promotion request updated.');
    }

    public function destroy(PromotionRequest $promotion)
    {
        $promotion->delete();
        return redirect()->route('promotion.promotions.index')
            ->with('success', 'Promotion request deleted.');
    }

    public function updateStatus(Request $request, PromotionRequest $promotion)
    {
        $request->validate([
            'status'   => 'required|in:draft,for_review,approved,disapproved,implemented',
            'remarks'  => 'nullable|string',
        ]);

        $data = ['status' => $request->status, 'review_remarks' => $request->remarks];
        if ($request->status === 'approved') {
            $data['approved_by']   = auth()->id();
            $data['approval_date'] = now()->toDateString();
            $promotion->employee->update(['position_id' => $promotion->proposed_position_id]);
        }
        $promotion->update($data);
        return back()->with('success', 'Promotion request status updated.');
    }

    public function approve(Request $request, $id)
    {
        $promotion = PromotionRequest::findOrFail($id);
        $promotion->update([
            'status'        => 'approved',
            'approved_by'   => auth()->id(),
            'approval_date' => now()->toDateString(),
            'review_remarks'=> $request->remarks,
        ]);
        if ($promotion->proposed_position_id) {
            $promotion->employee->update(['position_id' => $promotion->proposed_position_id]);
        }
        return back()->with('success', 'Promotion approved.');
    }

    public function disapprove(Request $request, $id)
    {
        $promotion = PromotionRequest::findOrFail($id);
        $promotion->update([
            'status'        => 'disapproved',
            'reviewed_by'   => auth()->id(),
            'review_date'   => now()->toDateString(),
            'review_remarks'=> $request->remarks,
        ]);
        return back()->with('success', 'Promotion disapproved.');
    }

    public function implement(Request $request, $id)
    {
        $promotion = PromotionRequest::findOrFail($id);
        if ($promotion->status !== 'approved') {
            return back()->with('error', 'Only approved promotions can be implemented.');
        }
        $promotion->update([
            'status'         => 'implemented',
            'effective_date' => $request->effective_date ?? now()->toDateString(),
        ]);
        return back()->with('success', 'Promotion implemented successfully.');
    }
}
