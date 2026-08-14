<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompensationPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'is_default',
        'is_active',
        'currency',
        'pair_ratio',
        'matching_percentage',
        'pair_value',
        'min_matching_volume',
        'daily_cap_amount',
        'weekly_cap_amount',
        'monthly_cap_amount',
        'carry_forward_enabled',
        'flush_percentage',
        'direct_referral_percentage',
        'require_sponsor_each_leg',
        'require_active_package',
        'description',
        'settings',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'carry_forward_enabled' => 'boolean',
        'require_sponsor_each_leg' => 'boolean',
        'require_active_package' => 'boolean',
        'matching_percentage' => 'decimal:2',
        'pair_value' => 'decimal:2',
        'min_matching_volume' => 'decimal:2',
        'daily_cap_amount' => 'decimal:2',
        'weekly_cap_amount' => 'decimal:2',
        'monthly_cap_amount' => 'decimal:2',
        'flush_percentage' => 'decimal:2',
        'direct_referral_percentage' => 'decimal:2',
        'settings' => 'array',
    ];

    public function rules(): HasMany
    {
        return $this->hasMany(CommissionRule::class);
    }

    public static function getDefault(): ?self
    {
        return static::where('is_default', true)->where('is_active', true)->first()
            ?? static::where('is_active', true)->first();
    }
}
