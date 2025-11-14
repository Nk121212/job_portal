<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Helpers\ApiResponse;

class ApplicationController extends Controller
{
    public function apply(Job $job, Request $request)
    {
        try {
            
            if ($job->status !== 'publish') {
                return ApiResponse::error('Job is not open for applications', 403);
            }

            $request->validate([
                'cv_file' => 'required|file|mimes:pdf,doc,docx|max:2048'
            ]);

            $exists = JobApplication::where('job_id', $job->id)
                ->where('freelancer_id', $request->user()->id)
                ->first();

            if ($exists) {
                return ApiResponse::error('You have already applied for this job', 403);
            }

            $path = $request->file('cv_file')->store('cvs', 'public');
            $fullUrl = asset('storage/' . $path);

            $application = JobApplication::create([
                'job_id' => $job->id,
                'freelancer_id' => $request->user()->id,
                'cv_file' => $path
            ]);

            return ApiResponse::success([
                'application' => $application,
                'cv_url' => $fullUrl
            ], 'CV submitted successfully', 201);
        } catch (\Exception $e) {
            Log::error('Job Application Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return ApiResponse::error('Failed to submit CV '.$e->getMessage(), 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $applications = JobApplication::with('job')
                ->where('freelancer_id', $request->user()->id)
                ->get();

            return ApiResponse::success([
                'applications' => $applications
            ], 'Applications retrieved successfully');
        } catch (\Exception $e) {
            Log::error('Applications Index Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return ApiResponse::error('Failed to retrieve applications', 500);
        }
    }

    public function destroy($id, Request $request)
    {
        try {
            $application = JobApplication::where('id', $id)
                ->where('freelancer_id', $request->user()->id)
                ->firstOrFail();

            Storage::disk('public')->delete($application->cv_file);
            $application->delete();

            return ApiResponse::success([], 'Application deleted successfully');
        } catch (\Exception $e) {
            Log::error('Application Delete Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return ApiResponse::error('Failed to delete application', 500);
        }
    }
}
