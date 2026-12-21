<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    <div class="text-xs text-[#757575] mb-5">
        <a href="{{ route('home') }}" class="hover:text-[#EE4D2D]">Beranda</a>
        <span class="mx-1.5">/</span>
        <a href="{{ route('catalog', ['kategori' => $product->category->slug]) }}" class="hover:text-[#EE4D2D]">{{ $product->category->name }}</a>
        <span class="mx-1.5">/</span>
        <span class="text-[#212121] font-medium">{{ $product->name }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Left Column: Gallery + Tabs (Sticky on desktop) --}}
        <div class="lg:col-span-5 lg:sticky lg:top-24 space-y-5">
            <div class="bg-[#F5F5F4] rounded-xl p-4 sm:p-6 border border-[#E5E5E5]">
                <div class="aspect-square bg-white rounded-xl overflow-hidden border border-[#E5E5E5]">
                    @php
                        $images = $product->images ?: [null];
                        $activeImg = $images[$activeImageIndex] ?? $images[0];
                        $activeUrl = $activeImg
                            ? (str_starts_with($activeImg, 'http') || str_starts_with($activeImg, '/') ? $activeImg : \Illuminate\Support\Facades\Storage::disk('public')->url($activeImg))
                            : $product->firstImageUrl();
                    @endphp
                    <img src="{{ $activeUrl }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
                </div>

                @if(count($images) > 1)
                    <div class="flex gap-3 mt-4">
                        @foreach($images as $idx => $img)
                            @php $thumbUrl = str_starts_with($img, 'http') || str_starts_with($img, '/') ? $img : \Illuminate\Support\Facades\Storage::disk('public')->url($img); @endphp
                            <button type="button" wire:click="$set('activeImageIndex', {{ $idx }})"
                                class="w-[72px] h-[72px] rounded-xl overflow-hidden bg-white border-2 {{ $activeImageIndex === $idx ? 'border-[#EE4D2D]' : 'border-[#E5E5E5]' }}">
                                <img src="{{ $thumbUrl }}" alt="" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white border border-[#E5E5E5] rounded-xl p-5 space-y-4">
                <div class="flex gap-5 border-b border-[#E5E5E5]">
                    <button type="button" wire:click="$set('activeTab', 'rincian')"
                        class="pb-3 text-sm cursor-pointer border-b-2 {{ $activeTab === 'rincian' ? 'border-[#EE4D2D] text-[#EE4D2D] font-semibold' : 'border-transparent text-[#757575] font-medium' }}">
                        Rincian Produk
                    </button>
                    <button type="button" wire:click="$set('activeTab', 'spesifikasi')"
                        class="pb-3 text-sm cursor-pointer border-b-2 {{ $activeTab === 'spesifikasi' ? 'border-[#EE4D2D] text-[#EE4D2D] font-semibold' : 'border-transparent text-[#757575] font-medium' }}">
                        Spesifikasi
                    </button>
                </div>

                @if($activeTab === 'rincian')
                    <div class="text-sm text-[#212121] leading-relaxed whitespace-pre-line">{{ $product->description }}</div>
                @else
                    <div class="text-sm text-[#212121] leading-relaxed whitespace-pre-line">
                        {{ $product->specs ?: "Satuan: {$product->unit}\nEstimasi pengerjaan: {$product->lead_time_days} hari kerja." }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Right Column: Configurator + Tiers + Upload + Breakdown --}}
        <div class="lg:col-span-7 space-y-5">
            <div class="bg-white border border-[#E5E5E5] rounded-xl p-5 sm:p-6 space-y-5">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="px-2.5 py-1 rounded-full bg-[#F3F4F6] text-[#212121] font-medium">{{ $product->formattedSold() }} Terjual</span>
                    <span class="px-2.5 py-1 rounded-full bg-[#DCFCE7] text-[#15803D] font-semibold">Pengerjaan {{ $product->lead_time_days }} hari</span>
                </div>

                <h1 class="text-xl sm:text-2xl font-bold text-[#212121]">{{ $product->name }}</h1>

                <div class="flex flex-wrap items-baseline gap-x-2 gap-y-1">
                    @if($variant)
                        <span class="text-2xl sm:text-3xl font-bold text-[#EE4D2D]">
                            Rp {{ number_format($breakdown['unit_price'] ?? $variant->basePrice(), 0, ',', '.') }}
                        </span>
                        <span class="text-sm text-[#757575]">/{{ $product->unit }}</span>
                    @else
                        <span class="text-2xl sm:text-3xl font-bold text-[#EE4D2D]">
                            @if($minPrice !== $maxPrice)
                                Rp {{ number_format($minPrice, 0, ',', '.') }} - Rp {{ number_format($maxPrice, 0, ',', '.') }}
                            @else
                                Rp {{ number_format($minPrice, 0, ',', '.') }}
                            @endif
                        </span>
                        <span class="text-sm text-[#757575]">/{{ $product->unit }}</span>
                    @endif
                </div>
                @if(! $variant && $minPrice !== $maxPrice)
                    <div class="text-xs text-[#757575]">Mulai dari Rp {{ number_format($minPrice, 0, ',', '.') }} — pilih variasi untuk melihat harga pasti.</div>
                @endif

                {{-- Chip Groups per Sumbu Variasi --}}
                <div class="space-y-4 pt-2 border-t border-[#F3F4F6]">
                    @foreach($product->variationAxes as $axis)
                        <div class="space-y-2">
                            <div class="text-[13px] font-semibold text-[#212121]">{{ $axis->name }}</div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($axis->options as $opt)
                                    @php
                                        $active = (int) ($selected[$axis->id] ?? 0) === $opt->id;
                                        $available = $this->optionAvailable($axis->id, $opt->id) || $active;
                                    @endphp
                                    <button type="button" wire:click="selectOption({{ $axis->id }}, {{ $opt->id }})" @disabled(! $available)
                                        class="min-h-10 px-3.5 rounded-lg text-[13px] border flex items-center gap-2 transition {{ ! $available ? 'border-[#E5E5E5] bg-gray-50 text-[#9CA3AF] line-through cursor-not-allowed' : ($active ? 'border-[#EE4D2D] border-[1.5px] bg-[#FFF1EC] text-[#EE4D2D] font-semibold cursor-pointer' : 'border-[#E5E5E5] bg-white text-[#212121] font-medium hover:border-[#EE4D2D] cursor-pointer') }}">
                                        @if($opt->imageUrl())
                                            <img src="{{ $opt->imageUrl() }}" alt="{{ $opt->name }}" class="w-7 h-7 rounded-md object-cover border border-[#E5E5E5]">
                                        @endif
                                        <span>{{ $opt->name }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    @if($variant)
                        <div class="text-xs text-[#757575] space-y-0.5">
                            <div>Dipilih: {{ $variant->label() }}</div>
                            <div>
                                Stok: {{ number_format($variant->stock, 0, ',', '.') }} {{ $product->unit }}
                                @if($variant->sku) · SKU: {{ $variant->sku }} @endif
                                · Berat: {{ $variant->weight_gram }} g/{{ $product->unit }}
                            </div>
                        </div>
                    @else
                        <div class="text-xs text-[#757575]">Pilih semua variasi untuk melihat stok &amp; harga pasti.</div>
                    @endif
                </div>

                {{-- Price Tier Table (Desktop canonical colors: #475569 header, #B91C1C / #FEF2F2 active row) --}}
                @if($variant && $variant->priceTiers->count())
                    <div class="border border-[#E5E5E5] rounded-xl overflow-hidden">
                        <div class="grid grid-cols-2 bg-[#F9FAFB] px-4 py-2.5 text-xs font-semibold text-[#475569]">
                            <span>Jumlah</span>
                            <span class="text-right">Harga /{{ $product->unit }}</span>
                        </div>
                        @foreach($variant->priceTiers as $tier)
                            @php
                                $isCurrent = $qty >= $tier->min_qty && ($tier->max_qty === null || $qty <= $tier->max_qty);
                                $rangeLabel = $tier->max_qty
                                    ? number_format($tier->min_qty, 0, ',', '.') . ' – ' . number_format($tier->max_qty, 0, ',', '.') . ' ' . $product->unit
                                    : '≥ ' . number_format($tier->min_qty, 0, ',', '.') . ' ' . $product->unit;
                            @endphp
                            <div class="grid grid-cols-2 px-4 py-2.5 text-[13px] border-t border-[#F3F4F6] {{ $isCurrent ? 'bg-[#FEF2F2] text-[#B91C1C] font-semibold' : 'text-[#212121]' }}">
                                <span>{{ $rangeLabel }}</span>
                                <span class="text-right">Rp {{ number_format($tier->unit_price, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Upload File Desain --}}
                <div class="space-y-3 pt-2 border-t border-[#F3F4F6]">
                    <div class="text-[13px] font-semibold text-[#212121]">Upload File Desain</div>

                    <label class="block border border-dashed border-[#D4D4D4] hover:border-[#EE4D2D] rounded-xl px-4 py-3 cursor-pointer bg-[#FAFAFA]">
                        <input type="file" wire:model="designUpload" class="sr-only" accept=".pdf,.jpg,.jpeg,.png,.zip,.rar">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                            <span class="text-[#212121]">Tarik file ke sini atau <span class="text-[#EE4D2D] font-semibold underline">Pilih File</span></span>
                            <span wire:loading wire:target="designUpload" class="text-xs font-semibold text-[#EE4D2D]">Mengunggah…</span>
                        </div>
                        <div class="text-xs text-[#757575] mt-1">PDF, JPG, ZIP, RAR · maks 50MB · rekomendasi 300 DPI</div>
                    </label>

                    @error('designUpload')
                        <div class="text-xs font-medium text-[#DC2626]">{{ $message }}</div>
                    @enderror

                    @if($uploadedName)
                        <div class="border border-[#E5E5E5] rounded-xl px-4 h-16 flex items-center justify-between gap-3 bg-white">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-8 h-8 rounded-lg bg-[#FEF2F2] text-[#DC2626] text-xs font-bold flex items-center justify-center shrink-0">FILE</span>
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-[#212121] truncate" title="{{ $uploadedName }}">{{ $uploadedName }}</div>
                                    <div class="text-xs text-[#757575]">{{ number_format(($uploadedSize ?? 0) / 1048576, 2, ',', '.') }} MB</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full bg-[#DCFCE7] text-[#15803D] text-xs font-semibold">✓ Siap dicetak</span>
                                <button type="button" wire:click="removeUpload" class="text-xs font-medium text-[#DC2626] hover:underline cursor-pointer">Hapus</button>
                            </div>
                        </div>
                    @endif

                    <div class="bg-[#FFFBEB] border border-[#FDE68A] rounded-xl px-3.5 py-2.5 text-xs text-[#92400E]">
                        Cetak memakai CMYK. Hasil bisa berbeda 5–10% dari warna di layar.
                    </div>
                </div>

                {{-- Quantity Stepper + Validation --}}
                @if($variant)
                    <div class="space-y-2 pt-2 border-t border-[#F3F4F6]">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="text-[13px] font-semibold text-[#212121]">Jumlah Pesanan ({{ $product->unit }})</div>
                                <div class="text-xs text-[#757575]">
                                    Min. order {{ $product->min_order }} {{ $product->unit }}
                                    @if($product->multiple > 1) · kelipatan {{ $product->multiple }} @endif
                                    · Stok {{ number_format($variant->stock, 0, ',', '.') }}
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button" wire:click="stepQty(-1)"
                                    class="w-9 h-9 rounded-lg border border-[#E5E5E5] text-[#212121] font-semibold hover:border-[#EE4D2D] cursor-pointer">
                                    −
                                </button>
                                <input type="number" wire:model.live.debounce.300ms="qty"
                                    class="w-20 h-9 rounded-lg border border-[#E5E5E5] text-center text-sm font-semibold text-[#212121]">
                                <button type="button" wire:click="stepQty(1)"
                                    class="h-9 px-2.5 rounded-lg border border-[#E5E5E5] text-[#212121] text-xs font-semibold hover:border-[#EE4D2D] cursor-pointer">
                                    +{{ $product->multiple }}
                                </button>
                            </div>
                        </div>
                        @if($qtyError)
                            <div class="text-xs font-semibold text-[#DC2626]">{{ $qtyError }}</div>
                        @endif
                    </div>
                @endif

                {{-- Breakdown & CTA --}}
                @if($breakdown)
                    <div class="bg-[#FAFAFA] border border-[#E5E5E5] rounded-xl p-4 space-y-2 text-sm">
                        <div class="flex justify-between text-[#757575]">
                            <span>Barang ({{ number_format($qty, 0, ',', '.') }} × Rp {{ number_format($breakdown['unit_price'], 0, ',', '.') }})</span>
                            <span class="text-[#212121] font-medium">Rp {{ number_format($breakdown['goods_total'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-[#757575]">
                            <span>Finishing</span>
                            <span class="text-[#212121] font-medium">Rp {{ number_format($breakdown['finishing_total'], 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-[#E5E5E5] pt-2 flex justify-between items-baseline">
                            <span class="font-semibold text-[#212121]">Subtotal</span>
                            <span class="text-xl font-bold text-[#EE4D2D]">Rp {{ number_format($breakdown['subtotal'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endif

                @if($actionNotice)
                    <div class="bg-[#DCFCE7] border border-[#BBF7D0] text-[#15803D] text-sm font-medium px-4 py-2.5 rounded-xl flex items-center justify-between">
                        <span>{{ $actionNotice }}</span>
                        <a href="{{ route('cart') }}" class="font-bold underline">Lihat Keranjang →</a>
                    </div>
                @endif

                <div class="grid grid-cols-[44px_44px_1fr] items-center gap-2 pt-1">
                    <button type="button" wire:click="addToCart(false)" @disabled(! $variant)
                        aria-label="Tambah ke keranjang" title="Tambah ke keranjang"
                         class="h-11 w-11 rounded-xl border border-[#D4D7D4] hover:border-[#EE4D2D] text-[#383D48] inline-flex items-center justify-center cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </button>
                    <a href="https://wa.me/{{ config('forit.sales_wa') }}?text={{ urlencode('Halo ForIT, saya mau tanya produk: ' . $product->name) }}"
                         target="_blank" rel="noopener" aria-label="Tanya Admin via WhatsApp" title="Tanya Admin via WhatsApp"
                         class="h-11 w-11 rounded-xl bg-[#16A34A] hover:bg-[#15803D] text-white inline-flex items-center justify-center">
                         <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.03 2a9.97 9.97 0 00-8.49 15.22L2 22l4.9-1.48A9.97 9.97 0 1012.03 2z"/></svg>
                     </a>
                     <button type="button" wire:click="addToCart(true)" @disabled(! $variant)
                        class="flex-1 min-w-[160px] h-11 px-6 rounded-xl bg-[#EE4D2D] hover:bg-[#D73B1C] text-white text-[15px] font-semibold cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                        Beli Sekarang
                    </button>
                    <a href="https://wa.me/{{ config('forit.sales_wa') }}?text={{ urlencode('Halo ForIT, saya mau tanya produk: ' . $product->name) }}"
                        target="_blank" rel="noopener"
                        class="hidden"
                        Tanya Admin
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
