<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Position;
use App\Models\Department;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        $positions = Position::with('department')
            ->withCount('employees')
            ->orderBy('title')
            ->get();

        return view('organization.positions.index', compact('positions'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        return view('organization.positions.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:100',
            'department_id' => 'required|exists:departments,id',
            'level'         => 'nullable|in:entry,mid,senior,managerial,executive',
        ]);

        $pos = Position::create([
            'title'         => $request->title,
            'department_id' => $request->department_id,
            'level'         => $request->level ?? 'entry',
        ]);

        return redirect()->route('organization.positions.show', $pos)
            ->with('success', 'Position created successfully.');
    }

    public function show(Position $position)
    {
        $position->load(['department', 'employees.department']);
        return view('organization.positions.show', compact('position'));
    }

    public function edit(Position $position)
    {
        $departments = Department::orderBy('name')->get();
        return view('organization.positions.edit', compact('position', 'departments'));
    }

    public function update(Request $request, Position $position)
    {
        $request->validate([
            'title'         => 'required|string|max:100',
            'department_id' => 'required|exists:departments,id',
            'level'         => 'nullable|in:entry,mid,senior,managerial,executive',
        ]);

        $position->update([
            'title'         => $request->title,
            'department_id' => $request->department_id,
            'level'         => $request->level ?? $position->level,
        ]);

        return redirect()->route('organization.positions.show', $position)
            ->with('success', 'Position updated successfully.');
    }

    public function destroy(Position $position)
    {
        if ($position->employees()->count()) {
            return back()->with('error', 'Cannot delete position with active employees.');
        }
        $position->delete();
        return redirect()->route('organization.positions.index')
            ->with('success', 'Position deleted.');
    }
}
