<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Services\WithdrawalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WithdrawalDeskController extends Controller
{
    public function __construct(
        protected WithdrawalService $withdrawalService
    ) {}

    public function index(Request $request): View
    {
        $status = $request->query('status', 'requested');
        $query = Withdrawal::with(['member.user', 'processor'])->orderBy('id', 'desc');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $withdrawals = $query->paginate(20);
        $pendingCount = Withdrawal::where('status', 'requested')->count();
        $approvedCount = Withdrawal::where('status', 'approved')->count();
        $paidTotal = Withdrawal::where('status', 'paid')->sum('amount');

        return view('admin.withdrawals.index', compact('withdrawals', 'status', 'pendingCount', 'approvedCount', 'paidTotal'));
    }

    public function approve(Request $request, int $id): RedirectResponse
    {
        $withdrawal = Withdrawal::findOrFail($id);
        $notes = $request->input('notes');

        try {
            $this->withdrawalService->approveWithdrawal($withdrawal, $request->user(), $notes);
            return back()->with('success', "Withdrawal #{$withdrawal->uuid} approved.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $withdrawal = Withdrawal::findOrFail($id);

        try {
            $this->withdrawalService->rejectWithdrawal($withdrawal, $request->user(), $validated['reason']);
            return back()->with('success', "Withdrawal #{$withdrawal->uuid} rejected and refunded to member.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function markPaid(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'transaction_reference' => ['required', 'string', 'max:100'],
        ]);

        $withdrawal = Withdrawal::findOrFail($id);

        try {
            $this->withdrawalService->processPayout($withdrawal, $request->user(), $validated['transaction_reference']);
            return back()->with('success', "Withdrawal #{$withdrawal->uuid} marked as Paid.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
