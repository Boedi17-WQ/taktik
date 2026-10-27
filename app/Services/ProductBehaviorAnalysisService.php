<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SaleDetail;
use Carbon\Carbon;

class ProductBehaviorAnalysisService
{
    private function getValidSaleDetailsQuery(Carbon $startDate, Carbon $endDate)
    {
        return SaleDetail::whereHas('sale', function ($query) use ($startDate, $endDate) {
            $query->where('payment_status', 'Lunas')
                ->whereBetween('sale_date', [
                    $startDate->startOfDay()->format('Y-m-d H:i:s'),
                    $endDate->endOfDay()->format('Y-m-d H:i:s')
                ]);
        })->with('sale');
    }

    public function analyzeProducts(Carbon $startDate, Carbon $endDate): array
    {
        $products = Product::where('is_active', true)->with('category')->get();
        $details = $this->getValidSaleDetailsQuery($startDate, $endDate)->get();

        // Calculate previous period for comparison
        $daysDiff = $startDate->diffInDays($endDate) + 1;
        $prevStartDate = clone $startDate;
        $prevEndDate = clone $endDate;
        $prevStartDate->subDays($daysDiff);
        $prevEndDate->subDays($daysDiff);

        $prevDetails = $this->getValidSaleDetailsQuery($prevStartDate, $prevEndDate)->get();

        $analysis = [];
        $totalUnitsSold = 0;
        $totalProductsSold = 0;

        foreach ($products as $product) {
            $analysis[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'category' => $product->category ? $product->category->name : 'Tanpa Kategori',
                'stock' => $product->stock,
                'units_sold' => 0,
                'revenue' => 0,
                'transactions' => 0,
                'avg_price' => 0,
                'last_sale_date' => null,
                'prev_units_sold' => 0,
                'prev_revenue' => 0,
                'growth_revenue' => 0,
                'growth_units' => 0,
                '_sale_ids' => []
            ];
        }

        // Current period
        foreach ($details as $detail) {
            $productId = $detail->product_id;
            if (isset($analysis[$productId])) {
                $analysis[$productId]['units_sold'] += $detail->quantity;
                $analysis[$productId]['revenue'] += (float) $detail->subtotal;
                
                $saleId = $detail->sale_id;
                if (!in_array($saleId, $analysis[$productId]['_sale_ids'])) {
                    $analysis[$productId]['_sale_ids'][] = $saleId;
                    $analysis[$productId]['transactions'] += 1;
                }

                $saleDate = Carbon::parse($detail->sale->sale_date);
                if (!$analysis[$productId]['last_sale_date'] || $saleDate->greaterThan($analysis[$productId]['last_sale_date'])) {
                    $analysis[$productId]['last_sale_date'] = $saleDate;
                }

                $totalUnitsSold += $detail->quantity;
            }
        }

        // Previous period
        foreach ($prevDetails as $detail) {
            $productId = $detail->product_id;
            if (isset($analysis[$productId])) {
                $analysis[$productId]['prev_units_sold'] += $detail->quantity;
                $analysis[$productId]['prev_revenue'] += (float) $detail->subtotal;
            }
        }

        // Calculate averages and growth
        foreach ($analysis as $id => &$data) {
            if ($data['units_sold'] > 0) {
                $totalProductsSold++;
                $data['avg_price'] = $data['revenue'] / $data['units_sold'];
            }

            // Revenue growth
            if ($data['prev_revenue'] == 0) {
                $data['growth_revenue'] = $data['revenue'] > 0 ? 100 : 0;
            } else {
                $data['growth_revenue'] = (($data['revenue'] - $data['prev_revenue']) / $data['prev_revenue']) * 100;
            }

            // Units growth
            if ($data['prev_units_sold'] == 0) {
                $data['growth_units'] = $data['units_sold'] > 0 ? 100 : 0;
            } else {
                $data['growth_units'] = (($data['units_sold'] - $data['prev_units_sold']) / $data['prev_units_sold']) * 100;
            }

            unset($data['_sale_ids']);
        }

        // Sort by revenue descending
        usort($analysis, fn($a, $b) => $b['revenue'] <=> $a['revenue']);

        $topRevenueProduct = !empty($analysis) && $analysis[0]['revenue'] > 0 ? $analysis[0] : null;
        
        $analysisByUnits = $analysis;
        usort($analysisByUnits, fn($a, $b) => $b['units_sold'] <=> $a['units_sold']);
        $topVolumeProduct = !empty($analysisByUnits) && $analysisByUnits[0]['units_sold'] > 0 ? $analysisByUnits[0] : null;

        // Group by category for charts
        $categories = [];
        $totalRevForCats = 0;
        foreach ($analysis as $p) {
            if ($p['revenue'] > 0) {
                $cat = $p['category'];
                if (!isset($categories[$cat])) {
                    $categories[$cat] = 0;
                }
                $categories[$cat] += $p['revenue'];
                $totalRevForCats += $p['revenue'];
            }
        }

        $categoryChartData = [];
        foreach ($categories as $cat => $rev) {
            $categoryChartData[] = [
                'name' => $cat,
                'revenue' => $rev,
            ];
        }

        return [
            'products' => $analysis,
            'category_data' => $categoryChartData,
            'summary' => [
                'total_products_sold' => $totalProductsSold,
                'total_units_sold' => $totalUnitsSold,
                'top_revenue_product' => $topRevenueProduct,
                'top_volume_product' => $topVolumeProduct,
            ]
        ];
    }
}
