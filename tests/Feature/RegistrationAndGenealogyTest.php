<?php

namespace Tests\Feature;

use App\Models\CompensationPlan;
use App\Models\Member;
use App\Models\Package;
use App\Models\User;
use App\Services\BinaryTreeService;
use App\Services\MemberRegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationAndGenealogyTest extends TestCase
{
    use RefreshDatabase;

    protected MemberRegistrationService $registrationService;
    protected BinaryTreeService $treeService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->registrationService = app(MemberRegistrationService::class);
        $this->treeService = app(BinaryTreeService::class);

        CompensationPlan::create([
            'name' => 'Default Plan',
            'code' => 'DEFAULT',
            'is_default' => true,
            'is_active' => true,
            'matching_percentage' => 10,
            'direct_referral_percentage' => 10,
        ]);
    }

    public function test_can_register_new_member_under_sponsor(): void
    {
        // Root
        $rootUser = User::factory()->create(['username' => 'corproot']);
        $root = Member::create(['user_id' => $rootUser->id, 'member_code' => 'BP-ROOT', 'status' => 'active']);
        $this->treeService->placeMember($root, null, null);

        // Register new member
        $member = $this->registrationService->register([
            'name' => 'Alice Green',
            'username' => 'alice_green',
            'email' => 'alice@test.com',
            'phone' => '+19999999999',
            'password' => 'password123',
            'transaction_pin' => '1234',
            'sponsor_code' => 'corproot',
            'placement_side' => 'left',
        ]);

        $this->assertNotNull($member);
        $this->assertEquals($root->id, $member->sponsor_id);
        $this->assertEquals($root->id, $member->placement_parent_id);
        $this->assertEquals('left', $member->placement_side);

        $pos = $member->binaryPosition;
        $this->assertNotNull($pos);
        $this->assertEquals(2, $pos->tree_depth);

        // Verify wallets initialized
        $this->assertDatabaseHas('wallets', ['member_id' => $member->id, 'type' => 'main']);
        $this->assertDatabaseHas('wallets', ['member_id' => $member->id, 'type' => 'income']);
        $this->assertDatabaseHas('wallets', ['member_id' => $member->id, 'type' => 'fund']);
    }
}
