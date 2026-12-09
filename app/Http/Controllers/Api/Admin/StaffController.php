<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    // 1. all doctors and nurses (Read)
    public function index()
    {
        // remove patients and get only doctors and nurses
         $staff = User::with('department')->whereIn('role', ['doctor', 'nurse'])->latest()->get();
        return response()->json($staff);
    }





    // 2. new Staff member (Create)
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string',
            'role' => 'required|in:doctor,nurse',
            'staff_id' => 'required|string|unique:users',
            'password' => 'required|string|min:8',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'staff_id' => $request->staff_id,
            'password' => Hash::make($request->password),
            'status' => 'approved',
            'department_id' => $request->department_id,
        ]);

        return response()->json(['message' => 'Staff member created successfully', 'staff' => $user], 201);
    }




    // 3.  Staff  read (Read One)
    public function show(string $id)
    {
        $staff = User::whereIn('role', ['doctor', 'nurse'])->findOrFail($id);
        return response()->json($staff);
    }





    // 4. Staff  Update  (Update)
    public function update(Request $request, string $id)
    {
        $staff = User::whereIn('role', ['doctor', 'nurse'])->findOrFail($id);

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($staff->id)],
            'phone' => 'required|string',
            'role' => 'required|in:doctor,nurse',
            'staff_id' => ['required', 'string', Rule::unique('users')->ignore($staff->id)],
            'password' => 'nullable|string|min:8', 
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $data = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'staff_id' => $request->staff_id,
            'department_id' => $request->department_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $staff->update($data);

        return response()->json(['message' => 'Staff member updated successfully', 'staff' => $staff]);
    }





    // 5. Staff memeber Delete  (Delete)
    public function destroy(string $id)
    {
        $staff = User::whereIn('role', ['doctor', 'nurse'])->findOrFail($id);
        $staff->delete();

        return response()->json(['message' => 'Staff member deleted successfully']);
    }
}