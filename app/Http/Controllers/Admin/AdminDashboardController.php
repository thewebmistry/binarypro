<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CommissionTransaction;
use App\Models\KycRecord;
use App\Models\Member;
use App\Models\Order;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalMembers = Member::count();
        $activeMembers = Member::where('status', 'active')->count();
        $newRegistrationsToday = Member::whereDate('created_at', today())->count();

        $totalSales = Order::where('payment_status', 'paid')->sum('total_amount');
        $totalBv = Member::sum('personal_bv');

        $totalDirectCommission = CommissionTransaction::where('commission_type', 'direct_referral')->where('status', 'settled')->sum('amount');
        $totalBinaryMatching = CommissionTransaction::where('commission_type', 'binary_matching')->where('status', 'settled')->sum('amount');
        $totalCommissions = $totalDirectCommission + $totalBinaryMatching;

        $totalWithdrawn = Withdrawal::where('status', 'paid')->sum('amount');
        $pendingWithdrawalsCount = Withdrawal::whereIn('status', ['requested', 'under_review', 'approved', 'processing'])->count();
        $pendingWithdrawalsAmount = Withdrawal::whereIn('status', ['requested', 'under_review', 'approved', 'processing'])->sum('amount');

        $pendingKycCount = KycRecord::where('status', 'pending')->count();
        $totalWalletLiabilities = Wallet::where('status', 'active')->sum('balance');

        $recentMembers = Member::with(['user', 'sponsor.user', 'package', 'rank'])->orderBy('id', 'desc')->limit(5)->get();
        $recentWithdrawals = Withdrawal::with(['member.user'])->orderBy('id', 'desc')->limit(5)->get();
        $recentAuditLogs = AuditLog::orderBy('id', 'desc')->limit(8)->get();

        return view('admin.dashboard', compact(
            'totalMembers',
            'activeMembers',
            'newRegistrationsToday',
            'totalSales',
            'totalBv',
            'totalDirectCommission',
            'totalBinaryMatching',
            'totalCommissions',
            'totalWithdrawn',
            'pendingWithdrawalsCount',
            'pendingWithdrawalsAmount',
            'pendingKycCount',
            'totalWalletLiabilities',
            'recentMembers',
            'recentWithdrawals',
            'recentAuditLogs'
        ));
    }
}
