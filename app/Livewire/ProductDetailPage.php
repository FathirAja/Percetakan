<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\CartStore;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductDetailPage extends Component
{
    use WithFileUploads;

    public Product $product;

    /** @var array<int,int> axis_id => option_id */
    public array $selected = [];
    public int $qty = 1;
    public string $activeTab = 'rincian';
    public int $activeImageIndex = 0;

    public $designUpload;
    public ?string $uploadedPath = null;
    public ?string $uploadedName = null;
    public ?int $uploadedSize = null;
    public ?string $qtyError = null;
    public ?string $actionNotice = null;

    public function mount(string $slug): void
    {
        $this->product = Product::with([
            'category',
            'variationAxes.options',
            'activeVariants.priceTiers',
            'activeVariants.option1',
            'activeVariants.option2',
        ])->where('slug', $slug)->where('is_active', true)->firstOrFail();

        $cheapest = $this->product->activeVariants
            ->filter(fn ($v) => $v->inStock())
            ->sortBy(fn ($v) => $v->basePrice())
            ->first() ?? $this->product->activeVariants->first();

        if (! $cheapest) {
            return;
        }

        foreach ($this->product->variationAxes->values() as $i => $axis) {
            $optionId = $i === 0 ? $cheapest->option_1_id : $cheapest->option_2_id;
            if ($optionId) {
                $this->selected[$axis->id] = (int) $optionId;
            }
        }

        $this->qty = max(1, (int) $this->product->min_order);
        $this->syncQtyToVariant($cheapest);
    }

    public function selectOption(int $axisId, int $optionId): void
    {
        if (! $this->optionAvailable($axisId, $optionId)) {
            return;
        }

        $this->selected[$axisId] = $optionId;
        $variant = $this->currentVariant();
        if ($variant) {
            $this->syncQtyToVariant($variant);
        }
        $this->qtyError = null;
        $this->actionNotice = null;
    }

    public function optionAvailable(int $axisId, int $optionId): bool
    {
        $axes = $this->product->variationAxes->values();
        $idx = $axes->search(fn ($a) => $a->id === $axisId);
        if ($idx === false) {
            return false;
        }

        $option = $axes[$idx]->options->firstWhere('id', $optionId);
        if ($option && ! $option->is_active) {
            return false;
        }

        $other = $axes->get($idx === 0 ? 1 : 0);
        $otherSelected = $other ? ($this->selected[$other->id] ?? null) : null;

        return $this->product->activeVariants->contains(function (ProductVariant $v) use ($idx, $optionId, $other, $otherSelected) {
            if (! $v->inStock()) {
                return false;
            }
            $mine = $idx === 0 ? $v->option_1_id : $v->option_2_id;
            if ((int) $mine !== $optionId) {
                return false;
            }
            if ($other && $otherSelected) {
                $theirs = $idx === 0 ? $v->option_2_id : $v->option_1_id;
                if ((int) $theirs !== (int) $otherSelected) {
                    return false;
                }
            }

            return true;
        });
    }

    protected function syncQtyToVariant(ProductVariant $variant): void
    {
        $minOrder = max(1, (int) $this->product->min_order);
        if ($this->qty < $minOrder || $this->qty > $variant->stock) {
            $this->qty = min($minOrder, max(1, $variant->stock));
        }
        $this->qtyError = null;
    }

    public function currentVariant(): ?ProductVariant
    {
        $axes = $this->product->variationAxes->values();
        if ($axes->isEmpty()) {
            return $this->product->activeVariants->first();
        }

        foreach ($axes as $axis) {
            if (empty($this->selected[$axis->id])) {
                return null;
            }
        }

        $id1 = (int) $this->selected[$axes[0]->id];
        $id2 = $axes->get(1) ? (int) $this->selected[$axes[1]->id] : null;

        return $this->product->activeVariants->first(fn (ProductVariant $v) => (int) $v->option_1_id === $id1 && (int) $v->option_2_id === $id2);
    }

    public function stepQty(int $delta): void
    {
        $variant = $this->currentVariant();
        if (! $variant) {
            return;
        }
        $step = max(1, (int) $this->product->multiple);
        $next = max((int) $this->product->min_order, $this->qty + ($delta * $step));
        $this->qty = $next;
        $this->qtyError = $variant->validateQty($this->qty);
    }

    public function updatedQty(): void
    {
        $variant = $this->currentVariant();
        $this->qtyError = $variant ? $variant->validateQty((int) $this->qty) : null;
    }

    public function updatedDesignUpload(): void
    {
        $this->validate([
            'designUpload' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,zip,rar', 'max:51200'],
        ], [
            'designUpload.mimes' => 'Format file harus PDF, JPG, PNG, ZIP, atau RAR.',
            'designUpload.max' => 'Ukuran file maksimal 50 MB.',
        ]);

        // ponytail: local public disk for dev; switch to Storage::disk('r2') presigned upload in production
        $path = $this->designUpload->store('designs', 'public');
        $this->uploadedPath = $path;
        $this->uploadedName = $this->designUpload->getClientOriginalName();
        $this->uploadedSize = $this->designUpload->getSize();
    }

    public function removeUpload(): void
    {
        $this->reset(['designUpload', 'uploadedPath', 'uploadedName', 'uploadedSize']);
    }

    public function addToCart(bool $redirectToCart = false): void
    {
        $variant = $this->currentVariant();
        if (! $variant) {
            $this->qtyError = 'Pilih semua variasi terlebih dahulu.';

            return;
        }

        if ($err = $variant->validateQty((int) $this->qty)) {
            $this->qtyError = $err;

            return;
        }

        CartStore::add(
            $variant->id,
            (int) $this->qty,
            $this->uploadedPath,
            $this->uploadedName,
            $this->uploadedSize
        );

        $this->dispatch('cart-updated', count: CartStore::count());

        if ($redirectToCart) {
            $this->redirect(route('cart'));

            return;
        }

        $this->actionNotice = 'Produk ditambahkan ke keranjang.';
    }

    public function render()
    {
        $variant = $this->currentVariant();
        $breakdown = null;
        if ($variant && $variant->validateQty((int) $this->qty) === null) {
            $breakdown = $variant->calculateBreakdown((int) $this->qty);
        } elseif ($variant) {
            $unitPrice = $variant->unitPriceForQty((int) $this->qty);
            $finishingPrice = (int) ($this->product->finishing_price ?? 0);
            $finishingUnit = $this->product->finishing_unit ?? 'per_order';
            $finishingTotal = $finishingUnit === 'per_unit' ? $finishingPrice * (int) $this->qty : $finishingPrice;
            $breakdown = [
                'qty' => (int) $this->qty,
                'unit_price' => $unitPrice,
                'goods_total' => $unitPrice * (int) $this->qty,
                'finishing_total' => $finishingTotal,
                'subtotal' => ($unitPrice * (int) $this->qty) + $finishingTotal,
            ];
        }

        [$minPrice, $maxPrice] = $this->product->priceRange();

        return view('livewire.product-detail-page', [
            'variant' => $variant,
            'breakdown' => $breakdown,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
        ])->title($this->product->name . ' — ForIT');
    }
}
