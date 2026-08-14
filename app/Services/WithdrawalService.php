<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Member;
use App\Models\Setting;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class WithdrawalService
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Request a new withdrawal payout from the Income Wallet.
     */
    public function requestWithdrawal(
        Member $member,
        float $amount,
        string $payoutMethod,
        array $payoutDetails
    ): Withdrawal {
        $minWithdrawal = (float) Setting::get('min_withdrawal_amount', 20.00);
        $maxWithdrawal = (float) Setting::get('max_withdrawal_amount', 10000.00);
        $feePercent = (float) Setting::get('withdrawal_fee_percentage', 5.00);
        $taxPercent = (float) Setting::get('withdrawal_tax_percentage', 0.00);
        $requireKyc = (bool) Setting::get('withdrawal_require_kyc', false);

        if ($requireKyc && !$member->isKycVerified()) {
            throw new RuntimeException("KYC verification is required before requesting a withdrawal.");
        }

        if ($amount < $minWithdrawal) {
            throw new InvalidArgumentException("Minimum withdrawal amount is {$minWithdrawal}.");
        }

        if ($amount > $maxWithdrawal) {
            throw new InvalidArgumentException("Maximum single withdrawal amount is {$maxWithdrawal}.");
        }

        return DB::transaction(function () use (
            $member,
            $amount,
            $payoutMethod,
            $payoutDetails,
            $feePercent,
            $taxPercent
        ) {
            $fee = round($amount * ($feePercent / 100), 2);
            $tax = round($amount * ($taxPercent / 100), 2);
            $payable = $amount - ($fee + $tax);

            $incomeWallet = $member->getWallet('income');

            // Debit full amount from Income Wallet
            $debitTx = $this->walletService->debit(
                $member,
                'income',
                $amount,
                'withdrawal_request',
                "Withdrawal request via {$payoutMethod}.",
                'withdrawal',
                null
            );

            $withdrawal = Withdrawal::create([
                'uuid' => (string) Str::uuid(),
                'member_id' => $member->id,
                'wallet_id' => $incomeWallet->id,
                'amount' => $amount,
                'fee' => $fee,
                'tax_deduction' => $tax,
                'payable_amount' => $payable,
                'payout_method' => $payoutMethod,
                'payout_details' => $payoutDetails,
                'status' => 'requested',
                'requested_at' => now(),
            ]);

            $debitTx->update(['reference_id' => (string) $withdrawal->id]);

            AuditLog::log("withdrawal_requested", $withdrawal, null, [
                'amount' => $amount,
                'payable' => $payable,
                'method' => $payoutMethod,
            ]);

            return $withdrawal;
        });
    }

    /**
     * Approve a pending withdrawal.
     */
    public function approveWithdrawal(Withdrawal $withdrawal, User $admin, ?string $notes = null): Withdrawal
    {
        if ($withdrawal->status !== 'requested') {
            throw new RuntimeException("Only requested withdrawals can be approved.");
        }

        $withdrawal->update([
            'status' => 'approved',
            'admin_notes' => $notes,
            'processed_by' => $admin->id,
        ]);

        AuditLog::log("withdrawal_approved", $withdrawal);

        return $withdrawal;
    }

    /**
     * Reject a withdrawal and refund the amount back to the member's Income Wallet.
     */
    public function rejectWithdrawal(Withdrawal $withdrawal, User $admin, string $reason): Withdrawal
    {
        if (in_array($withdrawal->status, ['paid', 'rejected', 'cancelled'])) {
            throw new RuntimeException("This withdrawal has already been finalized.");
        }

        return DB::transaction(function () use ($withdrawal, $admin, $reason) {
            $member = $withdrawal->member;

            // Refund to member's income wallet
            $this->walletService->credit(
                $member,
                'income',
                (float) $withdrawal->amount,
                'withdrawal_refund',
                "Refund for rejected withdrawal #{$withdrawal->uuid}. Reason: {$reason}",
                'withdrawal',
                (string) $withdrawal->id
            );

            $withdrawal->update([
                'status' => 'rejected',
                'reject_reason' => $reason,
                'processed_by' => $admin->id,
                'processed_at' => now(),
            ]);

            AuditLog::log("withdrawal_rejected", $withdrawal, null, ['reason' => $reason]);

            return $withdrawal;
        });
    }

    /**
     * Mark withdrawal as Paid with payment transaction reference.
     */
    public function processPayout(Withdrawal $withdrawal, User $admin, string $transactionReference): Withdrawal
    {
        if (!in_array($withdrawal->status, ['approved', 'processing', 'requested'])) {
            throw new RuntimeException("Cannot payout a withdrawal in {$withdrawal->status} status.");
        }

        $withdrawal->update([
            'status' => 'paid',
            'transaction_reference' => $transactionReference,
            'processed_by' => $admin->id,
            'processed_at' => now(),
        ]);

        $withdrawal->member->increment('total_withdrawn', (float) $withdrawal->amount);

        AuditLog::log("withdrawal_paid", $withdrawal, null, ['tx_ref' => $transactionReference]);

        return $withdrawal;
    }
}
