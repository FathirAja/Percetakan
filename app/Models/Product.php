<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'unit', 'description',
        'specs', 'images', 'lead_time_days', 'sold_count', 'is_active',
        'min_order', 'multiple', 'finishing_price', 'finishing_unit',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function activeVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true);
    }

    public function variationAxes(): HasMany
    {
        return $this->hasMany(VariationAxis::class)->orderBy('sort_order');
    }

    /** Buat kombinasi (SKU) dari cartesian opsi axis. Kombinasi lama dipertahankan harganya. */
    public function syncCombinations(): void
    {
        $axes = $this->variationAxes()->with('options')->get()->values();
        if ($axes->isEmpty()) {
            return;
        }

        $axis1 = $axes[0];
        $axis2 = $axes->get(1);

        $combos = collect();
        foreach ($axis1->options->where('is_active', true) as $o1) {
            if ($axis2) {
                foreach ($axis2->options->where('is_active', true) as $o2) {
                    $combos->push([$o1->id, $o2->id]);
                }
            } else {
                $combos->push([$o1->id, null]);
            }
        }

        $existing = $this->variants()->get()->keyBy(fn ($v) => ($v->option_1_id ?? 0) . '-' . ($v->option_2_id ?? 0));
        $kept = [];

        foreach ($combos as [$id1, $id2]) {
            $key = ($id1 ?? 0) . '-' . ($id2 ?? 0);
            if ($existing->has($key)) {
                $kept[] = $existing->get($key)->id;

                continue;
            }

            $variant = $this->variants()->create([
                'option_1_id' => $id1,
                'option_2_id' => $id2,
                'material' => '',
                'size' => '',
                'finishing' => '',
                'price' => 0,
                'stock' => 0,
                'weight_gram' => 10,
                'is_active' => true,
            ]);
            $kept[] = $variant->id;
        }

        // Kombinasi yang opsinya sudah dihapus / dinonaktifkan ikut dihapus.
        $this->variants()->whereNotIn('id', $kept)->delete();
    }

    /** ponytail: helper migrasi data lama (flat variant -> axis + kombinasi); hanya dipakai seeder. */
    public function buildAxesFromLegacyVariants(): void
    {
        $variants = $this->variants()->orderBy('id')->get();
        if ($variants->isEmpty() || $this->variationAxes()->exists()) {
            return;
        }

        $first = $variants->first();
        $this->update([
            'min_order' => $first->getRawOriginal('min_order'),
            'multiple' => $first->getRawOriginal('multiple'),
            'finishing_price' => $first->getRawOriginal('finishing_price'),
            'finishing_unit' => $first->getRawOriginal('finishing_unit'),
        ]);

        $axis1 = $this->variationAxes()->create(['name' => 'Bahan / Finishing', 'sort_order' => 1]);
        $axis2 = $this->variationAxes()->create(['name' => 'Ukuran', 'sort_order' => 2]);

        $opts1 = [];
        $opts2 = [];

        foreach ($variants as $variant) {
            $name1 = trim($variant->material . ' · ' . $variant->finishing, ' ·') ?: 'Standar';
            $name2 = trim((string) $variant->size) ?: 'Standar';

            $opts1[$name1] ??= $axis1->options()->create(['name' => $name1, 'sort_order' => count($opts1) + 1]);
            $opts2[$name2] ??= $axis2->options()->create(['name' => $name2, 'sort_order' => count($opts2) + 1]);

            $variant->update([
                'option_1_id' => $opts1[$name1]->id,
                'option_2_id' => $opts2[$name2]->id,
                'price' => $variant->priceTiers()->orderBy('min_qty')->value('unit_price') ?? 0,
                'stock' => $variant->stock > 0 ? $variant->stock : 1000,
            ]);
        }
    }

    public function startingPrice(): int
    {
        $variants = $this->variants()->with('priceTiers')->get();
        $prices = $variants->flatMap(fn ($v) => collect([$v->price])->merge($v->priceTiers->pluck('unit_price')));

        return (int) ($prices->filter(fn ($p) => $p > 0)->min() ?? 0);
    }

    /** @return array{0:int,1:int} harga termurah & termahal kombinasi aktif */
    public function priceRange(): array
    {
        $prices = $this->activeVariants->map(fn ($v) => $v->basePrice())->filter(fn ($p) => $p > 0);

        return [(int) ($prices->min() ?? 0), (int) ($prices->max() ?? 0)];
    }

    public function firstImageUrl(): string
    {
        $first = $this->images[0] ?? null;
        if (! $first) {
            $label = htmlspecialchars(mb_strimwidth($this->name, 0, 22, '...'), ENT_QUOTES, 'UTF-8');
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="0 0 600 600"><rect width="600" height="600" fill="#FFF1EC"/><rect x="180" y="160" width="240" height="200" rx="20" fill="#FFFFFF" stroke="#FFD6C9" stroke-width="4"/><circle cx="255" cy="235" r="24" fill="#EE4D2D" opacity="0.2"/><path d="M210 330l65-65 45 45 35-35 45 55H210z" fill="#EE4D2D" opacity="0.75"/><text x="300" y="425" text-anchor="middle" font-family="sans-serif" font-size="24" font-weight="700" fill="#212121">' . $label . '</text></svg>';

            return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
        }

        return str_starts_with($first, 'http') || str_starts_with($first, '/') ? $first : Storage::disk('public')->url($first);
    }

    public function formattedSold(): string
    {
        if ($this->sold_count >= 1000) {
            $thousands = $this->sold_count / 1000;
            // >= 10RB tampil bulat (15RB), di bawahnya satu desimal (9,2RB)
            $formatted = $thousands >= 10
                ? (string) round($thousands)
                : rtrim(rtrim(number_format($thousands, 1, ',', ''), '0'), ',');

            return "{$formatted}RB";
        }

        return (string) $this->sold_count;
    }
}
