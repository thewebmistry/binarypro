<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use App\Services\BinaryTreeService;
use App\Services\CompensationService;
use App\Services\MemberRegistrationService;
use App\Services\WalletService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminAndRootMemberSeeder extends Seeder
{
    public function run(
        BinaryTreeService $binaryTreeService,
        MemberRegistrationService $registrationService,
        CompensationService $compensationService,
        WalletService $walletService
    ): void {
        // 1. Create Super Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@binarypro.test'],
            [
                'name' => 'BinaryPro Master Admin',
                'username' => 'admin',
                'phone' => '+10000000000',
                'password' => Hash::make('password123'),
                'transaction_pin' => Hash::make('1234'),
                'role' => 'super_admin',
                'status' => 'active',
            ]
        );

        // 2. Create Root Binary Member (BP-100001)
        $rootUser = User::updateOrCreate(
            ['email' => 'root@binarypro.test'],
            [
                'name' => 'BinaryPro Corporate Root',
                'username' => 'root',
                'phone' => '+10000000001',
                'password' => Hash::make('password123'),
                'transaction_pin' => Hash::make('1234'),
                'role' => 'member',
                'status' => 'active',
            ]
        );

        $diamondPkg = Package::where('slug', 'diamond-leader')->first();

        $rootMember = Member::updateOrCreate(
            ['user_id' => $rootUser->id],
            [
                'member_code' => 'BP-100001',
                'sponsor_id' => null,
                'placement_parent_id' => null,
                'placement_side' => null,
                'status' => 'active',
                'kyc_status' => 'verified',
                'package_id' => $diamondPkg?->id,
                'personal_bv' => $diamondPkg?->bv ?? 1000.00,
                'personal_pv' => $diamondPkg?->pv ?? 1000.00,
                'joining_date' => now()->subDays(30),
                'activated_at' => now()->subDays(30),
            ]
        );

        $rootMember->getWallet('main');
        $rootMember->getWallet('income');
        $rootMember->getWallet('fund');

        // Place Root in Tree
        $binaryTreeService->placeMember($rootMember, null, null);

        // 3. Create Left Demo Member (BP-100002, alex_left)
        $alexMember = $registrationService->register([
            'name' => 'Alex Johnson',
            'username' => 'alex_left',
            'email' => 'alex@binarypro.test',
            'phone' => '+10000000002',
            'password' => 'password123',
            'transaction_pin' => '1234',
            'sponsor_code' => 'root',
            'placement_parent_code' => 'root',
            'placement_side' => 'left',
            'package_id' => Package::where('slug', 'gold-elite')->first()?->id,
        ]);
        $alexMember->update(['kyc_status' => 'verified']);

        // 4. Create Right Demo Member (BP-100003, sarah_right)
        $sarahMember = $registrationService->register([
            'name' => 'Sarah Williams',
            'username' => 'sarah_right',
            'email' => 'sarah@binarypro.test',
            'phone' => '+10000000003',
            'password' => 'password123',
            'transaction_pin' => '1234',
            'sponsor_code' => 'root',
            'placement_parent_code' => 'root',
            'placement_side' => 'right',
            'package_id' => Package::where('slug', 'gold-elite')->first()?->id,
        ]);
        $sarahMember->update(['kyc_status' => 'verified']);

        // 5. Create Sub-network under Alex (Left branch)
        $registrationService->register([
            'name' => 'David Lee',
            'username' => 'david_l1',
            'email' => 'david@binarypro.test',
            'phone' => '+10000000004',
            'password' => 'password123',
            'transaction_pin' => '1234',
            'sponsor_code' => 'alex_left',
            'placement_parent_code' => 'alex_left',
            'placement_side' => 'left',
            'package_id' => Package::where('slug', 'silver-pro')->first()?->id,
        ]);

        $registrationService->register([
            'name' => 'Emma Watson',
            'username' => 'emma_l2',
            'email' => 'emma@binarypro.test',
            'phone' => '+10000000005',
            'password' => 'password123',
            'transaction_pin' => '1234',
            'sponsor_code' => 'alex_left',
            'placement_parent_code' => 'alex_left',
            'placement_side' => 'right',
            'package_id' => Package::where('slug', 'starter-pack')->first()?->id,
        ]);

        // 6. Create Sub-network under Sarah (Right branch)
        $registrationService->register([
            'name' => 'Michael Brown',
            'username' => 'michael_r1',
            'email' => 'michael@binarypro.test',
            'phone' => '+10000000006',
            'password' => 'password123',
            'transaction_pin' => '1234',
            'sponsor_code' => 'sarah_right',
            'placement_parent_code' => 'sarah_right',
            'placement_side' => 'left',
            'package_id' => Package::where('slug', 'silver-pro')->first()?->id,
        ]);

        $registrationService->register([
            'name' => 'Jessica Taylor',
            'username' => 'jessica_r2',
            'email' => 'jessica@binarypro.test',
            'phone' => '+10000000007',
            'password' => 'password123',
            'transaction_pin' => '1234',
            'sponsor_code' => 'sarah_right',
            'placement_parent_code' => 'sarah_right',
            'placement_side' => 'right',
            'package_id' => Package::where('slug', 'silver-pro')->first()?->id,
        ]);
    }
}
