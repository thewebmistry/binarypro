<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $member = $user->member;
        return view('member.profile.index', compact('user', 'member'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $member = $user->member;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'zip_code' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
        ]);

        $member->update([
            'country' => $validated['country'] ?? $member->country,
            'address' => $validated['address'] ?? $member->address,
            'city' => $validated['city'] ?? $member->city,
            'state' => $validated['state'] ?? $member->state,
            'zip_code' => $validated['zip_code'] ?? $member->zip_code,
        ]);

        return back()->with('success', 'Profile information updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    public function updatePin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'transaction_pin' => ['required', 'string', 'min:4', 'max:6', 'confirmed'],
        ]);

        $request->user()->update([
            'transaction_pin' => Hash::make($validated['transaction_pin']),
        ]);

        return back()->with('success', 'Transaction PIN updated successfully.');
    }
}
