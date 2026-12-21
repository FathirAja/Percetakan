<?php

namespace App\Livewire;

use App\Models\Order;
use App\Support\CartStore;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Lacak Pesanan — ForIT')]
class TrackOrderPage extends Component
{
    #[Url(as: 'kode')]
    public string $orderCode = '';

    public ?Order $order = null;
    public ?string $error = null;

    public function mount(): void
    {
        if ($this->orderCode !== '') {
            $this->search();
        }
    }

    public function search(): void
    {
        $this->error = null;
        $code = strtoupper(trim($this->orderCode));
        if ($code === '') {
            $this->error = 'Masukkan nomor pesanan (contoh: FIT-20261214-0842).';

            return;
        }

        $this->order = Order::with('items.product')->where('order_code', $code)->first();
        if (! $this->order) {
            $this->error = "Pesanan dengan kode {$code} tidak ditemukan.";
        }
    }

    public function reorder(): void
    {
        if (! $this->order) {
            return;
        }

        foreach ($this->order->items as $item) {
            if ($item->variant_id) {
                CartStore::add(
                    $item->variant_id,
                    $item->qty,
                    $item->design_file_path,
                    $item->design_file_name,
                    $item->design_file_size
                );
            }
        }

        $this->dispatch('cart-updated', count: CartStore::count());
        $this->redirect(route('cart'));
    }

    public function render()
    {
        return view('livewire.track-order-page');
    }
}
