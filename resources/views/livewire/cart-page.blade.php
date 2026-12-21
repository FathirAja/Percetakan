<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    <h1 class="text-2xl font-bold text-[#212121] mb-6">Keranjang Belanja</h1>

    @if($cartError)
        <div class="mb-4 bg-[#FEF2F2] border border-[#FECACA] text-[#DC2626] px-4 py-3 rounded-xl text-sm font-medium">{{ $cartError }}</div>
    @endif

    @if(empty($summary['items']))
        <div class="bg-white border border-[#E5E5E5] rounded-2xl p-12 text-center space-y-4">
            <div class="text-lg font-bold text-[#212121]">Keranjang belanja masih kosong</div>
            <p class="text-sm text-[#757575]">Pilih produk cetak, atur spesifikasi dan jumlah, lalu unggah file desainmu.</p>
            <a href="{{ route('catalog') }}" class="inline-flex h-11 px-6 rounded-xl bg-[#EE4D2D] text-white text-sm font-semibold items-center">
                Jelajahi Katalog
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Cart Items --}}
            <div class="lg:col-span-8 space-y-4">
                @foreach($summary['items'] as $item)
                    <div class="bg-white border border-[#E5E5E5] rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row gap-4">
                        <img src="{{ $item['product']->firstImageUrl() }}" alt="{{ $item['product']->name }}"
                            class="w-20 h-20 rounded-xl object-cover border border-[#E5E5E5] shrink-0">

                        <div class="flex-1 min-w-0 space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <a href="{{ route('product.show', $item['product']->slug) }}" class="text-base font-semibold text-[#212121] hover:text-[#EE4D2D]">
                                        {{ $item['product']->name }}
                                    </a>
                                    <div class="text-xs text-[#757575] mt-0.5">{{ $item['variant']->label() }}</div>
                                </div>
                                <button type="button" wire:click="removeItem('{{ $item['key'] }}')"
                                    class="text-xs text-[#757575] hover:text-[#DC2626] cursor-pointer">Hapus</button>
                            </div>

                            {{-- Actionable File Chip: Lihat / Ganti --}}
                            <div class="inline-flex flex-wrap items-center gap-2 min-h-[32px] bg-[#F9FAFB] border border-[#E5E5E5] rounded-lg px-2.5 py-1">
                                <span class="text-xs font-medium text-[#212121] max-w-[180px] truncate">
                                    {{ $item['design_file_name'] ?? 'Belum ada file desain' }}
                                </span>
                                @if($item['design_file_path'])
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item['design_file_path']) }}"
                                        target="_blank" class="text-xs font-semibold text-[#2563EB] hover:underline">Lihat</a>
                                @endif
                                <button type="button" wire:click="openReplace('{{ $item['key'] }}')"
                                    class="text-xs font-semibold text-[#EE4D2D] hover:underline cursor-pointer">Ganti</button>
                            </div>

                            @if($replacingKey === $item['key'])
                                <div class="p-3 rounded-xl bg-[#FFF1EC] border border-[#FFD6C9] flex flex-wrap items-center gap-3">
                                    <input type="file" wire:model="replacementFile" accept=".pdf,.jpg,.jpeg,.png,.zip,.rar" class="text-xs">
                                    <button type="button" wire:click="$set('replacingKey', null)" class="text-xs text-[#757575] underline">Batal</button>
                                </div>
                            @endif

                            {{-- Stepper + Breakdown --}}
                            <div class="pt-2 flex flex-wrap items-end justify-between gap-4 border-t border-[#F3F4F6]">
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" wire:click="stepItemQty('{{ $item['key'] }}', -1, {{ $item['product']->multiple }})"
                                            class="w-8 h-8 rounded-lg border border-[#E5E5E5] text-sm font-semibold cursor-pointer">−</button>
                                        <span class="w-12 text-center text-sm font-semibold text-[#212121]">{{ $item['qty'] }}</span>
                                        <button type="button" wire:click="stepItemQty('{{ $item['key'] }}', 1, {{ $item['product']->multiple }})"
                                            class="h-8 px-2 rounded-lg border border-[#E5E5E5] text-xs font-semibold cursor-pointer">
                                            +{{ $item['product']->multiple }}
                                        </button>
                                    </div>
                                    @if($item['product']->multiple > 1)
                                        <div class="text-[11px] text-[#757575] mt-1">kelipatan {{ $item['product']->multiple }} {{ $item['product']->unit }}</div>
                                    @endif
                                </div>

                                <div class="min-w-[160px] text-xs space-y-1">
                                    <div class="flex justify-between gap-4 text-[#757575]">
                                        <span>Barang</span>
                                        <span class="text-[#212121]">Rp {{ number_format($item['goods_total'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between gap-4 text-[#757575]">
                                        <span>Finishing</span>
                                        <span class="text-[#212121]">Rp {{ number_format($item['finishing_total'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between gap-4 pt-1 border-t border-[#F3F4F6] text-sm font-bold text-[#212121]">
                                        <span>Subtotal</span>
                                        <span>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Summary Card --}}
            <aside class="lg:col-span-4 bg-white border border-[#E5E5E5] rounded-2xl p-5 space-y-4 lg:sticky lg:top-24">
                <h2 class="text-base font-bold text-[#212121]">Ringkasan Belanja</h2>

                {{-- Voucher Input + Applied Chip --}}
                @if($summary['voucher'])
                    <div>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FFF1EC] border border-[#FFD6C9] text-xs font-semibold text-[#EE4D2D]">
                            {{ $summary['voucher']->code }}
                            <button type="button" wire:click="removeVoucher" class="cursor-pointer">×</button>
                        </span>
                    </div>
                @endif

                <div class="flex gap-2">
                    <input type="text" wire:model="voucherInput" placeholder="Kode voucher (cth: UMKM15)"
                        class="flex-1 h-10 px-3 rounded-lg border border-[#E5E5E5] text-sm text-[#212121] focus:outline-none focus:border-[#EE4D2D]">
                    <button type="button" wire:click="applyVoucher"
                        class="h-10 px-4 rounded-lg bg-[#EE4D2D] hover:bg-[#D73B1C] text-white text-sm font-semibold cursor-pointer">
                        Pakai
                    </button>
                </div>
                @if($voucherError)
                    <div class="text-xs font-medium text-[#DC2626]">{{ $voucherError }}</div>
                @endif

                <div class="space-y-2 text-sm border-t border-[#F3F4F6] pt-3">
                    <div class="flex justify-between">
                        <span class="text-[#757575]">Subtotal ({{ $summary['count'] }} produk)</span>
                        <span class="text-[#212121] font-medium">Rp {{ number_format($summary['subtotal'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#757575]">Ongkos Kirim</span>
                        <span class="text-[#757575]">Dihitung di checkout</span>
                    </div>
                    @if($summary['discount'] > 0)
                        <div class="flex justify-between text-[#15803D] font-medium">
                            <span>Diskon ({{ $summary['voucher']->code }})</span>
                            <span>−Rp {{ number_format($summary['discount'], 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>

                <div class="border-t border-[#E5E5E5] pt-3">
                    <div class="flex justify-between items-baseline">
                        <span class="text-base font-semibold text-[#212121]">Total</span>
                        <span class="text-xl font-bold text-[#EE4D2D] whitespace-nowrap">
                            Rp {{ number_format($summary['total_before_shipping'], 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="text-xs text-[#757575] mt-1">Belum termasuk ongkos kirim</div>
                </div>

                <a href="{{ route('checkout') }}"
                    class="block w-full h-11 rounded-xl bg-[#EE4D2D] hover:bg-[#D73B1C] text-white text-[15px] font-semibold flex items-center justify-center">
                    Lanjut ke Checkout
                </a>
                <a href="{{ route('catalog') }}" class="block text-center text-sm font-medium text-[#757575] hover:text-[#212121]">
                    Lanjut Belanja
                </a>
            </aside>
        </div>
    @endif
</div>
