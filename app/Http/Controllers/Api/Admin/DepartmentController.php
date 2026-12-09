<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    // 1. all Departments (Read)
    public function index()
    {
        // note: get all departments along with the count of staff members (doctors and nurses) in each department
        $departments = Department::withCount(['users' => function ($query) {
            $query->whereIn('role', ['doctor', 'nurse']);
        }])->latest()->get();
        
        return response()->json($departments);
    }






    // 2. new Department (Create)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departments',
            'description' => 'nullable|string'
        ]);

        $department = Department::create([
            'name' => $request->name,
            'description' => $request->description
        ]);

        return response()->json(['message' => 'Department created successfully', 'department' => $department], 201);
    }




    // 3. read one Department (Read One)
    public function show(string $id)
    {
        $department = Department::findOrFail($id);
        return response()->json($department);
    }






    // 4. Department  Update 
    public function update(Request $request, string $id)
    {
        $department = Department::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('departments')->ignore($department->id)],
            'description' => 'nullable|string'
        ]);

        $department->update([
            'name' => $request->name,
            'description' => $request->description
        ]);

        return response()->json(['message' => 'Department updated successfully', 'department' => $department]);
    }





    // 5. Department  Delete 
    public function destroy(string $id)
    {
        $department = Department::findOrFail($id);
        
        // check if the department has any staff members assigned to it before deleting
        if ($department->users()->exists()) {
            return response()->json(['message' => 'Cannot delete department with assigned staff.'], 400);
        }

        $department->delete();
        return response()->json(['message' => 'Department deleted successfully']);
    }
}