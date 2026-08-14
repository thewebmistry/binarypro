<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BinaryPosition extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'parent_id',
        'left_child_id',
        'right_child_id',
        'tree_depth',
        'materialized_path',
        'left_count',
        'right_count',
        'left_active_count',
        'right_active_count',
        'total_left_bv',
        'total_right_bv',
        'carry_forward_left',
        'carry_forward_right',
        'lifetime_matched_bv',
        'last_matched_at',
    ];

    protected function casts(): array
    {
        return [
            'total_left_bv' => 'decimal:2',
            'total_right_bv' => 'decimal:2',
            'carry_forward_left' => 'decimal:2',
            'carry_forward_right' => 'decimal:2',
            'lifetime_matched_bv' => 'decimal:2',
            'last_matched_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'parent_id');
    }

    public function leftChild(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'left_child_id');
    }

    public function rightChild(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'right_child_id');
    }
}
