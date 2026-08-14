<?php

namespace Tests\Feature;

use App\Models\CompensationPlan;
use App\Models\Member;
use App\Models\User;
use App\Services\BinaryTreeService;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        CompensationPlan::create([
            'name' => 'Default Plan',
            'code' => 'DEFAULT',
            'is_default' => true,
            'is_active' => true,
        ]);
    }

    public function test_can_login_via_api_and_retrieve_token(): void
    {
        $user = User::factory()->create([
            'username' => 'apitestuser',
            'password' => Hash::make('password123'),
            'status' => 'active',
            'role' => 'member',
        ]);

        $member = Member::create([
            'user_id' => $user->id,
            'member_code' => 'BP-API1',
            'status' => 'active',
        ]);
        app(BinaryTreeService::class)->placeMember($member, null, null);

        $response = $this->postJson('/api/v1/auth/login', [
            'login' => 'apitestuser',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['success', 'token', 'user']);

        $token = $response->json('token');

        // Test Authenticated Me endpoint
        $meResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/auth/me');

        $meResponse->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonPath('member.member_code', 'BP-API1');
    }

    public function test_can_fetch_wallet_balances_via_api(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password123')]);
        $member = Member::create(['user_id' => $user->id, 'member_code' => 'BP-API2', 'status' => 'active']);
        app(BinaryTreeService::class)->placeMember($member, null, null);
        app(WalletService::class)->credit($member, 'main', 250.00, 'deposit', 'Deposit');

        $token = $user->createToken('test_token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/wallets');

        $response->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonPath('wallets.main', 250);
    }
}
