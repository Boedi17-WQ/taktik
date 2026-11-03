<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SaleDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Sales Analytics Service
 *
 * Business Rules:
 * - Analytics only include transactions with payment_status = 'Lunas'.
 * - Pending or Cancelled transactions do not contribute to revenue or units sold.
 * - Growth compares the selected period vs the immediate preceding period of the same length.
 */
class SalesAnalyticsService
{
    /**
     * Get the base query for valid sales in the given period.
     */
    private function getBaseQuery(Carbon $startDate, Carbon $endDate)
    {
        return Sale::where('payment_status', 'Lunas')
            ->whereBetween('sale_date', [
                $startDate->startOfDay()->format('Y-m-d H:i:s'),
                $endDate->endOfDay()->format('Y-m-d H:i:s'),
            ]);
    }

    /**
     * Get KPI Metrics
     */
    public function getKPIs(Carbon $startDate, Carbon $endDate): array
    {
        $currentQuery = $this->getBaseQuery($startDate, $endDate);

        $totalRevenue = (float) $currentQuery->sum('total_amount');
        $totalTransactions = $currentQuery->count();

        $totalUnitsSold = (int) SaleDetail::whereHas('sale', function ($q) use ($startDate, $endDate) {
            $q->where('payment_status', 'Lunas')
                ->whereBetween('sale_date', [
                    $startDate->startOfDay()->format('Y-m-d H:i:s'),
                    $endDate->endOfDay()->format('Y-m-d H:i:s'),
                ]);
        })->sum('quantity');

        $grossProfitDetails = (float) SaleDetail::whereHas('sale', function ($q) use ($startDate, $endDate) {
            $q->where('payment_status', 'Lunas')
                ->whereBetween('sale_date', [
                    $startDate->startOfDay()->format('Y-m-d H:i:s'),
                    $endDate->endOfDay()->format('Y-m-d H:i:s'),
                ]);
        })->sum('profit');

        $totalDiscount = (float) $currentQuery->sum('discount');
        $totalProfit = max(0, $grossProfitDetails - $totalDiscount);
        $profitMargin = $totalRevenue > 0 ? round(($totalProfit / $totalRevenue) * 100, 1) : 0.0;

        $avgTransaction = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        // Previous Period for Growth
        $daysDiff = $startDate->diffInDays($endDate) + 1;
        $prevStartDate = clone $startDate;
        $prevEndDate = clone $endDate;
        $prevStartDate->subDays($daysDiff);
        $prevEndDate->subDays($daysDiff);

        $prevQuery = $this->getBaseQuery($prevStartDate, $prevEndDate);
        $prevRevenue = (float) $prevQuery->sum('total_amount');
        $prevTransactions = $prevQuery->count();
        $prevProfitDetails = (float) SaleDetail::whereHas('sale', function ($q) use ($prevStartDate, $prevEndDate) {
            $q->where('payment_status', 'Lunas')
                ->whereBetween('sale_date', [
                    $prevStartDate->startOfDay()->format('Y-m-d H:i:s'),
                    $prevEndDate->endOfDay()->format('Y-m-d H:i:s'),
                ]);
        })->sum('profit');
        $prevProfit = max(0, $prevProfitDetails - (float) $prevQuery->sum('discount'));

        $revenueGrowth = $this->calculateGrowth($totalRevenue, $prevRevenue);
        $transactionGrowth = $this->calculateGrowth($totalTransactions, $prevTransactions);
        $profitGrowth = $this->calculateGrowth($totalProfit, $prevProfit);

        return [
            'revenue' => $totalRevenue,
            'profit' => $totalProfit,
            'profit_margin' => $profitMargin,
            'transactions' => $totalTransactions,
            'units_sold' => $totalUnitsSold,
            'avg_transaction' => $avgTransaction,
            'revenue_growth' => $revenueGrowth,
            'transaction_growth' => $transactionGrowth,
            'profit_growth' => $profitGrowth,
            'prev_revenue' => $prevRevenue,
            'prev_profit' => $prevProfit,
        ];
    }

    private function calculateGrowth($current, $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }

