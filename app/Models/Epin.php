<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Epin extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'pin_hash',
        'package_id',
        'creator_id',
        'owner_id',
        'used_by_id',
        'value',
        'status',
        'expires_at',
        'used_at',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'owner_id');
    }

    public function usedBy(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'used_by_id');
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(EpinTransfer::class);
    }
}
