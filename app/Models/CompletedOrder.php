<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompletedOrder extends Model
{
    use HasFactory;

    protected $table = 'completed_orders';

    protected $fillable = [
        'provider_id',
        'service_id',
        'total_time',
        'earnings',
        'status',
    ];

    protected $casts = [
        'total_time' => 'decimal:2',
        'earnings' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
