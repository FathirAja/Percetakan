<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ForitStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $omzet = (int) Order::where('payment_status', 'paid')->sum('total');
        $totalOrders = Order::count();
        $inProgress = Order::whereIn('status', ['menunggu_cek_file', 'produksi'])->count();
        $activeProducts = Product::where('is_active', true)->count();

        return [
            Stat::make('Omzet Lunas', 'Rp ' . number_format($omzet, 0, ',', '.'))
                ->color('primary'),
            Stat::make('Total Pesanan', (string) $totalOrders),
            Stat::make('Perlu Diproses', (string) $inProgress)
                ->color($inProgress > 0 ? 'warning' : 'success'),
            Stat::make('Produk Aktif', (string) $activeProducts),
        ];
    }
}
