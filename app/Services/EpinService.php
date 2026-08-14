<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Epin;
use App\Models\EpinTransfer;
use App\Models\Member;
use App\Models\Package;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class EpinService
{
    /**
     * Generate new E-PINs for a package.
     */
    public function generateEpins(
        Package $package,
        int $quantity = 1,
        ?User $creator = null,
        ?Member $owner = null,
        ?int $expiryDays = 90
    ): array {
        if ($quantity < 1 || $quantity > 500) {
            throw new InvalidArgumentException("Quantity must be between 1 and 500.");
        }

        $epins = [];
        $expiresAt = $expiryDays ? now()->addDays($expiryDays) : null;

        for ($i = 0; $i < $quantity; $i++) {
            $code = 'EP-' . strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4));
            
            $epin = Epin::create([
                'code' => $code,
                'package_id' => $package->id,
                'creator_id' => $creator?->id,
                'owner_id' => $owner?->id,
                'value' => $package->price,
                'status' => 'available',
                'expires_at' => $expiresAt,
            ]);

            $epins[] = $epin;
        }

        AuditLog::log("epins_generated", null, null, [
            'package_id' => $package->id,
            'quantity' => $quantity,
            'owner_id' => $owner?->id,
        ]);

        return $epins;
    }

    /**
     * Transfer an E-PIN from one member to another.
     */
    public function transferEpin(Epin $epin, Member $from, Member $to, ?string $remarks = null): bool
    {
        if ($epin->owner_id !== $from->id) {
            throw new InvalidArgumentException("You do not own this E-PIN.");
        }

        if ($epin->status !== 'available') {
            throw new RuntimeException("Only available E-PINs can be transferred.");
        }

        return DB::transaction(function () use ($epin, $from, $to, $remarks) {
            $epin->update(['owner_id' => $to->id]);

            EpinTransfer::create([
                'epin_id' => $epin->id,
                'from_member_id' => $from->id,
                'to_member_id' => $to->id,
                'remarks' => $remarks,
            ]);

            AuditLog::log("epin_transferred", $epin, null, [
                'from' => $from->member_code,
                'to' => $to->member_code,
            ]);

            return true;
        });
    }

    /**
     * Redeem/Use an E-PIN to activate or upgrade a member package.
     */
    public function redeemEpin(string $code, Member $member): Epin
    {
        return DB::transaction(function () use ($code, $member) {
            $epin = Epin::where('code', $code)->lockForUpdate()->first();

            if (!$epin) {
                throw new InvalidArgumentException("Invalid E-PIN code.");
            }

            if ($epin->status !== 'available') {
                throw new RuntimeException("This E-PIN has already been used or expired ({$epin->status}).");
            }

            if ($epin->expires_at && $epin->expires_at->isPast()) {
                $epin->update(['status' => 'expired']);
                throw new RuntimeException("This E-PIN has expired.");
            }

            $epin->update([
                'status' => 'used',
                'used_by_id' => $member->id,
                'used_at' => now(),
            ]);

            AuditLog::log("epin_redeemed", $epin, null, [
                'member_id' => $member->id,
                'member_code' => $member->member_code,
            ]);

            return $epin;
        });
    }
}
