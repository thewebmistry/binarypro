<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class CommissionTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'member_id',
        'source_member_id',
        'order_id',
        'commission_type',
        'amount',
        'matched_bv_left',
        'matched_bv_right',
        'carry_forward_left',
        'carry_forward_right',
        'flushed_bv',
        'status',
        'calculation_cycle',
        'cycle_date',
        'metadata',
        'settled_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'matched_bv_left' => 'decimal:2',
        'matched_bv_right' => 'decimal:2',
        'carry_forward_left' => 'decimal:2',
        'carry_forward_right' => 'decimal:2',
        'flushed_bv' => 'decimal:2',
        'cycle_date' => 'date',
        'metadata' => 'array',
        'settled_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($comm) {
            if (empty($comm->uuid)) {
                $comm->uuid = (string) Str::uuid();
            }
        });
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function sourceMember(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'source_member_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
