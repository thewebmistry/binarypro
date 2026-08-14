<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GenealogyClosure extends Model
{
    use HasFactory;

    protected $fillable = [
        'ancestor_id',
        'descendant_id',
        'depth',
        'side',
        'tree_type',
    ];

    public function ancestor(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'ancestor_id');
    }

    public function descendant(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'descendant_id');
    }
}
