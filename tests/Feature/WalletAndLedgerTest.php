<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WalletAndLedgerTest extends TestCase
{
    use RefreshDatabase;

    protected WalletService $walletService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->walletService = app(WalletService::class);
    }

    public function test_credit_and_debit_updates_ledger_immutably(): void
    {
        $user = User::factory()->create();
        $member = Member::create(['user_id' => $user->id, 'member_code' => 'BP-W1', 'status' => 'active']);

        // 1. Credit $500
        $creditTx = $this->walletService->credit($member, 'main', 500.00, 'manual_credit', 'Test Credit');
        $this->assertEquals(0.00, (float) $creditTx->balance_before);
        $this->assertEquals(500.00, (float) $creditTx->balance_after);

        $mainWallet = $member->getWallet('main');
        $this->assertEquals(500.00, (float) $mainWallet->balance);

        // 2. Debit $200
        $debitTx = $this->walletService->debit($member, 'main', 200.00, 'manual_debit', 'Test Debit');
        $this->assertEquals(500.00, (float) $debitTx->balance_before);
        $this->assertEquals(300.00, (float) $debitTx->balance_after);

        $mainWallet->refresh();
        $this->assertEquals(300.00, (float) $mainWallet->balance);
    }

    public function test_cannot_debit_more_than_available_balance(): void
    {
        $this->expectException(\RuntimeException::class);

        $user = User::factory()->create();
        $member = Member::create(['user_id' => $user->id, 'member_code' => 'BP-W2', 'status' => 'active']);

        $this->walletService->credit($member, 'main', 50.00, 'deposit', 'Deposit');
        // Attempt to debit $100 from $50 balance must fail
        $this->walletService->debit($member, 'main', 100.00, 'withdrawal', 'Overdraft attempt');
    }

    public function test_member_to_member_fund_transfer_success(): void
    {
        $u1 = User::factory()->create(['transaction_pin' => Hash::make('1234')]);
        $sender = Member::create(['user_id' => $u1->id, 'member_code' => 'BP-SEND', 'status' => 'active']);

        $u2 = User::factory()->create();
        $receiver = Member::create(['user_id' => $u2->id, 'member_code' => 'BP-RECV', 'status' => 'active']);

        // Fund sender with $200
        $this->walletService->credit($sender, 'fund', 200.00, 'deposit', 'Fund deposit');

        // Transfer $80 to receiver
        $this->walletService->transferBetweenMembers($sender, $receiver, 80.00, '1234', 'Gift payment');

        $senderFund = $sender->getWallet('fund');
        $receiverFund = $receiver->getWallet('fund');

        $this->assertEquals(120.00, (float) $senderFund->balance);
        $this->assertEquals(80.00, (float) $receiverFund->balance);
    }
}
