<x-layouts.app title="Pembayaran — ForIT" :minimalHeader="true">
    <div class="max-w-lg mx-auto px-4 py-10">
        <div class="bg-white border border-[#E5E5E5] rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-[#757575]">Kode Pesanan</div>
                    <div class="text-lg font-bold text-[#212121]">{{ $order->order_code }}</div>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#FEF3C7] text-[#B45309] text-xs font-semibold">Mode Simulasi Lokal</span>
            </div>

            <div class="bg-[#FFF1EC] border border-[#FFD6C9] rounded-xl p-4 text-center space-y-1">
                <div class="text-xs text-[#757575]">Total Pembayaran</div>
                <div class="text-3xl font-bold text-[#EE4D2D]">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
            </div>

            <div class="border border-[#E5E5E5] rounded-xl p-4 space-y-3 text-center">
                <div class="text-sm font-semibold text-[#212121]">Scan QRIS / Virtual Account (Simulasi)</div>
                <div class="w-40 h-40 mx-auto rounded-xl border border-dashed border-[#D4D4D4] bg-[#FAFAFA] flex items-center justify-center text-xs text-[#757575]">
                    QRIS ForIT<br>{{ $order->order_code }}
                </div>
                <div class="text-xs text-[#757575]">
                    Setelah mengintegrasikan Midtrans Snap di <code>.env</code>, halaman ini otomatis menampilkan popup pembayaran asli.
                </div>
            </div>

            <form action="{{ route('payment.confirm', $order->order_code) }}" method="POST" class="space-y-3">
                @csrf
                <button type="submit"
                    class="w-full h-12 rounded-xl bg-[#EE4D2D] hover:bg-[#D73B1C] text-white text-[15px] font-semibold cursor-pointer">
                    Simulasi Bayar Lunas
                </button>
                <a href="{{ route('track', ['kode' => $order->order_code]) }}"
                    class="block text-center text-sm font-medium text-[#757575] hover:text-[#212121]">
                    Cek Status Pesanan →
                </a>
            </form>
        </div>
    </div>
</x-layouts.app>
