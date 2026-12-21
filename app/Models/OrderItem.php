<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'variant_id', 'product_name',
        'variant_snapshot', 'unit', 'qty', 'unit_price',
        'finishing_total', 'subtotal', 'design_file_path',
        'design_file_name', 'design_file_size', 'file_status',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function fileUrl(): ?string
    {
        if (! $this->design_file_path) {
            return null;
        }

        return Storage::disk('public')->url($this->design_file_path);
    }
}
