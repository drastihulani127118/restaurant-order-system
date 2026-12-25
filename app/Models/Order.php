<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = ['placed', 'preparing', 'served', 'cancelled'];

    protected $fillable = ['order_number', 'customer_ref', 'ordered_at', 'total_amount', 'status'];

    protected $casts = [
        'ordered_at' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    // Allowed quick changes: placed -> preparing -> served, or cancelled
    public function nextStatuses(): array
    {
        return match ($this->status) {
            'placed' => ['preparing', 'cancelled'],
            'preparing' => ['served', 'cancelled'],
            default => [],
        };
    }

    // One order has many items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
