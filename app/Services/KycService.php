<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\KycRecord;
use App\Models\Member;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class KycService
{
    /**
     * Submit KYC documents for verification.
     */
    public function submitKyc(Member $member, array $data): KycRecord
    {
        return DB::transaction(function () use ($member, $data) {
            $record = KycRecord::updateOrCreate(
                ['member_id' => $member->id],
                [
                    'document_type' => $data['document_type'],
                    'document_number' => $data['document_number'],
                    'front_image' => $data['front_image'],
                    'back_image' => $data['back_image'] ?? null,
                    'address_proof' => $data['address_proof'] ?? null,
                    'status' => 'pending',
                    'rejection_reason' => null,
                    'submitted_at' => now(),
                ]
            );

            $member->update(['kyc_status' => 'submitted']);

            AuditLog::log("kyc_submitted", $record);

            return $record;
        });
    }

    /**
     * Approve submitted KYC.
     */
    public function approveKyc(KycRecord $kyc, User $reviewer): KycRecord
    {
        return DB::transaction(function () use ($kyc, $reviewer) {
            $kyc->update([
                'status' => 'approved',
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            $kyc->member->update(['kyc_status' => 'verified']);

            AuditLog::log("kyc_approved", $kyc, null, ['reviewer_id' => $reviewer->id]);

            return $kyc;
        });
    }

    /**
     * Reject KYC with reason.
     */
    public function rejectKyc(KycRecord $kyc, User $reviewer, string $reason): KycRecord
    {
        return DB::transaction(function () use ($kyc, $reviewer, $reason) {
            $kyc->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            $kyc->member->update(['kyc_status' => 'rejected']);

            AuditLog::log("kyc_rejected", $kyc, null, ['reason' => $reason]);

            return $kyc;
        });
    }
}
