<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Helpers\ApiResponse;

class CVController extends Controller
{
    public function index(Job $job, Request $request)
    {
        try {

            $cvs = $job->applications()->with('freelancer')->get();

            return ApiResponse::success([
                'cvs' => $cvs
            ], 'CV list retrieved successfully');
        } catch (\Exception $e) {
            Log::error('CV Index Error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return ApiResponse::error('Failed to retrieve CV list '.$e->getMessage(), 500);
        }
    }

    public function show(Job $job, $applicationId)
    {
        try {

            $application = $job->applications()->where('id', $applicationId)->firstOrFail();

            return ApiResponse::success([
                'cv' => $application
            ], 'CV details retrieved successfully');
        } catch (\Exception $e) {
            Log::error('CV Show Error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return ApiResponse::error('Failed to retrieve CV details', 500);
        }
    }
}
