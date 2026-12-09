<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total Patients, Total Staff, Total Departments
        $totalPatients = User::where('role', 'patient')->count();
        
        $totalStaff = User::whereIn('role', ['doctor', 'nurse'])->count();
        
        $totalDepartments = Department::count();
        
        // 2. Pending Staff (latest 3)
        $pendingStaff = User::whereIn('role', ['doctor', 'nurse'])->latest()->take(3)->get();

        return response()->json([
            'stats' => [
                'total_patients' => $totalPatients,
                'total_staff' => $totalStaff,
                'total_departments' => $totalDepartments,
                'available_beds' => 32, 
                'revenue' => 124500,    
            ],
            'pending_staff' => $pendingStaff
        ]);
    }
}