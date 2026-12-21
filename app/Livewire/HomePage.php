<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\File;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('ForIT — Percetakan Online Cepat & Terpercaya')]
class HomePage extends Component
{
    public function render()
    {
        return view('livewire.home-page', [
            'categories' => Category::orderBy('sort_order')->get(),
            'heroSlides' => collect(File::files(public_path('images')))
                ->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'webp']))
                ->sortBy(fn ($f) => $f->getFilename())
                ->map(fn ($f) => asset('images/' . $f->getFilename()))
                ->values(),
            'products' => Product::with('variants.priceTiers')
                ->where('is_active', true)
                ->orderByDesc('sold_count')
                ->take(8)
                ->get(),
        ]);
    }
}
