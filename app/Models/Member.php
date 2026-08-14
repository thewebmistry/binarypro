<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'member_code',
        'sponsor_id',
        'placement_parent_id',
        'placement_side',
        'status',
        'kyc_status',
        'rank_id',
        'package_id',
        'personal_bv',
        'personal_pv',
        'total_earned',
        'total_withdrawn',
        'joining_date',
        'activated_at',
        'country',
        'currency',
        'language',
        'address',
        'city',
        'state',
        'zip_code',
        'payout_preferences',
    ];

    protected function casts(): array
    {
        return [
            'joining_date' => 'datetime',
            'activated_at' => 'datetime',
            'payout_preferences' => 'array',
            'personal_bv' => 'decimal:2',
            'personal_pv' => 'decimal:2',
            'total_earned' => 'decimal:2',
            'total_withdrawn' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sponsor(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'sponsor_id');
    }

    public function sponsoredMembers(): HasMany
    {
        return $this->hasMany(Member::class, 'sponsor_id');
    }

    public function placementParent(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'placement_parent_id');
    }

    public function placementChildren(): HasMany
    {
        return $this->hasMany(Member::class, 'placement_parent_id');
    }

    public function binaryPosition(): HasOne
    {
        return $this->hasOne(BinaryPosition::class, 'member_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function rank(): BelongsTo
    {
        return $this->belongsTo(Rank::class);
    }

    public function wallets(): HasMany
    {
        return $this->hasMany(Wallet::class);
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function commissionTransactions(): HasMany
    {
        return $this->hasMany(CommissionTransaction::class);
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function epins(): HasMany
    {
        return $this->hasMany(Epin::class, 'owner_id');
    }

    public function kycRecord(): HasOne
    {
        return $this->hasOne(KycRecord::class);
    }

    public function memberRanks(): HasMany
    {
        return $this->hasMany(MemberRank::class);
    }

    public function getWallet(string $type = 'main'): Wallet
    {
        return $this->wallets()->firstOrCreate(
            ['type' => $type],
            ['balance' => 0.00, 'hold_balance' => 0.00, 'currency' => $this->currency ?? 'USD', 'status' => 'active']
        );
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isKycVerified(): bool
    {
        return $this->kyc_status === 'verified';
    }
}
