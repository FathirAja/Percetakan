<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 pb-28 lg:pb-10">
    <form wire:submit="placeOrder" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left Column: Guest/Customer Form & Courier --}}
        <div class="lg:col-span-7 space-y-5">
            <div class="bg-white border border-[#E5E5E5] rounded-2xl p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-[#212121]">Data Penerima & Alamat</h2>
                    @guest
                        <span class="text-xs text-[#757575]">Belanja tamu aktif · tanpa wajib daftar</span>
                    @endguest
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[13px] font-semibold text-[#212121] mb-1.5">Nama Lengkap / Perusahaan</label>
                        <input type="text" wire:model="customer_name" placeholder="Raka Pratama"
                            class="w-full h-11 px-3.5 rounded-xl border border-[#E5E5E5] text-sm focus:outline-none focus:border-[#EE4D2D]">
                        @error('customer_name') <div class="text-xs text-[#DC2626] mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-[#212121] mb-1.5">Nomor WhatsApp</label>
                        <input type="text" wire:model="customer_phone" placeholder="0812-3456-7890"
                            class="w-full h-11 px-3.5 rounded-xl border border-[#E5E5E5] text-sm focus:outline-none focus:border-[#EE4D2D]">
                        @error('customer_phone') <div class="text-xs text-[#DC2626] mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[13px] font-semibold text-[#212121] mb-1.5">Email (Opsional untuk salinan invoice)</label>
                        <input type="email" wire:model="customer_email" placeholder="nama@email.com"
                            class="w-full h-11 px-3.5 rounded-xl border border-[#E5E5E5] text-sm focus:outline-none focus:border-[#EE4D2D]">
                        @error('customer_email') <div class="text-xs text-[#DC2626] mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-[#212121] mb-1.5">Kota / Kabupaten</label>
                        <select wire:model="city_name" class="w-full h-11 px-3.5 rounded-xl border border-[#E5E5E5] text-sm bg-white">
                            <option value="Kota Cimahi">Kota Cimahi</option>
                            <option value="Kota Bandung">Kota Bandung</option>
                            <option value="Kab. Bandung Barat">Kab. Bandung Barat</option>
                            <option value="Jakarta Selatan">Jakarta Selatan</option>
                            <option value="Kota Surabaya">Kota Surabaya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-[#212121] mb-1.5">Kecamatan</label>
                        <select wire:model="district_name" class="w-full h-11 px-3.5 rounded-xl border border-[#E5E5E5] text-sm bg-white">
                            <option value="Cimahi Selatan">Cimahi Selatan</option>
                            <option value="Cimahi Tengah">Cimahi Tengah</option>
                            <option value="Sumur Bandung">Sumur Bandung</option>
                            <option value="Coblong">Coblong</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[13px] font-semibold text-[#212121] mb-1.5">Alamat Lengkap</label>
                        <textarea wire:model="shipping_address" rows="3" placeholder="Nama jalan, nomor rumah/gedung, patokan"
                            class="w-full p-3.5 rounded-xl border border-[#E5E5E5] text-sm focus:outline-none focus:border-[#EE4D2D]"></textarea>
                        @error('shipping_address') <div class="text-xs text-[#DC2626] mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="bg-white border border-[#E5E5E5] rounded-2xl p-5 sm:p-6 space-y-3">
                <h2 class="text-lg font-bold text-[#212121]">Pilih Pengiriman</h2>
                @foreach($couriers as $key => $c)
                    <label class="flex items-center justify-between p-3.5 rounded-xl border cursor-pointer {{ $courier_key === $key ? 'border-[#EE4D2D] bg-[#FFF1EC]' : 'border-[#E5E5E5]' }}">
                        <div class="flex items-center gap-3">
                            <input type="radio" wire:model.live="courier_key" value="{{ $key }}" class="accent-[#EE4D2D]">
                            <span class="text-sm font-medium text-[#212121]">{{ $c['label'] }}</span>
                        </div>
                        <span class="text-sm font-semibold text-[#212121]">
                            {{ $c['cost'] === 0 ? 'Gratis' : 'Rp ' . number_format($c['cost'], 0, ',', '.') }}
                        </span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Right Column: Sticky Summary --}}
        <aside class="lg:col-span-5 bg-white border border-[#E5E5E5] rounded-2xl p-5 space-y-4 lg:sticky lg:top-20">
            <h2 class="text-base font-bold text-[#212121]">Ringkasan Pesanan</h2>

            <div class="divide-y divide-[#F3F4F6]">
                @foreach($summary['items'] as $item)
                    <div class="py-3 grid grid-cols-[48px_1fr_auto] gap-3 items-start">
                        <img src="{{ $item['product']->firstImageUrl() }}" alt="" class="w-12 h-12 rounded-lg object-cover border border-[#E5E5E5]">
                        <div class="min-w-0">
                            <div class="text-[13px] font-medium text-[#212121] line-clamp-2">{{ $item['product']->name }}</div>
                            <div class="text-xs text-[#757575] truncate mt-0.5">{{ $item['qty'] }} {{ $item['product']->unit }} · {{ $item['variant']->material }}</div>
                        </div>
                        <div class="text-sm font-semibold text-[#212121] whitespace-nowrap">
                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="space-y-2 text-sm border-t border-[#E5E5E5] pt-3">
                <div class="flex justify-between">
                    <span class="text-[#757575]">Subtotal Produk</span>
                    <span class="text-[#212121]">Rp {{ number_format($summary['subtotal'], 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#757575]">Ongkos Kirim</span>
                    <span class="text-[#212121]">Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
                </div>
                @if($summary['discount'] > 0)
                    <div class="flex justify-between text-[#15803D] font-medium">
                        <span>Diskon ({{ $summary['voucher']->code }})</span>
                        <span>−Rp {{ number_format($summary['discount'], 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>

            <div class="border-t border-[#E5E5E5] pt-3 flex justify-between items-baseline">
                <span class="text-base font-semibold text-[#212121]">Total Tagihan</span>
                <span class="text-2xl font-bold text-[#EE4D2D]">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
            </div>

            <button type="submit"
                class="hidden lg:flex w-full h-12 rounded-xl bg-[#EE4D2D] hover:bg-[#D73B1C] text-white text-[15px] font-semibold items-center justify-center cursor-pointer">
                Bayar Sekarang
            </button>
        </aside>

        {{-- Tablet/Mobile Sticky Bottom Bar --}}
        <div class="lg:hidden fixed bottom-0 inset-x-0 h-16 bg-white border-t border-[#E5E5E5] px-4 flex items-center justify-between gap-4 z-40">
            <div>
                <div class="text-xs text-[#757575]">Total</div>
                <div class="text-lg font-bold text-[#EE4D2D]">Rp {{ number_format($grandTotal, 0, ',', '.') }}</div>
            </div>
            <button type="submit" class="h-11 px-6 rounded-xl bg-[#EE4D2D] text-white text-sm font-semibold">
                Bayar Sekarang
            </button>
        </div>
    </form>
</div>
