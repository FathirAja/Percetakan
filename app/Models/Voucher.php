<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'min_spend', 'quota',
        'used_count', 'expires_at', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function validateForSubtotal(int $subtotal): ?string
    {
        if (! $this->is_active) {
            return 'Kode voucher tidak aktif.';
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return 'Kode voucher sudah kedaluwarsa.';
        }
        if ($this->quota !== null && $this->used_count >= $this->quota) {
            return 'Kuota voucher sudah habis.';
        }
        if ($subtotal < $this->min_spend) {
            return 'Minimal belanja Rp ' . number_format($this->min_spend, 0, ',', '.');
        }

        return null;
    }

    public function discountFor(int $subtotal): int
    {
        if ($this->type === 'percent') {
            return (int) floor($subtotal * min(100, $this->value) / 100);
        }

        return min($subtotal, (int) $this->value);
    }
}