        return (($current - $previous) / $previous) * 100;
    }

    /**
     * Get Sales Trend
     */
    public function getSalesTrend(Carbon $startDate, Carbon $endDate): array
    {
        // For simplicity and DB compatibility across SQLite/MySQL, we use PHP Carbon to group
        $sales = $this->getBaseQuery($startDate, $endDate)
            ->select('sale_date', 'total_amount')
            ->get();

        $trend = [];
        // Initialize all dates in range
        $period = new \DatePeriod(
            $startDate->startOfDay(),
            new \DateInterval('P1D'),
            $endDate->endOfDay()
        );

        foreach ($period as $date) {
            $dateStr = $date->format('Y-m-d');
            $trend[$dateStr] = [
                'date' => $date->format('d M'),
                'revenue' => 0,
                'transactions' => 0,
            ];
        }

        foreach ($sales as $sale) {
            $dateStr = Carbon::parse($sale->sale_date)->format('Y-m-d');
            if (isset($trend[$dateStr])) {
                $trend[$dateStr]['revenue'] += (float) $sale->total_amount;
                $trend[$dateStr]['transactions'] += 1;
            }
        }

        return array_values($trend);
    }

    /**
     * Get Product Performance
     */
    public function getProductPerformance(Carbon $startDate, Carbon $endDate): array
    {
        $details = SaleDetail::with('product')
            ->whereHas('sale', function ($q) use ($startDate, $endDate) {
                $q->where('payment_status', 'Lunas')
                    ->whereBetween('sale_date', [
                        $startDate->startOfDay()->format('Y-m-d H:i:s'),
                        $endDate->endOfDay()->format('Y-m-d H:i:s'),
                    ]);
            })
            ->get();

        $products = [];
        $totalRevenue = 0;

        foreach ($details as $detail) {
            $productId = $detail->product_id;
            if (! isset($products[$productId])) {
                $products[$productId] = [
                    'id' => $productId,
                    'name' => $detail->product->name ?? 'Unknown',
                    'units_sold' => 0,
                    'revenue' => 0,
                ];
            }
            $products[$productId]['units_sold'] += $detail->quantity;
            $products[$productId]['revenue'] += $detail->subtotal;
            $totalRevenue += $detail->subtotal;
        }

        // Calculate contribution
        foreach ($products as &$product) {
            $product['contribution'] = $totalRevenue > 0 ? ($product['revenue'] / $totalRevenue) * 100 : 0;
        }

        usort($products, fn ($a, $b) => $b['revenue'] <=> $a['revenue']);

        // Split into Top and Low
        $top = array_slice($products, 0, 5);

        // Low performing: products that were sold but have the lowest revenue
        // Does not include products with 0 sales (as they aren't in the details)
        $low = array_slice(array_reverse($products), 0, 5);
        if (count($products) <= 5) {
            $low = []; // Don't show low if there are barely any products
        } else {
            // Re-sort low by lowest revenue ascending
            usort($low, fn ($a, $b) => $a['revenue'] <=> $b['revenue']);
        }

        return [
            'top' => $top,
            'low' => $low,
        ];
    }

    /**
     * Get Category Performance
     */
    public function getCategoryPerformance(Carbon $startDate, Carbon $endDate): array
    {
        $details = SaleDetail::with('product.category')
            ->whereHas('sale', function ($q) use ($startDate, $endDate) {
                $q->where('payment_status', 'Lunas')
                    ->whereBetween('sale_date', [
                        $startDate->startOfDay()->format('Y-m-d H:i:s'),
                        $endDate->endOfDay()->format('Y-m-d H:i:s'),
                    ]);
            })
            ->get();

        $categories = [];
        $totalRevenue = 0;

        foreach ($details as $detail) {
            if (! $detail->product || ! $detail->product->category) {
                continue;
            }

            $catId = $detail->product->category_id;
            if (! isset($categories[$catId])) {
                $categories[$catId] = [
                    'name' => $detail->product->category->name,
                    'revenue' => 0,
                    'units_sold' => 0,
                ];
            }
            $categories[$catId]['revenue'] += $detail->subtotal;
            $categories[$catId]['units_sold'] += $detail->quantity;
            $totalRevenue += $detail->subtotal;
        }

        foreach ($categories as &$category) {
            $category['contribution'] = $totalRevenue > 0 ? ($category['revenue'] / $totalRevenue) * 100 : 0;
        }

        usort($categories, fn ($a, $b) => $b['revenue'] <=> $a['revenue']);

        return $categories;
    }

    /**
     * Get Customer Performance
     */
    public function getCustomerPerformance(Carbon $startDate, Carbon $endDate): array
    {
        $sales = $this->getBaseQuery($startDate, $endDate)
            ->with('customer')
            ->get();

        $customers = [];

        foreach ($sales as $sale) {
            $customerId = $sale->customer_id;
            if (! isset($customers[$customerId])) {
                $customers[$customerId] = [
                    'name' => $sale->customer->name ?? 'Unknown',
                    'revenue' => 0,
                    'transactions' => 0,
                ];
            }
            $customers[$customerId]['revenue'] += $sale->total_amount;
            $customers[$customerId]['transactions'] += 1;
        }

        $topSpending = $customers;
        usort($topSpending, fn ($a, $b) => $b['revenue'] <=> $a['revenue']);

        $mostFrequent = $customers;
        usort($mostFrequent, fn ($a, $b) => $b['transactions'] <=> $a['transactions']);

        return [
            'top_spending' => array_slice($topSpending, 0, 5),
            'most_frequent' => array_slice($mostFrequent, 0, 5),
            'active_count' => count($customers),
        ];
    }

    /**
     * Generate Rule-Based Business Insights
     */
    public function getInsights(array $kpis, array $products, array $categories): array
    {
        $insights = [];

        // Insight 1: Revenue trend
        if ($kpis['revenue_growth'] > 0) {
            $growth = number_format($kpis['revenue_growth'], 1, ',', '.');
            $insights[] = "Penjualan meningkat {$growth}% dibanding periode sebelumnya.";
        } elseif ($kpis['revenue_growth'] < 0) {
            $drop = number_format(abs($kpis['revenue_growth']), 1, ',', '.');
            $insights[] = "Penjualan mengalami penurunan {$drop}% dibanding periode sebelumnya.";
        }

        // Insight 2: Top Product
        if (! empty($products['top'])) {
            $topProduct = $products['top'][0]['name'];
            $insights[] = "Produk '{$topProduct}' menjadi produk dengan kontribusi omzet terbesar.";
        }

        // Insight 3: Top Category
        if (! empty($categories)) {
            $topCategory = $categories[0]['name'];
            $insights[] = "Penjualan kategori '{$topCategory}' menyumbang kontribusi terbesar pada periode ini.";
        }

        return $insights;
    }
}
