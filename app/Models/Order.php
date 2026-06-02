<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'address_id',
        'coupon_id',
        'subtotal',
        'discount',
        'shipping_charge',
        'total',
        'payment_method',
        'payment_status',
        'order_status',
        'transaction_id',
        'notes',
    ];

    protected $casts = [
        'subtotal'        => 'float',
        'discount'        => 'float',
        'shipping_charge' => 'float',
        'total'           => 'float',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('order_status', 'pending');
    }

    public function scopeDelivered($query)
    {
        return $query->where('order_status', 'delivered');
    }

    // Helper: generate unique order number
    public static function generateOrderNumber(): string
    {
        return 'ORD-' . strtoupper(uniqid());
    }
}
