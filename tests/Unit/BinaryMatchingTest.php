<?php

namespace Tests\Unit;

use App\Models\BinaryPosition;
use App\Models\CompensationPlan;
use App\Models\Member;
use App\Models\Package;
use App\Models\User;
use App\Services\BinaryTreeService;
use App\Services\CompensationService;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BinaryMatchingTest extends TestCase
{
    use RefreshDatabase;

    protected CompensationService $compensationService;
    protected BinaryTreeService $treeService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->compensationService = app(CompensationService::class);
        $this->treeService = app(BinaryTreeService::class);

        CompensationPlan::create([
            'name' => 'Test Binary Plan',
            'code' => 'TEST_BINARY',
            'is_default' => true,
            'is_active' => true,
            'pair_ratio' => '1:1',
            'matching_percentage' => 10.00,
            'min_matching_volume' => 100.00,
            'daily_cap_amount' => 1000.00,
            'carry_forward_enabled' => true,
            'flush_percentage' => 0.00,
            'direct_referral_percentage' => 10.00,
            'require_sponsor_each_leg' => false,
            'require_active_package' => false,
        ]);
    }

    public function test_unequal_volume_matching_and_carry_forward(): void
    {
        $user = User::factory()->create();
        $member = Member::create(['user_id' => $user->id, 'member_code' => 'BP-999', 'status' => 'active']);
        $this->treeService->placeMember($member, null, null);

        $pos = BinaryPosition::where('member_id', $member->id)->first();
        $pos->update([
            'carry_forward_left' => 1000.00,
            'carry_forward_right' => 400.00,
            'total_left_bv' => 1000.00,
            'total_right_bv' => 400.00,
        ]);

        $plan = CompensationPlan::getDefault();
        $tx = $this->compensationService->calculateMemberMatching($member, $pos, $plan, now()->toDateString(), 'test_cycle');

        $this->assertNotNull($tx);
        // 400 matched at 10% = 40.00
        $this->assertEquals(40.00, (float) $tx->amount);
        $this->assertEquals(400.00, (float) $tx->matched_bv_left);

        $pos->refresh();
        $this->assertEquals(600.00, (float) $pos->carry_forward_left);
        $this->assertEquals(0.00, (float) $pos->carry_forward_right);

        $incomeWallet = $member->getWallet('income');
        $this->assertEquals(40.00, (float) $incomeWallet->balance);
    }

    public function test_daily_capping_limit_enforced(): void
    {
        $pkg = Package::create([
            'name' => 'Capped Package',
            'slug' => 'capped-pack',
            'price' => 100,
            'bv' => 100,
            'daily_capping' => 50.00, // Capped at $50/day
            'status' => 'active',
        ]);

        $user = User::factory()->create();
        $member = Member::create(['user_id' => $user->id, 'member_code' => 'BP-CAP', 'package_id' => $pkg->id, 'status' => 'active']);
        $this->treeService->placeMember($member, null, null);

        $pos = BinaryPosition::where('member_id', $member->id)->first();
        // 1000 BV on both sides would normally yield $100 commission at 10%
        $pos->update([
            'carry_forward_left' => 1000.00,
            'carry_forward_right' => 1000.00,
        ]);

        $plan = CompensationPlan::getDefault();
        $tx = $this->compensationService->calculateMemberMatching($member, $pos, $plan, now()->toDateString(), 'test_cycle_cap');

        // Must be capped at $50.00 instead of $100.00
        $this->assertEquals(50.00, (float) $tx->amount);

        $incomeWallet = $member->getWallet('income');
        $this->assertEquals(50.00, (float) $incomeWallet->balance);
    }
}
