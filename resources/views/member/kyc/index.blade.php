@extends('layouts.app')

@section('title', 'KYC Compliance')
@section('page-title', 'Identity Verification (KYC)')

@section('content')
<div class="space-y-6 max-w-3xl">

    <!-- Status Banner -->
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl {{ $member->isKycVerified() ? 'bg-emerald-100 text-emerald-600' : ($member->kyc_status === 'submitted' ? 'bg-amber-100 text-amber-600' : 'bg-slate-100 text-slate-600') }} flex items-center justify-center text-xl">
                <i class="fa-solid {{ $member->isKycVerified() ? 'fa-circle-check' : 'fa-id-card' }}"></i>
            </div>
            <div>
                <h3 class="font-bold text-base text-slate-900 dark:text-white">KYC Verification Status</h3>
                <p class="text-xs text-slate-400">Compliance & anti-fraud verification</p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $member->isKycVerified() ? 'bg-emerald-100 text-emerald-800' : ($member->kyc_status === 'submitted' ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-700') }}">
            {{ $member->kyc_status }}
        </span>
    </div>

    @if($kycRecord && $kycRecord->status === 'rejected')
        <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-xs">
            <p class="font-bold">Previous submission was rejected:</p>
            <p class="mt-1">{{ $kycRecord->rejection_reason ?? 'Please re-upload clearer document copies.' }}</p>
        </div>
    @endif

    @if(!$member->isKycVerified() && $member->kyc_status !== 'submitted')
        <!-- Submission Form -->
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
            <h3 class="font-bold text-base text-slate-900 dark:text-white mb-4">Submit Verification Documents</h3>

            <form action="{{ route('member.kyc.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Document Type</label>
                        <select name="document_type" required class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none">
                            <option value="national_id">National ID Card / Aadhaar / SSN</option>
                            <option value="passport">International Passport</option>
                            <option value="driving_license">Driver's License</option>
                            <option value="tax_id">Tax ID / PAN Card</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Document Number</label>
                        <input type="text" name="document_number" required placeholder="e.g. ID-12345678"
                               class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Front Image (JPG, PNG, PDF)</label>
                        <input type="file" name="front_image" required accept="image/*,.pdf"
                               class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Back Image (Optional)</label>
                        <input type="file" name="back_image" accept="image/*,.pdf"
                               class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Proof of Address / Utility Bill (Optional)</label>
                    <input type="file" name="address_proof" accept="image/*,.pdf"
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                </div>

                <div class="pt-3">
                    <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-md">
                        Upload & Submit for Verification
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm text-center py-12">
            <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl mx-auto mb-4">
                <i class="fa-solid fa-shield-check"></i>
            </div>
            <h4 class="font-bold text-lg text-slate-900 dark:text-white">KYC Documents Received</h4>
            <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">Your identity documents have been submitted and are under review by our compliance team. You will be notified once verified.</p>
        </div>
    @endif

</div>
@endsection
