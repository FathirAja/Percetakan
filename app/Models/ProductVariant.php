<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use InvalidArgumentException;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id', 'option_1_id', 'option_2_id', 'sku', 'price', 'stock',
        'material', 'size', 'finishing',
        'min_order', 'multiple', 'finishing_price', 'finishing_unit',
        'weight_gram', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function option1(): BelongsTo
    {
        return $this->belongsTo(VariationOption::class, 'option_1_id');
    }

    public function option2(): BelongsTo
    {
        return $this->belongsTo(VariationOption::class, 'option_2_id');
    }

    public function priceTiers(): HasMany
    {
        return $this->hasMany(PriceTier::class, 'variant_id')->orderBy('min_qty');
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    public function basePrice(): int
    {
        if ($this->price > 0) {
            return (int) $this->price;
        }

        return (int) ($this->priceTiers->min('unit_price') ?? 0);
    }

    public function validateQty(int $qty): ?string
    {
        $minOrder = (int) ($this->product->min_order ?? 1);
        $multiple = (int) ($this->product->multiple ?? 1);

        if ($qty < $minOrder) {
            return "Minimal order {$minOrder} {$this->product->unit}.";
        }
        if ($multiple > 1 && $qty % $multiple !== 0) {
            return "Jumlah harus kelipatan {$multiple} {$this->product->unit}.";
        }
        if ($qty > (int) $this->stock) {
            return "Stok tersedia hanya {$this->stock} {$this->product->unit}.";
        }

        return null;
    }

    public function unitPriceForQty(int $qty): int
    {
        $tiers = $this->priceTiers->sortBy('min_qty');
        foreach ($tiers as $tier) {
            if ($qty >= $tier->min_qty && ($tier->max_qty === null || $qty <= $tier->max_qty)) {
                return (int) $tier->unit_price;
            }
        }

        return $tiers->first() ? (int) $tiers->first()->unit_price : $this->basePrice();
    }

    public function calculateBreakdown(int $qty): array
    {
        if ($err = $this->validateQty($qty)) {
            throw new InvalidArgumentException($err);
        }

        $unitPrice = $this->unitPriceForQty($qty);
        $goodsTotal = $unitPrice * $qty;
        $finishingPrice = (int) ($this->product->finishing_price ?? $this->finishing_price);
        $finishingUnit = $this->product->finishing_unit ?? $this->finishing_unit;
        $finishingTotal = $finishingUnit === 'per_unit'
            ? $finishingPrice * $qty
            : $finishingPrice;

        return [
            'qty' => $qty,
            'unit_price' => $unitPrice,
            'goods_total' => $goodsTotal,
            'finishing_total' => $finishingTotal,
            'subtotal' => $goodsTotal + $finishingTotal,
        ];
    }

    public function label(): string
    {
        $names = collect([$this->option1?->name, $this->option2?->name])->filter()->implode(' · ');

        if ($names !== '') {
            return $names;
        }

        return "{$this->material} · {$this->size} · {$this->finishing}";
    }
}
