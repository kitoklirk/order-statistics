<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompletedOrders extends Model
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
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

}
