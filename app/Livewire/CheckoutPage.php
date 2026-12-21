<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\Voucher;
use App\Support\CartStore;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Checkout Pesanan — ForIT')]
class CheckoutPage extends Component
{
    public string $customer_name = '';
    public string $customer_phone = '';
    public string $customer_email = '';
    public string $city_name = 'Kota Cimahi';
    public string $district_name = 'Cimahi Selatan';
    public string $shipping_address = '';
    public string $courier_key = 'jne_reg';

    public function mount(): void
    {
        if (CartStore::count() === 0) {
            $this->redirect(route('cart'));

            return;
        }

        if ($user = auth()->user()) {
            $this->customer_name = $user->name;
            $this->customer_email = $user->email;
            $this->customer_phone = $user->phone ?? '';
        }
    }

    public function placeOrder(): void
    {
        $this->validate([
            'customer_name' => ['required', 'string', 'min:3', 'max:120'],
            'customer_phone' => ['required', 'string', 'min:9', 'max:25'],
            'customer_email' => ['nullable', 'email', 'max:120'],
            'city_name' => ['required', 'string'],
            'district_name' => ['required', 'string'],
            'shipping_address' => ['required', 'string', 'min:10'],
            'courier_key' => ['required', 'in:' . implode(',', array_keys(config('forit.couriers')))],
        ], [
            'customer_name.required' => 'Nama penerima wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'shipping_address.required' => 'Alamat pengiriman lengkap wajib diisi.',
        ]);

        $summary = CartStore::summary();
        if (empty($summary['items'])) {
            $this->redirect(route('cart'));

            return;
        }

        $courier = config("forit.couriers.{$this->courier_key}");
        $shippingCost = (int) $courier['cost'];
        $total = $summary['total_before_shipping'] + $shippingCost;

        $order = DB::transaction(function () use ($summary, $courier, $shippingCost, $total) {
            $code = 'FIT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $order = Order::create([
                'order_code' => $code,
                'user_id' => auth()->id(),
                'customer_name' => $this->customer_name,
                'customer_phone' => $this->customer_phone,
                'customer_email' => $this->customer_email ?: null,
                'shipping_address' => $this->shipping_address,
                'city_name' => $this->city_name,
                'district_name' => $this->district_name,
                'courier' => $courier['label'],
                'shipping_cost' => $shippingCost,
                'voucher_code' => $summary['voucher']?->code,
                'discount_amount' => $summary['discount'],
                'subtotal' => $summary['subtotal'],
                'total' => $total,
                'status' => 'menunggu_pembayaran',
                'payment_status' => 'unpaid',
            ]);

            foreach ($summary['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'variant_id' => $item['variant']->id,
                    'product_name' => $item['product']->name,
                    'variant_snapshot' => $item['variant']->label(),
                    'unit' => $item['product']->unit,
                    'qty' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'finishing_total' => $item['finishing_total'],
                    'subtotal' => $item['subtotal'],
                    'design_file_path' => $item['design_file_path'],
                    'design_file_name' => $item['design_file_name'],
                    'design_file_size' => $item['design_file_size'],
                    'file_status' => $item['design_file_path'] ? 'pending' : 'reupload',
                ]);

                // ponytail: decrement tanpa reservasi; upgrade ke row lock bila trafik tinggi
                ProductVariant::whereKey($item['variant']->id)
                    ->where('stock', '>=', $item['qty'])
                    ->decrement('stock', $item['qty']);
            }

            if ($summary['voucher']) {
                Voucher::where('id', $summary['voucher']->id)->increment('used_count');
            }

            return $order;
        });

        CartStore::clear();
        $this->dispatch('cart-updated', count: 0);
        $this->redirect(route('payment.mock', $order->order_code));
    }

    public function render()
    {
        $summary = CartStore::summary();
        $couriers = config('forit.couriers');
        $shippingCost = (int) ($couriers[$this->courier_key]['cost'] ?? 0);

        return view('livewire.checkout-page', [
            'summary' => $summary,
            'couriers' => $couriers,
            'shippingCost' => $shippingCost,
            'grandTotal' => $summary['total_before_shipping'] + $shippingCost,
        ])->layout('components.layouts.app', ['minimalHeader' => true, 'title' => 'Checkout Pesanan — ForIT']);
    }
}
