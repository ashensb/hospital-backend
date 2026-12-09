<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController; 
use App\Http\Controllers\Api\Admin\StaffController;
use App\Http\Controllers\Api\Admin\DepartmentController;
use App\Http\Controllers\Api\Admin\DashboardController;



// Public Routes (without login but with role check)

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register/patient', [AuthController::class, 'registerPatient']);
Route::post('/register/doctor', [AuthController::class, 'registerDoctor']);
Route::post('/register/nurse', [AuthController::class, 'registerNurse']);
Route::post('/register/admin', [AuthController::class, 'registerAdmin']);





// Protected Routes (only accessible after login)


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::put('/password', [AuthController::class, 'updatePassword']);

});

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
  
    Route::get('/dashboard-stats', [DashboardController::class, 'index']);
    Route::apiResource('staff', StaffController::class);
    Route::apiResource('departments', DepartmentController::class);
   
});