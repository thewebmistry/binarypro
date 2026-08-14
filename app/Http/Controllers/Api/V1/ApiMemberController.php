<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiMemberController extends Controller
{
    public function dashboard(Request $request): JsonResponse
    {
        $member = $request->user()->member;
        if (!$member) {
            return response()->json(['success' => false, 'message' => 'Member profile not found'], 404);
        }

        $position = $member->binaryPosition;
        $mainWallet = $member->getWallet('main');
        $incomeWallet = $member->getWallet('income');
        $fundWallet = $member->getWallet('fund');

        return response()->json([
            'success' => true,
            'data' => [
                'member_code' => $member->member_code,
                'package' => $member->package?->name ?? 'Free',
                'rank' => $member->rank?->name ?? 'Member',
                'status' => $member->status,
                'kyc_status' => $member->kyc_status,
                'wallets' => [
                    'main' => (float) $mainWallet->balance,
                    'income' => (float) $incomeWallet->balance,
                    'fund' => (float) $fundWallet->balance,
                ],
                'binary_statistics' => [
                    'left_count' => $position?->left_count ?? 0,
                    'right_count' => $position?->right_count ?? 0,
                    'total_left_bv' => (float) ($position?->total_left_bv ?? 0),
                    'total_right_bv' => (float) ($position?->total_right_bv ?? 0),
                    'carry_forward_left' => (float) ($position?->carry_forward_left ?? 0),
                    'carry_forward_right' => (float) ($position?->carry_forward_right ?? 0),
                    'lifetime_matched_bv' => (float) ($position?->lifetime_matched_bv ?? 0),
                ],
                'financial_totals' => [
                    'total_earned' => (float) $member->total_earned,
                    'total_withdrawn' => (float) $member->total_withdrawn,
                ],
                'referrals' => [
                    'total_direct' => $member->sponsoredMembers()->count(),
                    'active_direct' => $member->sponsoredMembers()->where('status', 'active')->count(),
                ],
            ],
        ]);
    }
}
