<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\MemberRegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ApiAuthController extends Controller
{
    public function __construct(
        protected MemberRegistrationService $registrationService
    ) {}

    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string'],
        ]);

        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($field, $request->login)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials.',
            ], 401);
        }

        if ($user->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => "Account is {$user->status}.",
            ], 403);
        }

        $token = $user->createToken($request->device_name ?? 'mobile_app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role,
                'member_code' => $user->member?->member_code,
            ],
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
            'sponsor_code' => ['nullable', 'string'],
            'placement_parent_code' => ['nullable', 'string'],
            'placement_side' => ['required', 'in:left,right'],
            'package_id' => ['nullable', 'exists:packages,id'],
            'epin_code' => ['nullable', 'string'],
        ]);

        try {
            $member = $this->registrationService->register($validated);
            $token = $member->user->createToken('mobile_app')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Registration successful',
                'token' => $token,
                'member' => [
                    'member_code' => $member->member_code,
                    'name' => $member->user->name,
                    'username' => $member->user->username,
                    'email' => $member->user->email,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $member = $user->member;

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
            ],
            'member' => $member ? [
                'member_code' => $member->member_code,
                'status' => $member->status,
                'kyc_status' => $member->kyc_status,
                'package' => $member->package?->name,
                'rank' => $member->rank?->name,
                'personal_bv' => (float) $member->personal_bv,
                'total_earned' => (float) $member->total_earned,
                'total_withdrawn' => (float) $member->total_withdrawn,
            ] : null,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully',
        ]);
    }
}
