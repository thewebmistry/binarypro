<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Member;
use App\Models\MemberRank;
use App\Models\Rank;
use Illuminate\Support\Facades\DB;

class RankService
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Evaluate and award eligible ranks for a specific member.
     */
    public function evaluateRanksForMember(Member $member): ?Rank
    {
        $position = $member->binaryPosition;
        if (!$position) {
            return null;
        }

        $leftBv = (float) $position->total_left_bv;
        $rightBv = (float) $position->total_right_bv;
        $personalBv = (float) $member->personal_bv;

        $directActiveCount = $member->sponsoredMembers()
            ->where('status', 'active')
            ->count();

        // Get all active ranks higher than current rank
        $currentLevel = $member->rank?->level ?? 0;
        $eligibleRanks = Rank::where('status', 'active')
            ->where('level', '>', $currentLevel)
            ->where('min_personal_bv', '<=', $personalBv)
            ->where('min_left_bv', '<=', $leftBv)
            ->where('min_right_bv', '<=', $rightBv)
            ->where('min_direct_active', '<=', $directActiveCount)
            ->orderBy('level', 'desc')
            ->get();

        if ($eligibleRanks->isEmpty()) {
            return null;
        }

        $highestRank = $eligibleRanks->first();

        DB::transaction(function () use ($member, $highestRank) {
            $member->update(['rank_id' => $highestRank->id]);

            $memberRank = MemberRank::firstOrCreate(
                ['member_id' => $member->id, 'rank_id' => $highestRank->id],
                ['achieved_at' => now(), 'reward_claimed' => false]
            );

            // If rank has bonus amount, credit to Income Wallet
            if ($highestRank->bonus_amount > 0 && !$memberRank->reward_claimed) {
                $this->walletService->credit(
                    $member,
                    'income',
                    (float) $highestRank->bonus_amount,
                    'rank_bonus',
                    "Rank achievement bonus for achieving {$highestRank->name} rank.",
                    'rank',
                    (string) $highestRank->id,
                    ['rank_name' => $highestRank->name],
                    "rank_bonus_{$member->id}_{$highestRank->id}"
                );

                $memberRank->update([
                    'reward_claimed' => true,
                    'reward_claimed_at' => now(),
                ]);
            }

            AuditLog::log("rank_achieved", $member, null, [
                'rank_id' => $highestRank->id,
                'rank_name' => $highestRank->name,
                'bonus' => $highestRank->bonus_amount,
            ]);
        });

        return $highestRank;
    }

    /**
     * Run rank evaluation across all active members.
     */
    public function evaluateAllRanks(): int
    {
        $members = Member::with(['binaryPosition', 'rank', 'sponsoredMembers'])
            ->where('status', 'active')
            ->get();

        $promotedCount = 0;
        foreach ($members as $member) {
            $rank = $this->evaluateRanksForMember($member);
            if ($rank) {
                $promotedCount++;
            }
        }

        return $promotedCount;
    }
}
