<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Package;
use App\Models\User;
use App\Services\BinaryTreeService;
use App\Services\MemberRegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        protected MemberRegistrationService $registrationService,
        protected BinaryTreeService $binaryTreeService
    ) {}

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $field = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$field => $credentials['login'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['login' => "Your account is currently {$user->status}. Please contact support."]);
            }

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('member.dashboard'));
        }

        return back()->withErrors([
            'login' => 'The provided credentials do not match our records.',
        ])->onlyInput('login');
    }

    public function showRegister(Request $request): View
    {
        $sponsorCode = $request->query('ref');
        $sponsor = null;
        if ($sponsorCode) {
            $sponsor = Member::where('member_code', $sponsorCode)
                ->orWhereHas('user', fn($q) => $q->where('username', $sponsorCode))
                ->with('user')
                ->first();
        }

        $packages = Package::where('status', 'active')->get();

        return view('auth.register', compact('sponsor', 'sponsorCode', 'packages'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'transaction_pin' => ['nullable', 'string', 'min:4', 'max:6'],
            'sponsor_code' => ['nullable', 'string'],
            'placement_parent_code' => ['nullable', 'string'],
            'placement_side' => ['required', 'in:left,right'],
            'package_id' => ['nullable', 'exists:packages,id'],
            'epin_code' => ['nullable', 'string'],
            'terms' => ['accepted'],
        ]);

        try {
            $member = $this->registrationService->register($validated);
            Auth::login($member->user);
            return redirect()->route('member.dashboard')->with('success', 'Registration successful! Welcome to BinaryPro.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    /**
     * AJAX endpoint to validate sponsor exists.
     */
    public function checkSponsor(Request $request): JsonResponse
    {
        $code = $request->query('code');
        $member = Member::where('member_code', $code)
            ->orWhereHas('user', fn($q) => $q->where('username', $code))
            ->with('user')
            ->first();

        if ($member) {
            return response()->json([
                'valid' => true,
                'member_code' => $member->member_code,
                'name' => $member->user->name,
                'username' => $member->user->username,
            ]);
        }

        return response()->json(['valid' => false, 'message' => 'Sponsor not found'], 404);
    }
}
