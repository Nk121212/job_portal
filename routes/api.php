<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Employer\JobController as EmployerJobController;
use App\Http\Controllers\Employer\CVController as EmployerCVController;
use App\Http\Controllers\Freelancer\JobController as FreelancerJobController;
use App\Http\Controllers\Freelancer\ApplicationController as FreelancerApplicationController;

/*
|--------------------------------------------------------------------------
| Public Routes (No Auth)
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Freelancer public routes
Route::get('/jobs', [FreelancerJobController::class, 'index']); // list public jobs
Route::get('/jobs/{job}', [FreelancerJobController::class, 'show']); // job details
Route::get('/public-jobs', [FreelancerJobController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Protected Routes (Require Sanctum Token)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function(Request $request) {
        return $request->user();
    });

    /*
    |--------------------------------------------------------------------------
    | Employer Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('employer')->group(function () {
        // Jobs
        Route::get('/jobs', [EmployerJobController::class, 'index']);
        Route::post('/jobs', [EmployerJobController::class, 'store']);
        Route::get('/jobs/{job}', [EmployerJobController::class, 'show']);
        Route::patch('/jobs/{job}', [EmployerJobController::class, 'update']);
        Route::delete('/jobs/{job}', [EmployerJobController::class, 'destroy']);

        // Job Applications (CVs)
        Route::get('/jobs/{job}/applications', [EmployerCVController::class, 'index']); // list applications
        Route::get('/jobs/{job}/applications/{applicationId}', [EmployerCVController::class, 'show']); // specific application
    });

    /*
    |--------------------------------------------------------------------------
    | Freelancer Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('freelancer')->group(function () {
        Route::post('/jobs/{job}/apply', [FreelancerApplicationController::class, 'apply']); // apply to job
        Route::get('/applications', [FreelancerApplicationController::class, 'index']); // list user's applications
        Route::delete('/applications/{applicationId}', [FreelancerApplicationController::class, 'destroy']); // delete own application
    });

});
