<?php

namespace Tests\Unit;

use App\Models\BinaryPosition;
use App\Models\Member;
use App\Models\User;
use App\Services\BinaryTreeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BinaryTreeServiceTest extends TestCase
{
    use RefreshDatabase;

    protected BinaryTreeService $treeService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->treeService = app(BinaryTreeService::class);
    }

    public function test_can_place_root_and_children_correctly(): void
    {
        // Root User
        $rootUser = User::factory()->create(['name' => 'Root User', 'username' => 'root_test', 'email' => 'root@test.com']);
        $root = Member::create(['user_id' => $rootUser->id, 'member_code' => 'BP-1000', 'status' => 'active']);
        $this->treeService->placeMember($root, null, null);

        $rootPos = BinaryPosition::where('member_id', $root->id)->first();
        $this->assertNotNull($rootPos);
        $this->assertEquals(1, $rootPos->tree_depth);

        // Left Child
        $leftUser = User::factory()->create(['name' => 'Left User', 'username' => 'left_test', 'email' => 'left@test.com']);
        $left = Member::create(['user_id' => $leftUser->id, 'member_code' => 'BP-1001', 'sponsor_id' => $root->id, 'status' => 'active']);
        $this->treeService->placeMember($left, $root, 'left');

        $rootPos->refresh();
        $this->assertEquals($left->id, $rootPos->left_child_id);
        $this->assertEquals(1, $rootPos->left_count);

        // Right Child
        $rightUser = User::factory()->create(['name' => 'Right User', 'username' => 'right_test', 'email' => 'right@test.com']);
        $right = Member::create(['user_id' => $rightUser->id, 'member_code' => 'BP-1002', 'sponsor_id' => $root->id, 'status' => 'active']);
        $this->treeService->placeMember($right, $root, 'right');

        $rootPos->refresh();
        $this->assertEquals($right->id, $rootPos->right_child_id);
        $this->assertEquals(1, $rootPos->right_count);
    }

    public function test_cannot_place_on_occupied_leg(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $rootUser = User::factory()->create();
        $root = Member::create(['user_id' => $rootUser->id, 'member_code' => 'BP-2000']);
        $this->treeService->placeMember($root, null, null);

        $u1 = User::factory()->create();
        $m1 = Member::create(['user_id' => $u1->id, 'member_code' => 'BP-2001']);
        $this->treeService->placeMember($m1, $root, 'left');

        $u2 = User::factory()->create();
        $m2 = Member::create(['user_id' => $u2->id, 'member_code' => 'BP-2002']);
        // Trying to place on left again must throw InvalidArgumentException
        $this->treeService->placeMember($m2, $root, 'left');
    }

    public function test_volume_propagates_upline_correctly(): void
    {
        $rootUser = User::factory()->create();
        $root = Member::create(['user_id' => $rootUser->id, 'member_code' => 'BP-3000', 'status' => 'active']);
        $this->treeService->placeMember($root, null, null);

        $leftUser = User::factory()->create();
        $left = Member::create(['user_id' => $leftUser->id, 'member_code' => 'BP-3001', 'sponsor_id' => $root->id, 'status' => 'active']);
        $this->treeService->placeMember($left, $root, 'left');

        $childUser = User::factory()->create();
        $child = Member::create(['user_id' => $childUser->id, 'member_code' => 'BP-3002', 'sponsor_id' => $left->id, 'status' => 'active']);
        $this->treeService->placeMember($child, $left, 'left');

        // Propagate 500 BV from bottom child
        $this->treeService->propagateVolume($child, 500.00);

        $leftPos = BinaryPosition::where('member_id', $left->id)->first();
        $rootPos = BinaryPosition::where('member_id', $root->id)->first();

        $this->assertEquals(500.00, (float) $leftPos->total_left_bv);
        $this->assertEquals(500.00, (float) $leftPos->carry_forward_left);
        $this->assertEquals(500.00, (float) $rootPos->total_left_bv);
        $this->assertEquals(500.00, (float) $rootPos->carry_forward_left);
    }
}
