<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Job;
use Illuminate\Support\Facades\Log;
use App\Helpers\ApiResponse;

class JobController extends Controller
{
    public function index(Request $request)
    {
        try {
            $jobs = Job::where('employer_id', $request->user()->id)->get();

            return ApiResponse::success([
                'jobs' => $jobs
            ], 'Jobs retrieved successfully');
        } catch (\Exception $e) {
            Log::error('Job Index Error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return ApiResponse::error('Failed to retrieve jobs', 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string',
                'description' => 'required|string',
                'status' => 'required|in:draft,publish'
            ]);

            $employerId = $request->user()->id;
            $title = $request->title;
            $status = $request->status;

            $existingJobExact = Job::where('employer_id', $employerId)
                ->where('title', $title)
                ->where('status', $status)
                ->first();

            if ($existingJobExact) {
                return ApiResponse::error('Job with the same title and status already exists', 409);
            }

            $existingJobTitle = Job::where('employer_id', $employerId)
                ->where('title', $title)
                ->first();

            if ($existingJobTitle) {
                $existingJobTitle->update(['status' => $status]);
                return ApiResponse::success([
                    'job' => $existingJobTitle
                ], 'Job status updated successfully');
            }

            $job = Job::create([
                'title' => $title,
                'description' => $request->description,
                'status' => $status,
                'employer_id' => $employerId
            ]);

            return ApiResponse::success([
                'job' => $job
            ], 'Job created successfully', 201);

        } catch (\Exception $e) {
            Log::error('Job Store Error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return ApiResponse::error('Failed to create job', 500);
        }
    }


    public function update(Request $request, Job $job)
    {
        try {

            $request->validate([
                'title' => 'sometimes|string',
                'description' => 'sometimes|string',
                'status' => 'sometimes|in:draft,publish'
            ]);

            $job->update($request->only(['title', 'description', 'status']));

            return ApiResponse::success([
                'job' => $job
            ], 'Job updated successfully');
        } catch (\Exception $e) {
            Log::error('Job Update Error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return ApiResponse::error('Failed to update job '. $e->getMessage(), 500);
        }
    }

    public function show(Job $job)
    {
        try {

            return ApiResponse::success([
                'job' => $job
            ], 'Job details retrieved successfully');
        } catch (\Exception $e) {
            Log::error('Job Show Error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return ApiResponse::error('Failed to retrieve job details', 500);
        }
    }

    public function destroy(Job $job)
    {
        try {
            $this->authorize('delete', $job);

            $job->delete();

            return ApiResponse::success([], 'Job deleted successfully');
        } catch (\Exception $e) {
            Log::error('Job Delete Error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return ApiResponse::error('Failed to delete job', 500);
        }
    }
}
