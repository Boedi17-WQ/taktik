<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Collection;

class NotificationService
{
    /**
     * Get aggregated active operational notifications for TAKTIK.
     *
     * @return Collection<int, array{id: string, type: string, icon: string, title: string, message: string, url: string, badge: string, count: int}>
     */
    public function getNotifications(): Collection
    {
        $notifications = collect();

        // 1. Peringatan Stok Habis (Out of Stock)
        $outOfStockCount = Product::query()
            ->where('is_active', true)
            ->where('stock', '<=', 0)
            ->count();

        if ($outOfStockCount > 0) {
            $sampleProducts = Product::query()
                ->where('is_active', true)
                ->where('stock', '<=', 0)
                ->limit(2)
                ->pluck('name')
                ->implode(', ');

            $notifications->push([
                'id' => 'stock-out',
                'type' => 'danger',
                'icon' => 'exclamation-circle',
                'title' => 'Stok Produk Habis',
                'message' => "{$outOfStockCount} produk kehabisan stok ({$sampleProducts}".($outOfStockCount > 2 ? '...' : '').'). Segera lakukan restock.',
                'url' => route('products.index', ['status' => 'active']),
                'badge' => "{$outOfStockCount} Produk",
                'count' => $outOfStockCount,
            ]);
        }

        // 2. Peringatan Stok Menipis (Low Stock <= Minimum Stock)
        $lowStockCount = Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->count();

        if ($lowStockCount > 0) {
            $sampleProducts = Product::query()
                ->where('is_active', true)
                ->where('stock', '>', 0)
                ->whereColumn('stock', '<=', 'minimum_stock')
                ->limit(2)
                ->pluck('name')
                ->implode(', ');

            $notifications->push([
                'id' => 'stock-low',
                'type' => 'warning',
                'icon' => 'archive-box',
                'title' => 'Stok Mendekati Minimum',
                'message' => "{$lowStockCount} produk menipis ({$sampleProducts}".($lowStockCount > 2 ? '...' : '').'). Periksa inventaris toko.',
                'url' => route('products.index', ['status' => 'active']),
                'badge' => "{$lowStockCount} Produk",
                'count' => $lowStockCount,
            ]);
        }

        // 3. Peringatan Kasbon / Piutang Belum Lunas
        $pendingSales = Sale::query()
            ->where('payment_status', 'Pending')
            ->get();

        $pendingSalesCount = $pendingSales->count();
        if ($pendingSalesCount > 0) {
            $totalRemainingDebt = (float) $pendingSales->sum(fn ($sale) => $sale->remaining_debt);
            $formattedDebt = 'Rp '.number_format($totalRemainingDebt, 0, ',', '.');

            $notifications->push([
                'id' => 'debt-pending',
                'type' => 'warning',
                'icon' => 'banknotes',
                'title' => 'Piutang Kasbon Belum Lunas',
                'message' => "Terdapat {$pendingSalesCount} nota kasbon aktif dengan total tagihan {$formattedDebt}.",
                'url' => route('debts.index'),
                'badge' => $formattedDebt,
                'count' => $pendingSalesCount,
            ]);
        }

        // 4. Peringatan Produk Perlu Verifikasi Data Sembako
        $unverifiedCount = Product::query()
            ->where('is_active', true)
            ->where('verification_status', 'PERLU_VERIFIKASI')
            ->count();

        if ($unverifiedCount > 0) {
            $notifications->push([
                'id' => 'product-verify',
                'type' => 'info',
                'icon' => 'clipboard-document-check',
                'title' => 'Verifikasi Data Produk',
                'message' => "{$unverifiedCount} produk katalog masih menggunakan harga & stok estimasi awal.",
                'url' => route('products.index', ['status' => 'active']),
                'badge' => "{$unverifiedCount} Item",
                'count' => $unverifiedCount,
            ]);
        }

        return $notifications;
    }

    /**
     * Get the total badge count of active alerts.
     */
    public function getNotificationCount(): int
    {
        return $this->getNotifications()->count();
    }
}
