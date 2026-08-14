<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Member;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class WalletService
{
    /**
     * Credit funds to a member's wallet atomically.
     */
    public function credit(
        Member $member,
        string $walletType,
        float $amount,
        string $category,
        string $description,
        ?string $referenceType = null,
        ?string $referenceId = null,
        ?array $metadata = null,
        ?string $idempotencyKey = null
    ): WalletTransaction {
        if ($amount <= 0) {
            throw new InvalidArgumentException("Credit amount must be greater than zero.");
        }

        return DB::transaction(function () use (
            $member,
            $walletType,
            $amount,
            $category,
            $description,
            $referenceType,
            $referenceId,
            $metadata,
            $idempotencyKey
        ) {
            if ($idempotencyKey) {
                $existing = WalletTransaction::where('idempotency_key', $idempotencyKey)->first();
                if ($existing) {
                    return $existing;
                }
            }

            // Lock wallet row
            $wallet = Wallet::where('member_id', $member->id)
                ->where('type', $walletType)
                ->lockForUpdate()
                ->first();

            if (!$wallet) {
                $wallet = Wallet::create([
                    'member_id' => $member->id,
                    'type' => $walletType,
                    'balance' => 0.00,
                    'hold_balance' => 0.00,
                    'currency' => $member->currency ?? 'USD',
                    'status' => 'active',
                ]);
                $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();
            }

            if ($wallet->status !== 'active') {
                throw new RuntimeException("Wallet [{$walletType}] is currently {$wallet->status}.");
            }

            $balanceBefore = (float) $wallet->balance;
            $balanceAfter = $balanceBefore + $amount;

            $wallet->balance = $balanceAfter;
            $wallet->save();

            // If income wallet, also update member's total_earned metric
            if (in_array($category, ['direct_commission', 'binary_matching', 'rank_bonus', 'leadership_bonus'])) {
                $member->increment('total_earned', $amount);
            }

            $transaction = WalletTransaction::create([
                'uuid' => (string) Str::uuid(),
                'wallet_id' => $wallet->id,
                'member_id' => $member->id,
                'type' => 'credit',
                'category' => $category,
                'amount' => $amount,
                'fee' => 0.00,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'currency' => $wallet->currency,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'idempotency_key' => $idempotencyKey,
                'description' => $description,
                'metadata' => $metadata,
            ]);

            AuditLog::log("wallet_credited", $transaction, ['balance_before' => $balanceBefore], ['balance_after' => $balanceAfter]);

            return $transaction;
        });
    }

    /**
     * Debit funds from a member's wallet atomically.
     */
    public function debit(
        Member $member,
        string $walletType,
        float $amount,
        string $category,
        string $description,
        ?string $referenceType = null,
        ?string $referenceId = null,
        ?array $metadata = null,
        ?string $idempotencyKey = null,
        float $fee = 0.00
    ): WalletTransaction {
        if ($amount <= 0) {
            throw new InvalidArgumentException("Debit amount must be greater than zero.");
        }

        return DB::transaction(function () use (
            $member,
            $walletType,
            $amount,
            $category,
            $description,
            $referenceType,
            $referenceId,
            $metadata,
            $idempotencyKey,
            $fee
        ) {
            if ($idempotencyKey) {
                $existing = WalletTransaction::where('idempotency_key', $idempotencyKey)->first();
                if ($existing) {
                    return $existing;
                }
            }

            $wallet = Wallet::where('member_id', $member->id)
                ->where('type', $walletType)
                ->lockForUpdate()
                ->first();

            if (!$wallet) {
                throw new RuntimeException("Wallet [{$walletType}] does not exist for member {$member->member_code}.");
            }

            if ($wallet->status !== 'active') {
                throw new RuntimeException("Wallet [{$walletType}] is currently {$wallet->status}.");
            }

            $totalRequired = $amount + $fee;
            $balanceBefore = (float) $wallet->balance;

            if ($balanceBefore < $totalRequired) {
                throw new RuntimeException("Insufficient wallet balance. Required: {$totalRequired}, Available: {$balanceBefore}.");
            }

            $balanceAfter = $balanceBefore - $totalRequired;
            $wallet->balance = $balanceAfter;
            $wallet->save();

            $transaction = WalletTransaction::create([
                'uuid' => (string) Str::uuid(),
                'wallet_id' => $wallet->id,
                'member_id' => $member->id,
                'type' => 'debit',
                'category' => $category,
                'amount' => $amount,
                'fee' => $fee,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'currency' => $wallet->currency,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'idempotency_key' => $idempotencyKey,
                'description' => $description,
                'metadata' => $metadata,
            ]);

            AuditLog::log("wallet_debited", $transaction, ['balance_before' => $balanceBefore], ['balance_after' => $balanceAfter]);

            return $transaction;
        });
    }

    /**
     * Transfer funds between members securely (Fund Wallet or Main Wallet).
     */
    public function transferBetweenMembers(Member $sender, Member $receiver, float $amount, ?string $pin = null, ?string $remarks = null): WalletTransaction
    {
        if ($sender->id === $receiver->id) {
            throw new InvalidArgumentException("Cannot transfer funds to yourself.");
        }

        if ($sender->user->transaction_pin && $pin) {
            if (!Hash::check($pin, $sender->user->transaction_pin)) {
                throw new InvalidArgumentException("Invalid transaction PIN.");
            }
        }

        return DB::transaction(function () use ($sender, $receiver, $amount, $remarks) {
            $transferKey = (string) Str::uuid();

            // Debit sender fund/main wallet
            $senderTx = $this->debit(
                $sender,
                'fund',
                $amount,
                'fund_transfer_out',
                "Transfer to member {$receiver->member_code} ({$receiver->user->name}). Remarks: " . ($remarks ?? 'N/A'),
                'member',
                (string) $receiver->id,
                ['receiver_code' => $receiver->member_code, 'transfer_key' => $transferKey],
                "transfer_out_{$transferKey}"
            );

            // Credit receiver fund wallet
            $this->credit(
                $receiver,
                'fund',
                $amount,
                'fund_transfer_in',
                "Received transfer from {$sender->member_code} ({$sender->user->name}). Remarks: " . ($remarks ?? 'N/A'),
                'member',
                (string) $sender->id,
                ['sender_code' => $sender->member_code, 'transfer_key' => $transferKey],
                "transfer_in_{$transferKey}"
            );

            return $senderTx;
        });
    }

    /**
     * Convert/Transfer between a member's own wallets (e.g. Income Wallet -> Fund Wallet).
     */
    public function transferBetweenWallets(Member $member, string $fromWallet, string $toWallet, float $amount, ?string $remarks = null): WalletTransaction
    {
        if ($fromWallet === $toWallet) {
            throw new InvalidArgumentException("Source and destination wallets must be different.");
        }

        return DB::transaction(function () use ($member, $fromWallet, $toWallet, $amount, $remarks) {
            $convertKey = (string) Str::uuid();

            $debitTx = $this->debit(
                $member,
                $fromWallet,
                $amount,
                'wallet_conversion_out',
                "Transfer to {$toWallet} wallet. " . ($remarks ?? ''),
                'wallet',
                $toWallet,
                ['to_wallet' => $toWallet, 'convert_key' => $convertKey],
                "convert_out_{$convertKey}"
            );

            $this->credit(
                $member,
                $toWallet,
                $amount,
                'wallet_conversion_in',
                "Transfer received from {$fromWallet} wallet. " . ($remarks ?? ''),
                'wallet',
                $fromWallet,
                ['from_wallet' => $fromWallet, 'convert_key' => $convertKey],
                "convert_in_{$convertKey}"
            );

            return $debitTx;
        });
    }
}
