<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class PriceTier extends Model
{
    protected $fillable = ['variant_id', 'min_qty', 'max_qty', 'unit_price'];

    protected static function booted(): void
    {
        static::saving(function (PriceTier $tier) {
            $variant = $tier->variant;
            if (! $variant) {
                return;
            }

            if ($variant->price > 0 && (int) $tier->unit_price > (int) $variant->price) {
                throw ValidationException::withMessages([
                    'unit_price' => 'Harga grosir harus lebih murah dari harga normal.',
                ]);
            }

            $previous = static::where('variant_id', $tier->variant_id)
                ->when($tier->exists, fn ($q) => $q->where('id', '!=', $tier->id))
                ->where('min_qty', '<', $tier->min_qty)
                ->orderByDesc('min_qty')
                ->first();

            if ($previous && (int) $tier->unit_price >= (int) $previous->unit_price) {
                throw ValidationException::withMessages([
                    'unit_price' => 'Harga grosir harus turun saat qty naik.',
                ]);
            }
        });
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }
}
