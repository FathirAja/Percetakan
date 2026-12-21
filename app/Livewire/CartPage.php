<?php

namespace App\Livewire;

use App\Support\CartStore;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Keranjang Belanja — ForIT')]
class CartPage extends Component
{
    use WithFileUploads;

    public string $voucherInput = '';
    public ?string $voucherError = null;
    public ?string $cartError = null;

    public ?string $replacingKey = null;
    public $replacementFile;

    public function stepItemQty(string $key, int $delta, int $step): void
    {
        $this->cartError = null;
        $raw = CartStore::all();
        if (! isset($raw[$key])) {
            return;
        }
        $next = max(1, (int) $raw[$key]['qty'] + ($delta * max(1, $step)));
        if ($err = CartStore::updateQty($key, $next)) {
            $this->cartError = $err;
        }
    }

    public function removeItem(string $key): void
    {
        CartStore::remove($key);
        $this->dispatch('cart-updated', count: CartStore::count());
    }

    public function openReplace(string $key): void
    {
        $this->replacingKey = $key;
        $this->reset('replacementFile');
    }

    public function updatedReplacementFile(): void
    {
        $this->validate([
            'replacementFile' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,zip,rar', 'max:51200'],
        ]);

        if ($this->replacingKey) {
            $path = $this->replacementFile->store('designs', 'public');
            CartStore::replaceFile(
                $this->replacingKey,
                $path,
                $this->replacementFile->getClientOriginalName(),
                $this->replacementFile->getSize()
            );
            $this->replacingKey = null;
            $this->reset('replacementFile');
        }
    }

    public function applyVoucher(): void
    {
        $this->voucherError = null;
        if (trim($this->voucherInput) === '') {
            $this->voucherError = 'Masukkan kode voucher terlebih dahulu.';

            return;
        }

        if ($err = CartStore::applyVoucher($this->voucherInput)) {
            $this->voucherError = $err;

            return;
        }

        $this->voucherInput = '';
    }

    public function removeVoucher(): void
    {
        CartStore::removeVoucher();
        $this->voucherError = null;
    }

    public function render()
    {
        return view('livewire.cart-page', [
            'summary' => CartStore::summary(),
        ]);
    }
}
