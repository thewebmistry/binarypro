<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Member;
use App\Models\Package;
use App\Models\Rank;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberManagementController extends Controller
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $packageId = $request->query('package_id');

        $query = Member::with(['user', 'sponsor.user', 'placementParent.user', 'package', 'rank', 'binaryPosition']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('member_code', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%")
                                                     ->orWhere('username', 'like', "%{$search}%")
                                                     ->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($packageId) {
            $query->where('package_id', $packageId);
        }

        $members = $query->orderBy('id', 'desc')->paginate(20);
        $packages = Package::all();

        return view('admin.members.index', compact('members', 'packages', 'search', 'status', 'packageId'));
    }

    public function show(int $id): View
    {
        $member = Member::with([
            'user',
            'sponsor.user',
            'placementParent.user',
            'package',
            'rank',
            'binaryPosition',
            'wallets',
            'kycRecord',
            'withdrawals',
        ])->findOrFail($id);

        $recentTransactions = $member->walletTransactions()->orderBy('id', 'desc')->limit(10)->get();
        $recentCommissions = $member->commissionTransactions()->orderBy('id', 'desc')->limit(10)->get();
        $packages = Package::where('status', 'active')->get();
        $ranks = Rank::where('status', 'active')->get();

        return view('admin.members.show', compact('member', 'recentTransactions', 'recentCommissions', 'packages', 'ranks'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,inactive,suspended,blocked,terminated'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $member = Member::findOrFail($id);
        $oldStatus = $member->status;
        $member->update(['status' => $validated['status']]);
        $member->user->update(['status' => $validated['status']]);

        AuditLog::log("member_status_changed", $member, ['status' => $oldStatus], ['status' => $validated['status'], 'reason' => $validated['reason'] ?? '']);

        return back()->with('success', "Member status updated to {$validated['status']}.");
    }

    public function adjustWallet(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'wallet_type' => ['required', 'in:main,income,fund'],
            'action' => ['required', 'in:credit,debit'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $member = Member::findOrFail($id);
        $amount = (float) $validated['amount'];

        try {
            if ($validated['action'] === 'credit') {
                $this->walletService->credit(
                    $member,
                    $validated['wallet_type'],
                    $amount,
                    'manual_adjustment',
                    "Admin manual credit: {$validated['reason']}",
                    'admin_adjustment',
                    (string) auth()->id()
                );
            } else {
                $this->walletService->debit(
                    $member,
                    $validated['wallet_type'],
                    $amount,
                    'manual_adjustment',
                    "Admin manual debit: {$validated['reason']}",
                    'admin_adjustment',
                    (string) auth()->id()
                );
            }

            return back()->with('success', "Wallet adjusted successfully.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
