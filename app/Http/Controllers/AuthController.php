<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use App\Helpers\ApiResponse;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6',
                'role' => 'required|in:employer,freelancer'
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'password' => Hash::make($request->password),
                'email_verified_at' => now(),
                'remember_token' => null,
            ]);

            $token = $user->createToken('api-token')->plainTextToken;

            return ApiResponse::success([
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'Bearer'
            ], 'Registration successful', 201);

        } catch (\Exception $e) {
            Log::error('Register Error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return ApiResponse::error('Failed to register user', 500);
        }
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string'
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return ApiResponse::error('The provided credentials are incorrect.', 401);
            }

            $token = $user->createToken('api-token')->plainTextToken;

            return ApiResponse::success([
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'Bearer'
            ], 'Login successful');

        } catch (\Exception $e) {
            Log::error('Login Error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return ApiResponse::error('Failed to login', 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return ApiResponse::success(null, 'Logged out successfully');

        } catch (\Exception $e) {
            Log::error('Logout Error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return ApiResponse::error('Failed to logout', 500);
        }
    }
}
