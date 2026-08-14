<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\CommissionTransaction;
use App\Models\WalletTransaction;
use App\Services\BinaryTreeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected BinaryTreeService $binaryTreeService
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $member = $user->member;

        // Auto create member if admin logging in
        if (!$member) {
            $member = \App\Models\Member::where('user_id', $user->id)->first();
        }

        $position = $member?->binaryPosition;
        $mainWallet = $member?->getWallet('main');
        $incomeWallet = $member?->getWallet('income');
        $fundWallet = $member?->getWallet('fund');

        $directReferralsCount = $member?->sponsoredMembers()->count() ?? 0;
        $activeDirectCount = $member?->sponsoredMembers()->where('status', 'active')->count() ?? 0;

        $recentTransactions = $member?->walletTransactions()
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get() ?? collect();

        $recentCommissions = $member?->commissionTransactions()
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get() ?? collect();

        $totalEarnings = $member?->total_earned ?? 0.00;
        $totalWithdrawn = $member?->total_withdrawn ?? 0.00;
        $pendingWithdrawal = $member?->withdrawals()
            ->whereIn('status', ['requested', 'under_review', 'approved', 'processing'])
            ->sum('amount') ?? 0.00;

        return view('member.dashboard', compact(
            'user',
            'member',
            'position',
            'mainWallet',
            'incomeWallet',
            'fundWallet',
            'directReferralsCount',
            'activeDirectCount',
            'recentTransactions',
            'recentCommissions',
            'totalEarnings',
            'totalWithdrawn',
            'pendingWithdrawal'
        ));
    }
}
