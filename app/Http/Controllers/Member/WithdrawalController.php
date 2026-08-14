<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\WithdrawalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WithdrawalController extends Controller
{
    public function __construct(
        protected WithdrawalService $withdrawalService
    ) {}

    public function index(Request $request): View
    {
        $member = $request->user()->member;
        $incomeWallet = $member->getWallet('income');
        $withdrawals = $member->withdrawals()->orderBy('id', 'desc')->paginate(15);

        $minWithdrawal = (float) Setting::get('min_withdrawal_amount', 25.00);
        $maxWithdrawal = (float) Setting::get('max_withdrawal_amount', 5000.00);
        $feePercent = (float) Setting::get('withdrawal_fee_percentage', 5.00);

        return view('member.withdrawals.index', compact('member', 'incomeWallet', 'withdrawals', 'minWithdrawal', 'maxWithdrawal', 'feePercent'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payout_method' => ['required', 'in:bank_transfer,crypto_usdt,upi,manual'],
            'account_name' => ['nullable', 'string'],
            'account_number' => ['nullable', 'string'],
            'bank_name' => ['nullable', 'string'],
            'ifsc_swift' => ['nullable', 'string'],
            'crypto_address' => ['nullable', 'string'],
            'crypto_network' => ['nullable', 'string'],
            'upi_id' => ['nullable', 'string'],
        ]);

        $member = $request->user()->member;

        $payoutDetails = [
            'method' => $validated['payout_method'],
            'account_name' => $validated['account_name'] ?? null,
            'account_number' => $validated['account_number'] ?? null,
            'bank_name' => $validated['bank_name'] ?? null,
            'ifsc_swift' => $validated['ifsc_swift'] ?? null,
            'crypto_address' => $validated['crypto_address'] ?? null,
            'crypto_network' => $validated['crypto_network'] ?? null,
            'upi_id' => $validated['upi_id'] ?? null,
        ];

        try {
            $withdrawal = $this->withdrawalService->requestWithdrawal(
                $member,
                (float) $validated['amount'],
                $validated['payout_method'],
                $payoutDetails
            );

            return back()->with('success', "Withdrawal request of \${$withdrawal->amount} submitted successfully (Payable: \${$withdrawal->payable_amount}).");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
