<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OrderDetail;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'table_id',
        'table_number',
        'order_type',
        'queue_number',
        'total_price',
        'status',
        'paid_at'
    ];

    // detail menu
    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }
}

