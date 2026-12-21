@props(['product'])

<a href="{{ route('product.show', $product->slug) }}"
    class="group bg-white border border-[#E5E5E5] rounded-xl overflow-hidden hover:border-[#EE4D2D] transition flex flex-col">
    <div class="aspect-square bg-[#F5F3F0] overflow-hidden">
        <img src="{{ $product->firstImageUrl() }}" alt="{{ $product->name }}"
            class="w-full h-full object-cover group-hover:scale-[1.02] transition">
    </div>
    <div class="px-4 py-3.5 flex-1 flex flex-col justify-between gap-2">
        <h3 class="text-[13.5px] font-medium text-[#212121] leading-snug line-clamp-2 min-h-[38px]">
            {{ $product->name }}
        </h3>
        <div class="space-y-1">
            <div class="text-base font-semibold text-[#EE4D2D]">
                Mulai Rp {{ number_format($product->startingPrice(), 0, ',', '.') }}
            </div>
            <div class="text-[13px] text-[#212121]">{{ $product->formattedSold() }} Terjual</div>
        </div>
    </div>
</a>
