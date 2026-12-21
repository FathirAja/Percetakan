<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_code', 'user_id', 'customer_name', 'customer_phone', 'customer_email',
        'shipping_address', 'city_name', 'district_name', 'courier', 'shipping_cost',
        'voucher_code', 'discount_amount', 'subtotal', 'total',
        'status', 'payment_status', 'snap_token', 'internal_note',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function whatsappUrl(): string
    {
        $digits = preg_replace('/\D+/', '', $this->customer_phone);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return "https://wa.me/{$digits}?text=" . urlencode("Halo {$this->customer_name}, update pesanan {$this->order_code} dari ForIT:");
    }
}
