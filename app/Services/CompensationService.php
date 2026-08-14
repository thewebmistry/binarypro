<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\BinaryPosition;
use App\Models\CommissionTransaction;
use App\Models\CompensationPlan;
use App\Models\Member;
use App\Models\Order;
use App\Models\Package;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CompensationService
{
    public function __construct(
        protected BinaryTreeService $binaryTreeService,
        protected WalletService $walletService
    ) {}

    /**
     * Process an approved package purchase or membership order.
     */
    public function processPackagePurchase(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $member = $order->member ?? Member::where('user_id', $order->user_id)->firstOrFail();
            $package = $order->package;

            if (!$package) {
                return;
            }

            // 1. Activate member & assign package
            $member->package_id = $package->id;
            $member->status = 'active';
            $member->activated_at = now();
            $member->personal_bv = (float) $member->personal_bv + (float) $package->bv;
            $member->personal_pv = (float) $member->personal_pv + (float) $package->pv;
            $member->save();

            // 2. Award Direct Referral Commission to Sponsor
            $this->calculateDirectReferralCommission($member, $package, $order);

            // 3. Propagate Business Volume (BV) up the Binary Tree
            $this->binaryTreeService->propagateVolume($member, (float) $package->bv, (float) $package->pv);

            // 4. Mark order as completed & paid
            $order->update([
                'payment_status' => 'paid',
                'order_status' => 'completed',
                'paid_at' => now(),
            ]);

            AuditLog::log("package_purchased", $order, null, [
                'member_id' => $member->id,
                'package_id' => $package->id,
                'bv' => $package->bv,
                'price' => $package->price,
            ]);
        });
    }

    /**
     * Calculate and credit Direct Referral Commission.
     */
    public function calculateDirectReferralCommission(Member $buyer, Package $package, Order $order): ?CommissionTransaction
    {
        $sponsor = $buyer->sponsor;
        if (!$sponsor || !$sponsor->isActive()) {
            return null;
        }

        $plan = CompensationPlan::getDefault();
        $rate = (float) ($package->direct_commission > 0
            ? $package->direct_commission
            : ($plan ? $plan->direct_referral_percentage : 10.00));

        $commissionAmount = $package->direct_commission_type === 'fixed'
            ? $rate
            : round(($package->price * ($rate / 100)), 2);

        if ($commissionAmount <= 0) {
            return null;
        }

        $idempotencyKey = "dir_comm_order_{$order->id}_sponsor_{$sponsor->id}";

        // Record Commission Transaction
        $commTx = CommissionTransaction::create([
            'uuid' => (string) Str::uuid(),
            'member_id' => $sponsor->id,
            'source_member_id' => $buyer->id,
            'order_id' => $order->id,
            'commission_type' => 'direct_referral',
            'amount' => $commissionAmount,
            'status' => 'settled',
            'calculation_cycle' => 'instant',
            'cycle_date' => now()->toDateString(),
            'metadata' => [
                'rate' => $rate,
                'package_id' => $package->id,
                'package_name' => $package->name,
                'buyer_code' => $buyer->member_code,
            ],
            'settled_at' => now(),
        ]);

        // Credit Sponsor Income Wallet
        $this->walletService->credit(
            $sponsor,
            'income',
            $commissionAmount,
            'direct_commission',
            "Direct referral commission from {$buyer->member_code} for package {$package->name}.",
            'commission_transaction',
            (string) $commTx->id,
            ['buyer_code' => $buyer->member_code],
            $idempotencyKey
        );

        return $commTx;
    }

    /**
     * Run binary matching payout calculation cycle.
     * Evaluates all active members, calculates matched pairs, daily capping, carry forward, and flushes.
     */
    public function runBinaryMatchingCycle(?string $cycleDate = null): array
    {
        $date = $cycleDate ? Carbon::parse($cycleDate) : Carbon::today();
        $dateStr = $date->toDateString();
        $cycleName = "cycle_" . $date->format('Y_m_d');

        $plan = CompensationPlan::getDefault();
        if (!$plan || !$plan->is_active) {
            return ['processed' => 0, 'total_payout' => 0, 'errors' => ['No active compensation plan found.']];
        }

        $positions = BinaryPosition::with(['member.user', 'member.package', 'member.rank'])
            ->where(function ($query) {
                $query->where('carry_forward_left', '>', 0)
                      ->where('carry_forward_right', '>', 0);
            })
            ->get();

        $processed = 0;
        $totalPayout = 0;

        foreach ($positions as $position) {
            $member = $position->member;
            if (!$member || !$member->isActive()) {
                continue;
            }

            // Check sponsor qualification if required: at least 1 direct referral in left and 1 in right
            if ($plan->require_sponsor_each_leg) {
                $hasLeftReferral = $member->sponsoredMembers()
                    ->where('placement_side', 'left')
                    ->where('status', 'active')
                    ->exists();

                $hasRightReferral = $member->sponsoredMembers()
                    ->where('placement_side', 'right')
                    ->where('status', 'active')
                    ->exists();

                if (!$hasLeftReferral || !$hasRightReferral) {
                    continue; // Not binary qualified yet
                }
            }

            $tx = $this->calculateMemberMatching($member, $position, $plan, $dateStr, $cycleName);
            if ($tx) {
                $processed++;
                $totalPayout += (float) $tx->amount;
            }
        }

        return [
            'cycle' => $cycleName,
            'date' => $dateStr,
            'processed' => $processed,
            'total_payout' => $totalPayout,
        ];
    }

    /**
     * Calculate binary matching commission for an individual member for a specific cycle.
     */
    public function calculateMemberMatching(
        Member $member,
        BinaryPosition $position,
        CompensationPlan $plan,
        string $dateStr,
        string $cycleName
    ): ?CommissionTransaction {
        return DB::transaction(function () use ($member, $position, $plan, $dateStr, $cycleName) {
            $lockedPosition = BinaryPosition::where('id', $position->id)->lockForUpdate()->first();
            $leftBv = (float) $lockedPosition->carry_forward_left;
            $rightBv = (float) $lockedPosition->carry_forward_right;

            $minVolume = (float) $plan->min_matching_volume;
            if ($leftBv < $minVolume || $rightBv < $minVolume) {
                return null;
            }

            // Matching calculation:
            // For 1:1 ratio:
            $matchedBv = min($leftBv, $rightBv);
            $matchingPercentage = (float) $plan->matching_percentage;
            $grossCommission = round($matchedBv * ($matchingPercentage / 100), 2);

            if ($grossCommission <= 0) {
                return null;
            }

            // Determine Daily Capping from Package (or Plan default)
            $dailyCap = (float) ($member->package?->daily_capping > 0
                ? $member->package->daily_capping
                : $plan->daily_cap_amount);

            // Check today's already earned matching commissions
            $todayEarned = (float) CommissionTransaction::where('member_id', $member->id)
                ->where('commission_type', 'binary_matching')
                ->where('cycle_date', $dateStr)
                ->sum('amount');

            $remainingCap = max(0, $dailyCap - $todayEarned);
            $netCommission = min($grossCommission, $remainingCap);

            // Calculate new carry forwards
            $newCarryLeft = $leftBv - $matchedBv;
            $newCarryRight = $rightBv - $matchedBv;
            $flushedBv = 0.00;

            // Apply flush percentage if enabled
            if ($plan->flush_percentage > 0) {
                $flushRate = (float) $plan->flush_percentage / 100;
                $flushLeft = $newCarryLeft * $flushRate;
                $flushRight = $newCarryRight * $flushRate;
                $flushedBv = $flushLeft + $flushRight;

                $newCarryLeft -= $flushLeft;
                $newCarryRight -= $flushRight;
            }

            // Update position
            $lockedPosition->update([
                'carry_forward_left' => $newCarryLeft,
                'carry_forward_right' => $newCarryRight,
                'lifetime_matched_bv' => (float) $lockedPosition->lifetime_matched_bv + $matchedBv,
                'last_matched_at' => now(),
            ]);

            // Save Commission Transaction
            $commTx = CommissionTransaction::create([
                'uuid' => (string) Str::uuid(),
                'member_id' => $member->id,
                'commission_type' => 'binary_matching',
                'amount' => $netCommission,
                'matched_bv_left' => $matchedBv,
                'matched_bv_right' => $matchedBv,
                'carry_forward_left' => $newCarryLeft,
                'carry_forward_right' => $newCarryRight,
                'flushed_bv' => $flushedBv,
                'status' => 'settled',
                'calculation_cycle' => $cycleName,
                'cycle_date' => $dateStr,
                'metadata' => [
                    'gross_commission' => $grossCommission,
                    'daily_cap' => $dailyCap,
                    'matched_bv' => $matchedBv,
                    'matching_rate' => $matchingPercentage,
                ],
                'settled_at' => now(),
            ]);

            // Settle to Income Wallet
            if ($netCommission > 0) {
                $this->walletService->credit(
                    $member,
                    'income',
                    $netCommission,
                    'binary_matching',
                    "Binary matching commission for cycle {$dateStr}. Matched BV: {$matchedBv}.",
                    'commission_transaction',
                    (string) $commTx->id,
                    ['cycle' => $cycleName, 'matched_bv' => $matchedBv],
                    "binary_match_{$member->id}_{$dateStr}"
                );
            }

            return $commTx;
        });
    }

    /**
     * Reverse commissions for a refunded or cancelled order.
     */
    public function reverseCommissionForOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $commissions = CommissionTransaction::where('order_id', $order->id)
                ->where('status', 'settled')
                ->get();

            foreach ($commissions as $comm) {
                $member = $comm->member;
                if ($member && $comm->amount > 0) {
                    $this->walletService->debit(
                        $member,
                        'income',
                        (float) $comm->amount,
                        'reversal',
                        "Commission reversal for cancelled order #{$order->order_number}.",
                        'order',
                        (string) $order->id
                    );
                }

                $comm->update(['status' => 'reversed']);
            }
        });
    }
}
