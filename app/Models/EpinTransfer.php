<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EpinTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'epin_id',
        'from_member_id',
        'to_member_id',
        'remarks',
    ];

    public function epin(): BelongsTo
    {
        return $this->belongsTo(Epin::class);
    }

    public function fromMember(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'from_member_id');
    }

    public function toMember(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'to_member_id');
    }
}
