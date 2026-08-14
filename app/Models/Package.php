<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'bv',
        'pv',
        'direct_commission',
        'direct_commission_type',
        'daily_capping',
        'max_pairs_per_day',
        'status',
        'description',
        'features',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'bv' => 'decimal:2',
        'pv' => 'decimal:2',
        'direct_commission' => 'decimal:2',
        'daily_capping' => 'decimal:2',
        'features' => 'array',
    ];

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function epins(): HasMany
    {
        return $this->hasMany(Epin::class);
    }
}
