<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'phone',
        'email',
        'address',
        'location_note',
        'latitude',
        'longitude',
        'order_notes',
        'payment_method',
        'payment_status',
        'subtotal',
        'delivery_charge',
        'total',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'float',
            'delivery_charge' => 'float',
            'total' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
}
