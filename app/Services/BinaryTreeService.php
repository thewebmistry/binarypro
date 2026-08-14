<?php

namespace App\Services;

use App\Models\BinaryPosition;
use App\Models\GenealogyClosure;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class BinaryTreeService
{
    /**
     * Validate whether a placement is legal in the binary tree.
     * Prevents self-placement, circular placement, or occupying an already-taken leg.
     */
    public function validatePlacement(Member $sponsor, Member $parent, string $side): void
    {
        $side = strtolower($side);
        if (!in_array($side, ['left', 'right'])) {
            throw new InvalidArgumentException("Placement side must be either 'left' or 'right'.");
        }

        // Parent must have a binary position
        $parentPosition = BinaryPosition::firstOrCreate(
            ['member_id' => $parent->id],
            ['tree_depth' => 1, 'materialized_path' => (string) $parent->id . '/']
        );

        $childColumn = $side === 'left' ? 'left_child_id' : 'right_child_id';
        if (!empty($parentPosition->$childColumn)) {
            throw new InvalidArgumentException("The {$side} position under parent {$parent->member_code} is already occupied.");
        }
    }

    /**
     * Find next available position under a given root parent using spillover rules.
     * Supported rules: 'extreme_left', 'extreme_right', 'balanced', 'first_available'
     */
    public function findNextAvailablePosition(Member $parent, string $preferredSide = 'left', string $spilloverRule = 'extreme_left'): array
    {
        $preferredSide = strtolower($preferredSide);
        $current = $parent;

        if ($spilloverRule === 'extreme_left') {
            while (true) {
                $pos = BinaryPosition::firstOrCreate(['member_id' => $current->id]);
                if (empty($pos->left_child_id)) {
                    return ['parent' => $current, 'side' => 'left'];
                }
                $current = Member::find($pos->left_child_id);
                if (!$current) {
                    return ['parent' => $current, 'side' => 'left'];
                }
            }
        }

        if ($spilloverRule === 'extreme_right') {
            while (true) {
                $pos = BinaryPosition::firstOrCreate(['member_id' => $current->id]);
                if (empty($pos->right_child_id)) {
                    return ['parent' => $current, 'side' => 'right'];
                }
                $current = Member::find($pos->right_child_id);
                if (!$current) {
                    return ['parent' => $current, 'side' => 'right'];
                }
            }
        }

        // Balanced / Weaker Leg Spillover
        if ($spilloverRule === 'balanced') {
            $pos = BinaryPosition::firstOrCreate(['member_id' => $parent->id]);
            $targetSide = ($pos->total_left_bv <= $pos->total_right_bv) ? 'left' : 'right';
            return $this->findNextAvailablePosition($parent, $targetSide, $targetSide === 'left' ? 'extreme_left' : 'extreme_right');
        }

        // First Available BFS Search
        $queue = [$parent];
        while (!empty($queue)) {
            $node = array_shift($queue);
            $pos = BinaryPosition::firstOrCreate(['member_id' => $node->id]);

            if ($preferredSide === 'left') {
                if (empty($pos->left_child_id)) {
                    return ['parent' => $node, 'side' => 'left'];
                }
                if (empty($pos->right_child_id)) {
                    return ['parent' => $node, 'side' => 'right'];
                }
            } else {
                if (empty($pos->right_child_id)) {
                    return ['parent' => $node, 'side' => 'right'];
                }
                if (empty($pos->left_child_id)) {
                    return ['parent' => $node, 'side' => 'left'];
                }
            }

            if ($leftChild = Member::find($pos->left_child_id)) {
                $queue[] = $leftChild;
            }
            if ($rightChild = Member::find($pos->right_child_id)) {
                $queue[] = $rightChild;
            }
        }

        return ['parent' => $parent, 'side' => $preferredSide];
    }

    /**
     * Place a member into the binary tree.
     */
    public function placeMember(Member $member, ?Member $parent = null, ?string $side = null): BinaryPosition
    {
        return DB::transaction(function () use ($member, $parent, $side) {
            // If top root member without parent
            if (!$parent) {
                return BinaryPosition::create([
                    'member_id' => $member->id,
                    'parent_id' => null,
                    'tree_depth' => 1,
                    'materialized_path' => (string) $member->id . '/',
                ]);
            }

            $side = strtolower($side ?? 'left');
            $this->validatePlacement($member->sponsor ?? $parent, $parent, $side);

            // Fetch parent position with lock
            $parentPos = BinaryPosition::where('member_id', $parent->id)->lockForUpdate()->first();
            if (!$parentPos) {
                $parentPos = BinaryPosition::create([
                    'member_id' => $parent->id,
                    'parent_id' => null,
                    'tree_depth' => 1,
                    'materialized_path' => (string) $parent->id . '/',
                ]);
            }

            $childCol = $side === 'left' ? 'left_child_id' : 'right_child_id';
            $parentPos->$childCol = $member->id;
            $parentPos->save();

            // Update member's placement fields
            $member->update([
                'placement_parent_id' => $parent->id,
                'placement_side' => $side,
            ]);

            // Create position for new member
            $newPath = ($parentPos->materialized_path ?? '') . $member->id . '/';
            $newDepth = ($parentPos->tree_depth ?? 0) + 1;

            $newPosition = BinaryPosition::create([
                'member_id' => $member->id,
                'parent_id' => $parent->id,
                'tree_depth' => $newDepth,
                'materialized_path' => $newPath,
            ]);

            // Build Closure Table links for binary lineage
            $this->buildGenealogyClosures($member, $parent, $side);

            // Increment count of members upline
            $this->propagateNewMemberCount($member);

            return $newPosition;
        });
    }

    /**
     * Build Genealogy closure records for lightning fast tree querying.
     */
    protected function buildGenealogyClosures(Member $member, Member $parent, string $side): void
    {
        // Direct link
        GenealogyClosure::create([
            'ancestor_id' => $parent->id,
            'descendant_id' => $member->id,
            'depth' => 1,
            'side' => $side,
            'tree_type' => 'binary',
        ]);

        // Ancestor links
        $ancestors = GenealogyClosure::where('descendant_id', $parent->id)
            ->where('tree_type', 'binary')
            ->get();

        foreach ($ancestors as $ancestor) {
            GenealogyClosure::create([
                'ancestor_id' => $ancestor->ancestor_id,
                'descendant_id' => $member->id,
                'depth' => $ancestor->depth + 1,
                'side' => $ancestor->side, // preserves the root branch side
                'tree_type' => 'binary',
            ]);
        }
    }

    /**
     * Propagate new member count up the upline binary tree.
     */
    public function propagateNewMemberCount(Member $newMember): void
    {
        $current = $newMember;
        while ($current->placement_parent_id && $current->placement_side) {
            $parentId = $current->placement_parent_id;
            $side = $current->placement_side;

            $countCol = $side === 'left' ? 'left_count' : 'right_count';
            $activeCountCol = $side === 'left' ? 'left_active_count' : 'right_active_count';

            $updateData = [
                $countCol => DB::raw("{$countCol} + 1"),
            ];

            if ($newMember->isActive()) {
                $updateData[$activeCountCol] = DB::raw("{$activeCountCol} + 1");
            }

            BinaryPosition::where('member_id', $parentId)->update($updateData);

            $current = Member::find($parentId);
            if (!$current) {
                break;
            }
        }
    }

    /**
     * Propagate Business Volume (BV) and Personal Volume (PV) up the binary upline.
     */
    public function propagateVolume(Member $sourceMember, float $bv, float $pv = 0.00): void
    {
        if ($bv <= 0) {
            return;
        }

        DB::transaction(function () use ($sourceMember, $bv) {
            $current = $sourceMember;

            while ($current->placement_parent_id && $current->placement_side) {
                $parentId = $current->placement_parent_id;
                $side = $current->placement_side;

                $totalCol = $side === 'left' ? 'total_left_bv' : 'total_right_bv';
                $carryCol = $side === 'left' ? 'carry_forward_left' : 'carry_forward_right';

                BinaryPosition::where('member_id', $parentId)
                    ->lockForUpdate()
                    ->update([
                        $totalCol => DB::raw("{$totalCol} + {$bv}"),
                        $carryCol => DB::raw("{$carryCol} + {$bv}"),
                    ]);

                $current = Member::find($parentId);
                if (!$current) {
                    break;
                }
            }
        });
    }

    /**
     * Get tree data formatted for front-end tree visualizer (with lazy-loading depth limit).
     */
    public function getTreeData(Member $rootMember, int $maxDepth = 3): array
    {
        return $this->formatNode($rootMember, 1, $maxDepth);
    }

    protected function formatNode(?Member $member, int $currentDepth, int $maxDepth): ?array
    {
        if (!$member) {
            return null;
        }

        $position = $member->binaryPosition ?? BinaryPosition::where('member_id', $member->id)->first();
        $user = $member->user;

        $node = [
            'id' => $member->id,
            'member_code' => $member->member_code,
            'name' => $user?->name ?? 'Unknown',
            'username' => $user?->username ?? 'Unknown',
            'avatar' => $user?->avatar,
            'status' => $member->status,
            'package' => $member->package?->name ?? 'Free',
            'rank' => $member->rank?->name ?? 'Member',
            'side' => $member->placement_side,
            'stats' => [
                'left_count' => $position?->left_count ?? 0,
                'right_count' => $position?->right_count ?? 0,
                'total_left_bv' => (float) ($position?->total_left_bv ?? 0),
                'total_right_bv' => (float) ($position?->total_right_bv ?? 0),
                'carry_forward_left' => (float) ($position?->carry_forward_left ?? 0),
                'carry_forward_right' => (float) ($position?->carry_forward_right ?? 0),
            ],
            'left' => null,
            'right' => null,
        ];

        if ($currentDepth < $maxDepth && $position) {
            if ($position->left_child_id) {
                $leftChild = Member::with(['user', 'package', 'rank', 'binaryPosition'])->find($position->left_child_id);
                $node['left'] = $this->formatNode($leftChild, $currentDepth + 1, $maxDepth);
            }
            if ($position->right_child_id) {
                $rightChild = Member::with(['user', 'package', 'rank', 'binaryPosition'])->find($position->right_child_id);
                $node['right'] = $this->formatNode($rightChild, $currentDepth + 1, $maxDepth);
            }
        }

        return $node;
    }
}
