<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('employees')
            ->with('manager')
            ->orderBy('name')
            ->get();

        return view('organization.departments.index', compact('departments'));
    }

    public function create()
    {
        $managers = User::active()->orderBy('first_name')->get();
        return view('organization.departments.create', compact('managers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100|unique:departments,name',
            'code'        => 'nullable|string|max:20|unique:departments,code',
            'description' => 'nullable|string',
            'manager_id'  => 'nullable|exists:users,id',
        ]);

        $dept = Department::create($data);
        return redirect()->route('organization.departments.show', $dept)
            ->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        $department->load(['manager', 'positions', 'employees.position']);
        return view('organization.departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        $managers = User::active()->orderBy('first_name')->get();
        return view('organization.departments.edit', compact('department', 'managers'));
    }

    public function update(Request $request, Department $department)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100|unique:departments,name,' . $department->id,
            'code'        => 'nullable|string|max:20|unique:departments,code,' . $department->id,
            'description' => 'nullable|string',
            'manager_id'  => 'nullable|exists:users,id',
        ]);

        $department->update($data);
        return redirect()->route('organization.departments.show', $department)
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->count()) {
            return back()->with('error', 'Cannot delete department with active employees.');
        }
        $department->delete();
        return redirect()->route('organization.departments.index')
            ->with('success', 'Department deleted.');
    }
}
