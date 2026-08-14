<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rank extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'level',
        'min_personal_bv',
        'min_left_bv',
        'min_right_bv',
        'min_direct_active',
        'bonus_amount',
        'gift_description',
        'icon',
        'status',
    ];

    protected $casts = [
        'min_personal_bv' => 'decimal:2',
        'min_left_bv' => 'decimal:2',
        'min_right_bv' => 'decimal:2',
        'bonus_amount' => 'decimal:2',
        'min_direct_active' => 'integer',
        'level' => 'integer',
    ];

    public function memberRanks(): HasMany
    {
        return $this->hasMany(MemberRank::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }
}
