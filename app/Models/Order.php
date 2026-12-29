<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'phone',
        'address',
        'shipping_method',
        'shipping_cost',
        'shipping_confirmed_at',
        'total_price',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'shipping_cost' => 'decimal:2',
            'shipping_confirmed_at' => 'datetime',
            'total_price' => 'decimal:2',
        ];
    }

    // Relasi dengan detail pesanan
    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }

    // Relasi dengan pembayaran
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'order_id');
    }
}