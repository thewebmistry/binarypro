<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Services\KycService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KycController extends Controller
{
    public function __construct(
        protected KycService $kycService
    ) {}

    public function index(Request $request): View
    {
        $member = $request->user()->member;
        $kycRecord = $member->kycRecord;

        return view('member.kyc.index', compact('member', 'kycRecord'));
    }

    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'document_type' => ['required', 'in:national_id,passport,driving_license,tax_id'],
            'document_number' => ['required', 'string', 'max:50'],
            'front_image' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'back_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'address_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $member = $request->user()->member;

        // Store files securely
        $frontPath = $request->file('front_image')->store('kyc_documents', 'public');
        $backPath = $request->hasFile('back_image') ? $request->file('back_image')->store('kyc_documents', 'public') : null;
        $addressPath = $request->hasFile('address_proof') ? $request->file('address_proof')->store('kyc_documents', 'public') : null;

        try {
            $this->kycService->submitKyc($member, [
                'document_type' => $validated['document_type'],
                'document_number' => $validated['document_number'],
                'front_image' => $frontPath,
                'back_image' => $backPath,
                'address_proof' => $addressPath,
            ]);

            return back()->with('success', 'KYC documents uploaded and submitted for verification.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
