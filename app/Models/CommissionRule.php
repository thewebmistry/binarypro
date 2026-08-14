<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'compensation_plan_id',
        'rule_name',
        'rule_type',
        'calculation_frequency',
        'criteria',
        'payout_formula',
        'is_active',
    ];

    protected $casts = [
        'criteria' => 'array',
        'payout_formula' => 'array',
        'is_active' => 'boolean',
    ];

    public function compensationPlan(): BelongsTo
    {
        return $this->belongsTo(CompensationPlan::class);
    }
}
