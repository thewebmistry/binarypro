<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Member;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use InvalidArgumentException;

class MemberRegistrationService
{
    public function __construct(
        protected BinaryTreeService $binaryTreeService,
        protected CompensationService $compensationService,
        protected EpinService $epinService
    ) {}

    /**
     * Register a new member into BinaryPro.
     */
    public function register(array $data): Member
    {
        return DB::transaction(function () use ($data) {
            // 1. Validate Sponsor
            $sponsor = null;
            if (!empty($data['sponsor_code'])) {
                $sponsor = Member::where('member_code', $data['sponsor_code'])
                    ->orWhereHas('user', fn($q) => $q->where('username', $data['sponsor_code']))
                    ->first();

                if (!$sponsor) {
                    throw new InvalidArgumentException("Invalid sponsor code or username: {$data['sponsor_code']}");
                }
            }

            // 2. Validate Placement Parent & Side (or auto-assign under sponsor)
            $placementParent = null;
            $placementSide = strtolower($data['placement_side'] ?? 'left');

            if (!empty($data['placement_parent_code'])) {
                $placementParent = Member::where('member_code', $data['placement_parent_code'])
                    ->orWhereHas('user', fn($q) => $q->where('username', $data['placement_parent_code']))
                    ->first();

                if (!$placementParent) {
                    throw new InvalidArgumentException("Invalid placement parent: {$data['placement_parent_code']}");
                }
            } elseif ($sponsor) {
                // Auto spillover under sponsor
                $spillover = $this->binaryTreeService->findNextAvailablePosition($sponsor, $placementSide, $data['spillover_rule'] ?? 'extreme_left');
                $placementParent = $spillover['parent'];
                $placementSide = $spillover['side'];
            }

            // 3. Create User Account
            $user = User::create([
                'name' => $data['name'],
                'username' => strtolower($data['username']),
                'email' => strtolower($data['email']),
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'transaction_pin' => !empty($data['transaction_pin']) ? Hash::make($data['transaction_pin']) : null,
                'role' => 'member',
                'status' => 'active',
            ]);

            // 4. Generate Unique Member Code
            $memberCode = $this->generateMemberCode();

            // 5. Create Member Record
            $member = Member::create([
                'user_id' => $user->id,
                'member_code' => $memberCode,
                'sponsor_id' => $sponsor?->id,
                'placement_parent_id' => $placementParent?->id,
                'placement_side' => $placementSide,
                'status' => 'active',
                'kyc_status' => 'pending',
                'country' => $data['country'] ?? 'United States',
                'currency' => $data['currency'] ?? 'USD',
                'joining_date' => now(),
            ]);

            // 6. Initialize Wallets (Main, Income, Fund)
            $member->getWallet('main');
            $member->getWallet('income');
            $member->getWallet('fund');

            // 7. Place in Binary Tree
            $this->binaryTreeService->placeMember($member, $placementParent, $placementSide);

            // 8. Handle Package Activation (Direct Package or via E-PIN)
            if (!empty($data['epin_code'])) {
                $epin = $this->epinService->redeemEpin($data['epin_code'], $member);
                $package = $epin->package;

                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                    'user_id' => $user->id,
                    'package_id' => $package->id,
                    'subtotal' => $package->price,
                    'total_amount' => $package->price,
                    'total_bv' => $package->bv,
                    'total_pv' => $package->pv,
                    'payment_method' => 'epin',
                    'transaction_reference' => $epin->code,
                ]);

                $this->compensationService->processPackagePurchase($order);
            } elseif (!empty($data['package_id'])) {
                $package = Package::findOrFail($data['package_id']);
                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                    'user_id' => $user->id,
                    'package_id' => $package->id,
                    'subtotal' => $package->price,
                    'total_amount' => $package->price,
                    'total_bv' => $package->bv,
                    'total_pv' => $package->pv,
                    'payment_method' => $data['payment_method'] ?? 'wallet',
                ]);

                $this->compensationService->processPackagePurchase($order);
            }

            AuditLog::log("member_registered", $member, null, [
                'user_id' => $user->id,
                'member_code' => $memberCode,
                'sponsor_id' => $sponsor?->id,
                'parent_id' => $placementParent?->id,
            ]);

            return $member;
        });
    }

    /**
     * Generate a unique sequential / alphanumeric member code.
     */
    protected function generateMemberCode(): string
    {
        $lastMember = Member::withTrashed()->orderBy('id', 'desc')->first();
        $nextId = ($lastMember ? $lastMember->id : 0) + 100001;
        return 'BP-' . $nextId;
    }
}
