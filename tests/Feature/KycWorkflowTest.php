<?php

namespace Tests\Feature;

use App\Models\KycRecord;
use App\Models\Member;
use App\Models\User;
use App\Services\KycService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KycWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected KycService $kycService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->kycService = app(KycService::class);
    }

    public function test_kyc_submission_and_admin_approval_lifecycle(): void
    {
        $memberUser = User::factory()->create();
        $member = Member::create(['user_id' => $memberUser->id, 'member_code' => 'BP-KYC1', 'status' => 'active', 'kyc_status' => 'pending']);

        $adminUser = User::factory()->create(['role' => 'super_admin']);

        // 1. Submit KYC
        $kyc = $this->kycService->submitKyc($member, [
            'document_type' => 'national_id',
            'document_number' => 'ID-99887766',
            'front_image' => 'kyc_documents/front.jpg',
        ]);

        $this->assertEquals('pending', $kyc->status);
        $member->refresh();
        $this->assertEquals('submitted', $member->kyc_status);

        // 2. Admin Approves KYC
        $this->kycService->approveKyc($kyc, $adminUser);

        $kyc->refresh();
        $member->refresh();

        $this->assertEquals('approved', $kyc->status);
        $this->assertEquals('verified', $member->kyc_status);
        $this->assertTrue($member->isKycVerified());
    }
}
