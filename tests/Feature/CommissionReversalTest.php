<?php

namespace Tests\Feature;

use App\Models\CompensationPlan;
use App\Models\Member;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use App\Services\BinaryTreeService;
use App\Services\CompensationService;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommissionReversalTest extends TestCase
{
    use RefreshDatabase;

    protected CompensationService $compensationService;
    protected BinaryTreeService $treeService;
    protected WalletService $walletService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->compensationService = app(CompensationService::class);
        $this->treeService = app(BinaryTreeService::class);
        $this->walletService = app(WalletService::class);

        CompensationPlan::create([
            'name' => 'Default Binary Plan',
            'code' => 'DEFAULT',
            'is_default' => true,
            'is_active' => true,
            'direct_referral_percentage' => 10.00,
        ]);
    }

    public function test_direct_commission_awarded_and_reversed_on_refund(): void
    {
        // 1. Sponsor (Root)
        $sponsorUser = User::factory()->create(['name' => 'Sponsor']);
        $sponsor = Member::create(['user_id' => $sponsorUser->id, 'member_code' => 'BP-SPON', 'status' => 'active']);
        $this->treeService->placeMember($sponsor, null, null);

        // 2. Buyer (Sponsored by Sponsor)
        $buyerUser = User::factory()->create(['name' => 'Buyer']);
        $buyer = Member::create(['user_id' => $buyerUser->id, 'member_code' => 'BP-BUYER', 'sponsor_id' => $sponsor->id, 'status' => 'active']);
        $this->treeService->placeMember($buyer, $sponsor, 'left');

        // Package: $500 price, 10% direct = $50 commission
        $pkg = Package::create([
            'name' => 'Gold Package',
            'slug' => 'gold-pkg',
            'price' => 500.00,
            'bv' => 500.00,
            'pv' => 500.00,
            'direct_commission' => 10.00,
            'direct_commission_type' => 'percentage',
            'status' => 'active',
        ]);

        $order = Order::create([
            'order_number' => 'ORD-TEST-1',
            'user_id' => $buyerUser->id,
            'package_id' => $pkg->id,
            'subtotal' => 500.00,
            'total_amount' => 500.00,
            'total_bv' => 500.00,
            'total_pv' => 500.00,
            'payment_method' => 'wallet',
        ]);

        // Process purchase: should activate buyer, award $50 direct commission to sponsor, and propagate BV
        $this->compensationService->processPackagePurchase($order);

        $sponsorIncome = $sponsor->getWallet('income');
        $this->assertEquals(50.00, (float) $sponsorIncome->balance);
        $this->assertDatabaseHas('commission_transactions', ['member_id' => $sponsor->id, 'amount' => 50.00, 'status' => 'settled']);

        // Now reverse order
        $this->compensationService->reverseCommissionForOrder($order);

        $sponsorIncome->refresh();
        $this->assertEquals(0.00, (float) $sponsorIncome->balance);
        $this->assertDatabaseHas('commission_transactions', ['member_id' => $sponsor->id, 'status' => 'reversed']);
    }
}
