<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_code }} — ForIT</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white text-[#212121] p-8 max-w-3xl mx-auto space-y-6">
    <div class="flex justify-between items-start border-b border-[#E5E5E5] pb-5">
        <div>
            <div class="text-2xl font-bold text-[#EE4D2D]">ForIT</div>
            <div class="text-xs text-[#757575]">{{ config('forit.company') }}</div>
            <div class="text-xs text-[#757575] max-w-sm mt-1">{{ config('forit.address') }}</div>
        </div>
        <div class="text-right">
            <div class="text-lg font-bold">INVOICE</div>
            <div class="text-sm font-semibold">{{ $order->order_code }}</div>
            <div class="text-xs text-[#757575]">{{ $order->created_at->format('d M Y H:i') }}</div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-6 text-sm">
        <div>
            <div class="text-xs text-[#757575] font-semibold uppercase">Kepada</div>
            <div class="font-semibold mt-1">{{ $order->customer_name }}</div>
            <div>{{ $order->customer_phone }}</div>
            <div class="text-[#757575]">{{ $order->shipping_address }}, {{ $order->district_name }}, {{ $order->city_name }}</div>
        </div>
        <div class="text-right">
            <div class="text-xs text-[#757575] font-semibold uppercase">Status Pembayaran</div>
            <div class="font-bold mt-1 {{ $order->payment_status === 'paid' ? 'text-[#15803D]' : 'text-[#B45309]' }}">
                {{ $order->payment_status === 'paid' ? 'LUNAS' : 'BELUM BAYAR' }}
            </div>
            <div class="text-xs text-[#757575] mt-1">Kurir: {{ $order->courier }}</div>
        </div>
    </div>

    <table class="w-full text-sm border-collapse">
        <thead>
            <tr class="border-y border-[#E5E5E5] bg-[#F9FAFB] text-left">
                <th class="py-2.5 px-3">Produk</th>
                <th class="py-2.5 px-3 text-right">Qty</th>
                <th class="py-2.5 px-3 text-right">Harga</th>
                <th class="py-2.5 px-3 text-right">Finishing</th>
                <th class="py-2.5 px-3 text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#F3F4F6]">
            @foreach($order->items as $item)
                <tr>
                    <td class="py-3 px-3">
                        <div class="font-medium">{{ $item->product_name }}</div>
                        <div class="text-xs text-[#757575]">{{ $item->variant_snapshot }}</div>
                    </td>
                    <td class="py-3 px-3 text-right">{{ $item->qty }} {{ $item->unit }}</td>
                    <td class="py-3 px-3 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="py-3 px-3 text-right">Rp {{ number_format($item->finishing_total, 0, ',', '.') }}</td>
                    <td class="py-3 px-3 text-right font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="flex justify-end">
        <div class="w-64 space-y-1.5 text-sm">
            <div class="flex justify-between"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
            <div class="flex justify-between"><span>Ongkos Kirim</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
            @if($order->discount_amount > 0)
                <div class="flex justify-between text-[#15803D]"><span>Diskon</span><span>−Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span></div>
            @endif
            <div class="flex justify-between pt-2 border-t border-[#E5E5E5] font-bold text-base">
                <span>Total</span><span class="text-[#EE4D2D]">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="pt-4 print:hidden">
        <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-[#EE4D2D] text-white text-sm font-semibold cursor-pointer">
            Cetak / Simpan PDF
        </button>
    </div>
</body>
</html>
