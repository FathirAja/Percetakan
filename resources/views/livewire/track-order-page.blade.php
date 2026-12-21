<div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 space-y-6">
    <div class="text-xs text-[#757575]">
        <a href="{{ route('home') }}" class="hover:text-[#EE4D2D]">Beranda</a>
        <span class="mx-1.5">/</span>
        <span class="text-[#212121] font-medium">Lacak Pesanan</span>
    </div>

    <div class="bg-white border border-[#E5E5E5] rounded-2xl p-6 space-y-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#212121]">Lacak Pesanan</h1>
            <p class="text-sm text-[#757575] mt-1">Masukkan kode pesanan (contoh: <strong class="text-[#212121]">FIT-20261214-0842</strong>).</p>
        </div>

        <form wire:submit="search" class="flex flex-col sm:flex-row gap-3">
            <input type="text" wire:model="orderCode" placeholder="FIT-20261214-0842"
                class="flex-1 h-11 px-4 rounded-xl border border-[#E5E5E5] text-sm uppercase text-[#212121] focus:outline-none focus:border-[#EE4D2D]">
            <button type="submit" class="h-11 px-6 rounded-xl bg-[#EE4D2D] hover:bg-[#D73B1C] text-white text-sm font-semibold cursor-pointer">
                Lacak
            </button>
        </form>

        @if(session('paid_success'))
            <div class="bg-[#DCFCE7] border border-[#BBF7D0] text-[#15803D] text-sm font-medium px-4 py-3 rounded-xl">
                {{ session('paid_success') }}
            </div>
        @endif

        @if($error)
            <div class="bg-[#FEF2F2] border border-[#FECACA] text-[#DC2626] text-sm font-medium px-4 py-3 rounded-xl">{{ $error }}</div>
        @endif
    </div>

    @if($order)
        @php
            $steps = [
                'menunggu_pembayaran' => 'Menunggu Bayar',
                'menunggu_cek_file' => 'Cek File',
                'produksi' => 'Produksi',
                'dikirim' => 'Dikirim',
                'selesai' => 'Selesai',
            ];
            $keys = array_keys($steps);
            $currentIndex = array_search($order->status, $keys, true);
            if ($currentIndex === false) { $currentIndex = 0; }
        @endphp

        <div class="bg-white border border-[#E5E5E5] rounded-2xl p-6 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#F3F4F6] pb-4">
                <div>
                    <div class="text-xs text-[#757575]">Kode Pesanan</div>
                    <div class="text-xl font-bold text-[#212121]">{{ $order->order_code }}</div>
                    <div class="text-xs text-[#757575] mt-0.5">{{ $order->created_at->format('d M Y, H.i') }} · {{ $order->customer_name }}</div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->payment_status === 'paid' ? 'bg-[#DCFCE7] text-[#15803D]' : 'bg-[#FEF3C7] text-[#B45309]' }}">
                        {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Bayar' }}
                    </span>
                    @if($order->payment_status !== 'paid')
                        <a href="{{ route('payment.mock', $order->order_code) }}" class="h-9 px-4 rounded-xl bg-[#EE4D2D] text-white text-xs font-semibold inline-flex items-center">
                            Bayar Sekarang
                        </a>
                    @endif
                </div>
            </div>

            {{-- Horizontal Progress Line --}}
            <div class="overflow-x-auto pb-2">
                <div class="min-w-[520px] grid grid-cols-5 gap-2">
                    @foreach($steps as $k => $label)
                        @php
                            $idx = array_search($k, $keys, true);
                            $done = $idx < $currentIndex || $order->status === 'selesai';
                            $curr = $idx === $currentIndex && $order->status !== 'selesai';
                        @endphp
                        <div class="flex flex-col items-center text-center gap-2">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $done ? 'bg-[#16A34A] text-white' : ($curr ? 'bg-[#FFF1EC] border-2 border-[#EE4D2D] text-[#EE4D2D]' : 'bg-[#F3F4F6] text-[#757575]') }}">
                                {{ $done ? '✓' : ($idx + 1) }}
                            </div>
                            <div class="text-xs {{ $curr ? 'font-bold text-[#EE4D2D]' : ($done ? 'font-semibold text-[#212121]' : 'text-[#757575]') }}">
                                {{ $label }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Items + Summary --}}
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 pt-2 border-t border-[#F3F4F6]">
                <div class="md:col-span-7 space-y-3">
                    <h2 class="text-sm font-bold text-[#212121]">Ringkasan Item</h2>
                    <div class="divide-y divide-[#F3F4F6]">
                        @foreach($order->items as $item)
                            <div class="py-3 flex items-start gap-3">
                                <img src="{{ $item->product ? $item->product->firstImageUrl() : 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="80" height="80"><rect width="80" height="80" fill="#FFF1EC"/></svg>') }}"
                                    alt="" class="w-12 h-12 rounded-lg object-cover border border-[#E5E5E5] shrink-0">
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-semibold text-[#212121] truncate">{{ $item->product_name }}</div>
                                    <div class="text-xs text-[#757575]">{{ $item->qty }} {{ $item->unit }} · {{ $item->variant_snapshot }}</div>
                                    <div class="text-xs mt-1 text-[#757575]">File: {{ $item->design_file_name ?? 'Belum ada' }}</div>
                                </div>
                                <div class="text-sm font-semibold text-[#212121] whitespace-nowrap">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="md:col-span-5 bg-[#FAFAFA] border border-[#E5E5E5] rounded-xl p-4 space-y-3">
                    <div class="space-y-1.5 text-sm">
                        <div class="flex justify-between"><span class="text-[#757575]">Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span class="text-[#757575]">Ongkir ({{ $order->courier }})</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
                        @if($order->discount_amount > 0)
                            <div class="flex justify-between text-[#15803D]"><span>Diskon ({{ $order->voucher_code }})</span><span>−Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span></div>
                        @endif
                        <div class="flex justify-between pt-2 border-t border-[#E5E5E5] font-bold text-base">
                            <span>Total</span>
                            <span class="text-[#EE4D2D]">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="space-y-2 pt-2">
                        <a href="https://wa.me/{{ config('forit.sales_wa') }}?text={{ urlencode('Halo ForIT, cek status pesanan ' . $order->order_code) }}"
                            target="_blank" rel="noopener"
                            class="w-full h-10 rounded-xl bg-[#16A34A] hover:bg-[#15803D] text-white text-sm font-semibold flex items-center justify-center">
                            Hubungi via WhatsApp
                        </a>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('order.invoice', $order->order_code) }}" target="_blank"
                                class="h-10 rounded-xl border border-[#E5E5E5] bg-white text-xs font-semibold text-[#212121] flex items-center justify-center hover:border-[#EE4D2D]">
                                Unduh Invoice
                            </a>
                            <button type="button" wire:click="reorder"
                                class="h-10 rounded-xl border border-[#E5E5E5] bg-white text-xs font-semibold text-[#212121] hover:border-[#EE4D2D] cursor-pointer">
                                Pesan Lagi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
