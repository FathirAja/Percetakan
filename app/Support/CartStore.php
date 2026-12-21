<?php

namespace App\Support;

use App\Models\ProductVariant;
use App\Models\Voucher;
use Illuminate\Support\Str;

class CartStore
{
    public const CART_KEY = 'forit_cart';
    public const VOUCHER_KEY = 'forit_voucher';

    public static function all(): array
    {
        return session()->get(self::CART_KEY, []);
    }

    public static function count(): int
    {
        return count(self::all());
    }

    public static function add(
        int $variantId,
        int $qty,
        ?string $filePath = null,
        ?string $fileName = null,
        ?int $fileSize = null
    ): string {
        $variant = ProductVariant::with('product', 'priceTiers')->findOrFail($variantId);
        $variant->calculateBreakdown($qty);

        $cart = self::all();
        $key = (string) Str::uuid();
        $cart[$key] = [
            'key' => $key,
            'product_id' => $variant->product_id,
            'variant_id' => $variant->id,
            'qty' => $qty,
            'design_file_path' => $filePath,
            'design_file_name' => $fileName,
            'design_file_size' => $fileSize,
        ];
        session()->put(self::CART_KEY, $cart);

        return $key;
    }

    public static function updateQty(string $key, int $qty): ?string
    {
        $cart = self::all();
        if (! isset($cart[$key])) {
            return 'Item tidak ditemukan.';
        }

        $variant = ProductVariant::with('product')->find($cart[$key]['variant_id']);
        if (! $variant) {
            return 'Varian produk tidak tersedia.';
        }

        if ($err = $variant->validateQty($qty)) {
            return $err;
        }

        $cart[$key]['qty'] = $qty;
        session()->put(self::CART_KEY, $cart);

        return null;
    }

    public static function replaceFile(string $key, string $filePath, string $fileName, int $fileSize): void
    {
        $cart = self::all();
        if (! isset($cart[$key])) {
            return;
        }
        $cart[$key]['design_file_path'] = $filePath;
        $cart[$key]['design_file_name'] = $fileName;
        $cart[$key]['design_file_size'] = $fileSize;
        session()->put(self::CART_KEY, $cart);
    }

    public static function remove(string $key): void
    {
        $cart = self::all();
        unset($cart[$key]);
        session()->put(self::CART_KEY, $cart);
    }

    public static function clear(): void
    {
        session()->forget([self::CART_KEY, self::VOUCHER_KEY]);
    }

    public static function applyVoucher(string $code): ?string
    {
        $summary = self::summary();
        $voucher = Voucher::where('code', strtoupper(trim($code)))->first();
        if (! $voucher) {
            return 'Kode voucher tidak ditemukan.';
        }
        if ($err = $voucher->validateForSubtotal($summary['subtotal'])) {
            return $err;
        }

        session()->put(self::VOUCHER_KEY, $voucher->code);

        return null;
    }

    public static function removeVoucher(): void
    {
        session()->forget(self::VOUCHER_KEY);
    }

    public static function summary(): array
    {
        $raw = self::all();
        $variantIds = collect($raw)->pluck('variant_id')->unique()->all();
        $variants = ProductVariant::with(['product', 'priceTiers'])->whereIn('id', $variantIds)->get()->keyBy('id');

        $items = [];
        $subtotal = 0;

        foreach ($raw as $key => $row) {
            $variant = $variants->get($row['variant_id']);
            if (! $variant || ! $variant->product) {
                continue;
            }
            $breakdown = $variant->calculateBreakdown((int) $row['qty']);
            $subtotal += $breakdown['subtotal'];

            $items[] = [
                'key' => $key,
                'product' => $variant->product,
                'variant' => $variant,
                'qty' => (int) $row['qty'],
                'unit_price' => $breakdown['unit_price'],
                'goods_total' => $breakdown['goods_total'],
                'finishing_total' => $breakdown['finishing_total'],
                'subtotal' => $breakdown['subtotal'],
                'design_file_path' => $row['design_file_path'] ?? null,
                'design_file_name' => $row['design_file_name'] ?? null,
                'design_file_size' => $row['design_file_size'] ?? null,
            ];
        }

        $voucher = null;
        $discount = 0;
        $voucherCode = session()->get(self::VOUCHER_KEY);
        if ($voucherCode && $subtotal > 0) {
            $v = Voucher::where('code', $voucherCode)->first();
            if ($v && $v->validateForSubtotal($subtotal) === null) {
                $voucher = $v;
                $discount = $v->discountFor($subtotal);
            } else {
                session()->forget(self::VOUCHER_KEY);
            }
        }

        return [
            'items' => $items,
            'count' => count($items),
            'subtotal' => $subtotal,
            'voucher' => $voucher,
            'discount' => $discount,
            'total_before_shipping' => max(0, $subtotal - $discount),
        ];
    }
}
