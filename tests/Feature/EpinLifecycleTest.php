<?php

namespace Tests\Feature;

use App\Models\Epin;
use App\Models\Member;
use App\Models\Package;
use App\Models\User;
use App\Services\EpinService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EpinLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected EpinService $epinService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->epinService = app(EpinService::class);
    }

    public function test_epin_generation_transfer_and_redemption(): void
    {
        $pkg = Package::create([
            'name' => 'Silver Pro',
            'slug' => 'silver-pro',
            'price' => 250.00,
            'bv' => 250.00,
            'status' => 'active',
        ]);

        $u1 = User::factory()->create();
        $member1 = Member::create(['user_id' => $u1->id, 'member_code' => 'BP-EP1', 'status' => 'active']);

        $u2 = User::factory()->create();
        $member2 = Member::create(['user_id' => $u2->id, 'member_code' => 'BP-EP2', 'status' => 'active']);

        // 1. Generate E-PIN owned by member1
        $epins = $this->epinService->generateEpins($pkg, 1, $u1, $member1);
        $this->assertCount(1, $epins);
        $epin = $epins[0];
        $this->assertEquals('available', $epin->status);
        $this->assertEquals($member1->id, $epin->owner_id);

        // 2. Transfer E-PIN from member1 to member2
        $transferred = $this->epinService->transferEpin($epin, $member1, $member2, 'Gift for team member');
        $this->assertTrue($transferred);

        $epin->refresh();
        $this->assertEquals($member2->id, $epin->owner_id);
        $this->assertDatabaseHas('epin_transfers', ['from_member_id' => $member1->id, 'to_member_id' => $member2->id]);

        // 3. Redeem E-PIN by member2
        $redeemed = $this->epinService->redeemEpin($epin->code, $member2);
        $this->assertEquals('used', $redeemed->status);
        $this->assertEquals($member2->id, $redeemed->used_by_id);
    }
}
