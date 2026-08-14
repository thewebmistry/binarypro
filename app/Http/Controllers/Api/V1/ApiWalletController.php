<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Services\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiWalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    public function balances(Request $request): JsonResponse
    {
        $member = $request->user()->member;
        $wallets = $member->wallets()->get()->mapWithKeys(fn($w) => [$w->type => (float) $w->balance]);

        return response()->json([
            'success' => true,
            'wallets' => $wallets,
        ]);
    }

    public function transactions(Request $request): JsonResponse
    {
        $member = $request->user()->member;
        $type = $request->query('wallet_type');

        $query = $member->walletTransactions()->with('wallet')->orderBy('id', 'desc');
        if ($type) {
            $query->whereHas('wallet', fn($q) => $q->where('type', $type));
        }

        $transactions = $query->paginate(20);

        return response()->json([
            'success' => true,
            'transactions' => $transactions,
        ]);
    }

    public function transfer(Request $request): JsonResponse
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
            return response()->json(['success' => false, 'message' => 'Recipient not found.'], 404);
        }

        try {
            $tx = $this->walletService->transferBetweenMembers(
                $sender,
                $receiver,
                (float) $validated['amount'],
                $validated['pin'] ?? null,
                $validated['remarks'] ?? null
            );

            return response()->json([
                'success' => true,
                'message' => 'Transfer completed successfully',
                'transaction_id' => $tx->uuid,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
