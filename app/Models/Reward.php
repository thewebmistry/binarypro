<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'target_bv',
        'reward_value',
        'image',
        'status',
    ];

    protected $casts = [
        'target_bv' => 'decimal:2',
        'reward_value' => 'decimal:2',
    ];
}
