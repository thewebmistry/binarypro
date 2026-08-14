<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    public function index(Request $request): View
    {
        $member = $request->user()->member;
        $mainWallet = $member->getWallet('main');
        $incomeWallet = $member->getWallet('income');
        $fundWallet = $member->getWallet('fund');

        $type = $request->query('wallet_type');
        $txQuery = $member->walletTransactions()->with('wallet')->orderBy('id', 'desc');

        if ($type) {
            $txQuery->whereHas('wallet', fn($q) => $q->where('type', $type));
        }

        $transactions = $txQuery->paginate(15);

        return view('member.wallets.index', compact('member', 'mainWallet', 'incomeWallet', 'fundWallet', 'transactions', 'type'));
    }

    public function transfer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_code' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'min:1'],
            'pin' => ['nullable', 'string'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $sender = $request->user()->member;
        $receiver = Member::where('member_code', $validated['recipient_code'])
            ->orWhereHas('user', fn($q) => $q->where('username', $validated['recipient_code']))
            ->first();

        if (!$receiver) {
            return back()->withErrors(['recipient_code' => 'Recipient member code or username not found.']);
        }

        try {
            $this->walletService->transferBetweenMembers(
                $sender,
                $receiver,
                (float) $validated['amount'],
                $validated['pin'] ?? null,
                $validated['remarks'] ?? null
            );

            return back()->with('success', "Successfully transferred \${$validated['amount']} to {$receiver->member_code} ({$receiver->user->name}).");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function convert(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'from_wallet' => ['required', 'in:income,main'],
            'to_wallet' => ['required', 'in:fund,main'],
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $member = $request->user()->member;

        try {
            $this->walletService->transferBetweenWallets(
                $member,
                $validated['from_wallet'],
                $validated['to_wallet'],
                (float) $validated['amount'],
                "Internal wallet conversion"
            );

            return back()->with('success', "Successfully converted \${$validated['amount']} from {$validated['from_wallet']} to {$validated['to_wallet']} wallet.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
