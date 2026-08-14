<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\WithdrawalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiWithdrawalController extends Controller
{
    public function __construct(
        protected WithdrawalService $withdrawalService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $member = $request->user()->member;
        $withdrawals = $member->withdrawals()->orderBy('id', 'desc')->paginate(20);

        return response()->json([
            'success' => true,
            'withdrawals' => $withdrawals,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payout_method' => ['required', 'in:bank_transfer,crypto_usdt,upi,manual'],
            'payout_details' => ['required', 'array'],
        ]);

        $member = $request->user()->member;

        try {
            $withdrawal = $this->withdrawalService->requestWithdrawal(
                $member,
                (float) $validated['amount'],
                $validated['payout_method'],
                $validated['payout_details']
            );

            return response()->json([
                'success' => true,
                'message' => 'Withdrawal requested successfully',
                'withdrawal' => $withdrawal,
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
