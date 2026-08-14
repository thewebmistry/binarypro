<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KycRecord;
use App\Services\KycService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KycDeskController extends Controller
{
    public function __construct(
        protected KycService $kycService
    ) {}

    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');
        $query = KycRecord::with(['member.user', 'reviewer'])->orderBy('id', 'desc');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $records = $query->paginate(20);
        $pendingCount = KycRecord::where('status', 'pending')->count();
        $approvedCount = KycRecord::where('status', 'approved')->count();

        return view('admin.kyc.index', compact('records', 'status', 'pendingCount', 'approvedCount'));
    }

    public function approve(Request $request, int $id): RedirectResponse
    {
        $record = KycRecord::findOrFail($id);

        try {
            $this->kycService->approveKyc($record, $request->user());
            return back()->with('success', "KYC for {$record->member->member_code} approved.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $record = KycRecord::findOrFail($id);

        try {
            $this->kycService->rejectKyc($record, $request->user(), $validated['reason']);
            return back()->with('success', "KYC for {$record->member->member_code} rejected.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
