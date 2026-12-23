<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6" x-data="{ drawerOpen: false }">
    <div class="text-xs text-[#757575] mb-4">
        <a href="{{ route('home') }}" class="hover:text-[#EE4D2D]">Beranda</a>
        <span class="mx-1.5">/</span>
        <span class="text-[#212121] font-medium">Katalog Produk</span>
    </div>

    <div class="flex flex-col lg:flex-row gap-6">
        {{-- Desktop Filter Sidebar --}}
        <aside class="hidden lg:block w-64 shrink-0 space-y-5 bg-white border border-[#E5E5E5] rounded-xl p-5 self-start">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-[#212121]">Filter Produk</h2>
                <button type="button" wire:click="resetFilters" class="text-xs font-semibold text-[#EE4D2D] hover:underline cursor-pointer">Hapus semua</button>
            </div>

            <div class="space-y-2 border-t border-[#F3F4F6] pt-4">
                <div class="text-xs font-semibold text-[#757575] uppercase">Kategori</div>
                <label class="flex items-center gap-2.5 text-sm text-[#212121] cursor-pointer">
                    <input type="radio" wire:model.live="categorySlug" value="" class="accent-[#EE4D2D]">
                    <span>Semua Kategori</span>
                </label>
                @foreach($categories as $cat)
                    <label class="flex items-center gap-2.5 text-sm text-[#212121] cursor-pointer">
                        <input type="radio" wire:model.live="categorySlug" value="{{ $cat->slug }}" class="accent-[#EE4D2D]">
                        <span>{{ $cat->name }}</span>
                    </label>
                @endforeach
            </div>

            <div class="space-y-2 border-t border-[#F3F4F6] pt-4">
                <div class="text-xs font-semibold text-[#757575] uppercase">Bahan</div>
                @foreach($availableMaterials as $mat)
                    <label class="flex items-center gap-2.5 text-sm text-[#212121] cursor-pointer">
                        <input type="checkbox" wire:model.live="materials" value="{{ $mat }}" class="w-4 h-4 rounded accent-[#EE4D2D]">
                        <span class="truncate">{{ $mat }}</span>
                    </label>
                @endforeach
            </div>

            <div class="space-y-2 border-t border-[#F3F4F6] pt-4">
                <div class="text-xs font-semibold text-[#757575] uppercase">Rentang Harga Satuan</div>
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" wire:model.live.debounce.400ms="minPrice" placeholder="Min Rp"
                        class="h-10 px-2.5 rounded-lg border border-[#E5E5E5] text-sm text-[#212121] focus:outline-none focus:border-[#EE4D2D]">
                    <input type="number" wire:model.live.debounce.400ms="maxPrice" placeholder="Maks Rp"
                        class="h-10 px-2.5 rounded-lg border border-[#E5E5E5] text-sm text-[#212121] focus:outline-none focus:border-[#EE4D2D]">
                </div>
            </div>
        </aside>

        {{-- Main Product Area --}}
        <div class="flex-1 space-y-5">
            <div class="bg-white border border-[#E5E5E5] rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
                <div class="contents md:flex md:items-center md:gap-3">
                    <button type="button" @click="drawerOpen = true"
                        class="order-2 lg:hidden h-10 px-3.5 rounded-xl border border-[#E5E5E5] text-sm font-medium text-[#212121] flex items-center gap-2 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        Filter
                    </button>
                    <h1 class="order-1 w-full md:order-none md:w-auto text-lg font-bold text-[#212121]">
                        {{ $search !== '' ? 'Hasil "' . $search . '"' : 'Semua Produk' }}
                    </h1>
                </div>

                <select wire:model.live="sort"
                    class="order-3 flex-1 min-w-0 md:order-none md:flex-none h-10 px-3.5 pr-8 rounded-xl border border-[#E5E5E5] text-sm text-[#212121] bg-white focus:outline-none focus:border-[#EE4D2D]">
                    <option value="terlaris">Urutkan: Terlaris</option>
                    <option value="termurah">Urutkan: Harga Terendah</option>
                    <option value="termahal">Urutkan: Harga Tertinggi</option>
                    <option value="terbaru">Urutkan: Terbaru</option>
                </select>
            </div>

            @if($products->count())
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="pt-4 flex flex-col items-center gap-3">
                    {{ $products->links() }}
                    <div class="text-[13px] text-[#212121]">
                        Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }} dari {{ $products->total() }} produk
                    </div>
                </div>
            @else
                <div class="bg-white border border-[#E5E5E5] rounded-xl p-12 text-center space-y-3">
                    <div class="text-base font-semibold text-[#212121]">Produk tidak ditemukan</div>
                    <p class="text-sm text-[#757575]">Coba hapus beberapa filter atau ubah kata kunci pencarian.</p>
                    <button type="button" wire:click="resetFilters"
                        class="h-10 px-5 rounded-xl bg-[#EE4D2D] text-white text-sm font-semibold">Reset Filter</button>
                </div>
            @endif
        </div>
    </div>

    {{-- Tablet/Mobile Full-Height Filter Drawer --}}
    <div x-show="drawerOpen" class="fixed inset-0 z-50 lg:hidden flex justify-end" style="display: none;">
        <div class="fixed inset-0 bg-gray-900/50" @click="drawerOpen = false"></div>
        <div class="relative w-[360px] max-w-[88vw] h-screen bg-white flex flex-col z-10">
            <div class="h-16 px-5 border-b border-[#E5E5E5] flex items-center justify-between shrink-0">
                <span class="text-lg font-bold text-[#212121]">Filter Produk</span>
                <div class="flex items-center gap-3">
                    <button type="button" wire:click="resetFilters" class="text-[13px] text-[#757575] hover:text-[#EE4D2D]">Hapus semua</button>
                    <button type="button" @click="drawerOpen = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-[#212121]">✕</button>
                </div>
            </div>
            <div class="flex-1 overflow-y-auto p-5 space-y-6">
                <div class="space-y-2">
                    <div class="text-xs font-semibold text-[#757575] uppercase">Kategori</div>
                    <label class="flex items-center gap-2.5 text-sm text-[#212121]">
                        <input type="radio" wire:model.live="categorySlug" value="" class="accent-[#EE4D2D]">
                        <span>Semua Kategori</span>
                    </label>
                    @foreach($categories as $cat)
                        <label class="flex items-center gap-2.5 text-sm text-[#212121]">
                            <input type="radio" wire:model.live="categorySlug" value="{{ $cat->slug }}" class="accent-[#EE4D2D]">
                            <span>{{ $cat->name }}</span>
                        </label>
                    @endforeach
                </div>
                <div class="space-y-2 border-t border-[#F3F4F6] pt-4">
                    <div class="text-xs font-semibold text-[#757575] uppercase">Bahan</div>
                    @foreach($availableMaterials as $mat)
                        <label class="flex items-center gap-2.5 text-sm text-[#212121]">
                            <input type="checkbox" wire:model.live="materials" value="{{ $mat }}" class="w-4 h-4 accent-[#EE4D2D]">
                            <span>{{ $mat }}</span>
                        </label>
                    @endforeach
                </div>
                <div class="space-y-2 border-t border-[#F3F4F6] pt-4">
                    <div class="text-xs font-semibold text-[#757575] uppercase">Rentang Harga</div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" wire:model.live.debounce.400ms="minPrice" placeholder="Min Rp" class="h-11 px-3 rounded-xl border border-[#E5E5E5] text-sm">
                        <input type="number" wire:model.live.debounce.400ms="maxPrice" placeholder="Maks Rp" class="h-11 px-3 rounded-xl border border-[#E5E5E5] text-sm">
                    </div>
                </div>
            </div>
            <div class="h-20 px-5 py-4 border-t border-[#E5E5E5] bg-white shrink-0">
                <button type="button" @click="drawerOpen = false"
                    class="w-full h-12 rounded-xl bg-[#EE4D2D] text-white text-[15px] font-semibold">
                    Terapkan Filter
                </button>
            </div>
        </div>
    </div>
</div>
