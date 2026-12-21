<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Katalog Produk — ForIT')]
class CatalogPage extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'kategori')]
    public string $categorySlug = '';

    #[Url(as: 'bahan')]
    public array $materials = [];

    #[Url]
    public ?int $minPrice = null;

    #[Url]
    public ?int $maxPrice = null;

    #[Url(as: 'urutkan')]
    public string $sort = 'terlaris';

    public function updated($property): void
    {
        if ($property !== 'page') {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'categorySlug', 'materials', 'minPrice', 'maxPrice']);
        $this->sort = 'terlaris';
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::with(['category', 'variants.priceTiers'])
            ->where('is_active', true);

        if ($this->search !== '') {
            $term = '%' . $this->search . '%';
            $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('description', 'like', $term));
        }

        if ($this->categorySlug !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $this->categorySlug));
        }

        if (! empty($this->materials)) {
            $query->whereHas('variants', fn ($q) => $q->whereIn('material', $this->materials));
        }

        if ($this->minPrice !== null) {
            $query->whereHas('variants.priceTiers', fn ($q) => $q->where('unit_price', '>=', $this->minPrice));
        }

        if ($this->maxPrice !== null) {
            $query->whereHas('variants.priceTiers', fn ($q) => $q->where('unit_price', '<=', $this->maxPrice));
        }

        $query->when($this->sort === 'terbaru', fn ($q) => $q->latest())
            ->when($this->sort === 'terlaris', fn ($q) => $q->orderByDesc('sold_count'))
            ->when(in_array($this->sort, ['termurah', 'termahal']), function ($q) {
                $dir = $this->sort === 'termurah' ? 'asc' : 'desc';
                $q->withMin(['variants as min_tier_price' => function ($vq) {
                    $vq->join('price_tiers', 'product_variants.id', '=', 'price_tiers.variant_id');
                }], 'price_tiers.unit_price')->orderBy('min_tier_price', $dir);
            });

        $availableMaterials = ProductVariant::select('material')->distinct()->orderBy('material')->pluck('material');

        return view('livewire.catalog-page', [
            'products' => $query->paginate(6),
            'categories' => Category::orderBy('sort_order')->get(),
            'availableMaterials' => $availableMaterials,
        ]);
    }
}
