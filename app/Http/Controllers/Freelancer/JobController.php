<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Helpers\ApiResponse;

class JobController extends Controller
{
    public function index()
    {
        try {
            $jobs = Job::where('status', 'publish')->get();

            return ApiResponse::success([
                'jobs' => $jobs
            ], 'Published jobs retrieved successfully');
        } catch (\Exception $e) {
            Log::error('Freelancer Job Index Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return ApiResponse::error('Failed to retrieve jobs', 500);
        }
    }

    public function show(Job $job)
    {
        try {
            if ($job->status !== 'publish') {
                return ApiResponse::error('Job not found', 404);
            }

            return ApiResponse::success([
                'job' => $job
            ], 'Job retrieved successfully');
        } catch (\Exception $e) {
            Log::error('Freelancer Job Show Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return ApiResponse::error('Failed to retrieve job', 500);
        }
    }
}
