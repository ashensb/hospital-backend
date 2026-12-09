<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // 1. Login Function (UI all roles)
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:patient,doctor,nurse,admin'
        ]);

        $user = User::where('email', $request->email)->first();

        // if not user or password is incorrect
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // login user and check role
        if ($user->role !== $request->role) {
            throw ValidationException::withMessages([
                'role' => ['You do not have permission to login as ' . $request->role],
            ]);
        }

        //create sactum token for user
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }




       // Patient Registration
     public function registerPatient(Request $request)
  {
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'phone' => 'required|string',
        'password' => 'required|string|min:6|confirmed',
        'date_of_birth' => 'nullable|date', 
        'insurance_provider' => 'nullable|string', 
        'member_id' => 'nullable|string', 
        'emergency_contact' => 'nullable|string', 
        'emergency_phone' => 'nullable|string', 
    ]);

    $user = User::create([
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'email' => $request->email,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
        'role' => 'patient',
    ]);

    

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Patient registered successfully',
        'access_token' => $token,
        'user' => $user
    ], 201);
  }




  // 3. Doctor Registration 
   public function registerDoctor(Request $request)
  {
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'phone' => 'required|string',
        'employee_id' => 'required|string|unique:users',
        'license_no' => 'required|string|unique:users',
        'npi_number' => 'nullable|string', 
        'specialty' => 'required|string', 
        'department' => 'required|string', 
        'password' => 'required|string|min:6|confirmed',
    ]);

    $user = User::create([
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'email' => $request->email,
        'phone' => $request->phone,
        'staff_id' => $request->employee_id, 
        'license_no' => $request->license_no,
        'password' => Hash::make($request->password),
        'role' => 'doctor',
    ]);

  

    return response()->json([
        'message' => 'Doctor registration submitted. Please wait for admin approval.',
    ], 201);
  }





    // 4. Nurse Registration 
    public function registerNurse(Request $request)
   {
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'phone' => 'required|string',
        'employee_id' => 'required|string|unique:users',
        'license_no' => 'required|string|unique:users',
        'qualification' => 'required|string', 
        'ward' => 'required|string', 
        'shift' => 'required|string',
        'password' => 'required|string|min:6|confirmed',
    ]);

    $user = User::create([
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'email' => $request->email,
        'phone' => $request->phone,
        'staff_id' => $request->employee_id,
        'license_no' => $request->license_no,
        'password' => Hash::make($request->password),
        'role' => 'nurse',
    ]);

    return response()->json([
        'message' => 'Nurse registration submitted. Please wait for admin approval.',
    ], 201);
  }





    // 5. Admin Registration 
    public function registerAdmin(Request $request)
  {
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'phone' => 'required|string',
        'employee_id' => 'required|string|unique:users',
        'invite_code' => 'required|string', 
        'department' => 'required|string', 
        'access_level' => 'required|string', 
        'password' => 'required|string|min:6|confirmed',
    ]);

    // Invite code  check 
    if ($request->invite_code !== 'ADM-7Q4K-22XP') {
        return response()->json(['message' => 'Invalid invite code'], 403);
    }

    $user = User::create([
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'email' => $request->email,
        'phone' => $request->phone,
        'staff_id' => $request->employee_id,
        'password' => Hash::make($request->password),
        'role' => 'admin',
    ]);

    return response()->json([
        'message' => 'Admin registration submitted. Please wait for IT confirmation.',
    ], 201);
  }






    // 3. Logout Function
    public function logout(Request $request)
    {
        // user  token  delete 
        $request->user()->currentAccessToken()->delete();
        
        return response()->json(['message' => 'Logged out successfully']);
    }





    // 6. Profile Update 
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string',
        ]);

        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return response()->json(['message' => 'Profile updated successfully', 'user' => $user]);
    }





    // 7. Password Update 
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        // check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Current password is incorrect'], 400);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json(['message' => 'Password updated successfully']);
    }
}