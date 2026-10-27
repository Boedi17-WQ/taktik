<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Customer;
use Carbon\Carbon;

class BusinessContextService
{
    protected SalesAnalyticsService $salesAnalyticsService;
    protected ProductBehaviorAnalysisService $productService;
    protected CustomerBehaviorAnalysisService $customerService;
    protected BusinessDecisionEngine $decisionEngine;

    public function __construct(
        SalesAnalyticsService $salesAnalyticsService,
        ProductBehaviorAnalysisService $productService,
        CustomerBehaviorAnalysisService $customerService,
        BusinessDecisionEngine $decisionEngine
    ) {
        $this->salesAnalyticsService = $salesAnalyticsService;
        $this->productService = $productService;
        $this->customerService = $customerService;
        $this->decisionEngine = $decisionEngine;
    }

    /**
     * Build aggregated and validated business context for AI recommendation.
     * Only completed ('Lunas') sales contribute to revenue and units sold.
     * No sensitive customer PII is included.
     */
    public function buildContext(Carbon $startDate, Carbon $endDate, string $periodLabel): array
    {
        $startDateStr = $startDate->copy()->startOfDay()->format('Y-m-d H:i:s');
        $endDateStr = $endDate->copy()->endOfDay()->format('Y-m-d H:i:s');

        // 1. Sales & Revenue KPIs (only 'Lunas')
        $kpis = $this->salesAnalyticsService->getKPIs($startDate, $endDate);
        
        $pendingCount = Sale::where('payment_status', 'Pending')
            ->whereBetween('sale_date', [$startDateStr, $endDateStr])
            ->count();

        // 2. Product Behavior & Sales Performance
        $productAnalysis = $this->productService->analyzeProducts($startDate, $endDate);
        $products = $productAnalysis['products'] ?? [];

        $topSelling = [];
        $lowSelling = [];
        $decliningProducts = [];
        $zeroSalesCount = 0;

        foreach ($products as $p) {
            if ($p['units_sold'] > 0) {
                if (count($topSelling) < 5) {
                    $topSelling[] = [
                        'name' => $p['name'],
                        'category' => $p['category'],
                        'units_sold' => $p['units_sold'],
                        'revenue' => (float) $p['revenue'],
                        'current_stock' => $p['stock'],
                    ];
                }
            } else {
                $zeroSalesCount++;
            }

            // Declining product (had sales previously, dropped significantly)
            if ($p['prev_units_sold'] > 0 && $p['growth_units'] < 0) {
                $decliningProducts[] = [
                    'name' => $p['name'],
                    'current_units' => $p['units_sold'],
                    'prev_units' => $p['prev_units_sold'],
                    'decline_percentage' => round($p['growth_units'], 1),
                    'current_stock' => $p['stock'],
                ];
            }
        }

        // Lowest selling amongst those with sales
        $soldProducts = array_filter($products, fn($p) => $p['units_sold'] > 0);
        usort($soldProducts, fn($a, $b) => $a['units_sold'] <=> $b['units_sold']);
        $lowestSelling = array_slice(array_map(fn($p) => [
            'name' => $p['name'],
            'units_sold' => $p['units_sold'],
            'revenue' => (float) $p['revenue'],
            'current_stock' => $p['stock'],
        ], $soldProducts), 0, 3);

        // 3. Inventory & Stock Status
        $minStockThreshold = config('taktik.decisions.min_stock_threshold', 10);
        
        $outOfStock = Product::where('is_active', true)
            ->where('stock', '<=', 0)
            ->select('id', 'name', 'stock', 'minimum_stock')
            ->get()
            ->map(fn($p) => [
                'name' => $p->name,
                'stock' => $p->stock,
                'minimum_stock' => $p->minimum_stock,
            ])->toArray();

        $lowStock = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->where(function ($query) use ($minStockThreshold) {
                $query->whereColumn('stock', '<=', 'minimum_stock')
                      ->orWhere('stock', '<=', $minStockThreshold);
            })
            ->select('id', 'name', 'stock', 'minimum_stock')
            ->get()
            ->map(fn($p) => [
                'name' => $p->name,
                'stock' => $p->stock,
                'minimum_stock' => $p->minimum_stock,
            ])->toArray();

        // 4. Customer Activity Aggregates (Strictly anonymous, zero PII)
        $customerAnalysis = $this->customerService->analyzeCustomers($startDate, $endDate);
        $totalCustomers = Customer::count();
        $activeCustomers = $customerAnalysis['summary']['active_customers'] ?? 0;
        
        $idleDays = config('taktik.decisions.idle_customer_days', 30);
        $idleCustomersCount = 0;
        foreach ($customerAnalysis['customers'] as $c) {
            if ($c['days_since_last'] !== null && $c['days_since_last'] >= $idleDays) {
                $idleCustomersCount++;
            }
        }

        // 5. Phase 7 Deterministic Findings
        $findingsRaw = $this->decisionEngine->evaluate($startDate, $endDate, $periodLabel);
        $phase7Findings = array_map(function ($f) {
            return [
                'id' => $f->id,
                'category' => $f->category,
                'title' => $f->title,
                'priority' => $f->priority,
                'entity_name' => $f->entity_name,
                'actual_value' => $f->actual_value,
                'threshold' => $f->threshold,
                'reason' => $f->reason,
                'rule_action' => $f->action,
            ];
        }, $findingsRaw);

        // 6. Data Limitations Detection
        $limitations = [];
        if ($kpis['transactions'] === 0) {
            $limitations[] = "Belum ada transaksi dengan status 'Lunas' pada periode {$periodLabel}. Analisis omzet belum memiliki data aktual.";
        } elseif ($kpis['transactions'] < 5) {
            $limitations[] = "Jumlah transaksi lunas pada periode ini baru tercatat {$kpis['transactions']} transaksi, sehingga pola statistik masih dalam pembentukan awal.";
        }

        if ($kpis['prev_revenue'] <= 0) {
            $limitations[] = "Periode pembanding sebelumnya belum memiliki riwayat transaksi lunas, sehingga metrik pertumbuhan penjualan dihitung dari baseline awal.";
        }

        $totalCatalog = count($products);
        if ($totalCatalog > 0 && $zeroSalesCount > 0) {
            $limitations[] = "Terdapat {$zeroSalesCount} dari {$totalCatalog} produk di katalog yang belum mencatat transaksi penjualan pada periode ini.";
        }

        if ($pendingCount > 0) {
            $limitations[] = "Terdapat {$pendingCount} transaksi dengan status 'Pending' yang belum diselesaikan dan sengaja tidak dihitung dalam omzet.";
        }

        return [
            'period_label' => $periodLabel,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'store_type' => 'Toko Kelontong / Sembako & Ritel UMKM',
            'sales_summary' => [
                'total_revenue' => (float) $kpis['revenue'],
                'total_transactions' => (int) $kpis['transactions'],
                'total_units_sold' => (int) $kpis['units_sold'],
                'avg_transaction_value' => (float) $kpis['avg_transaction'],
                'revenue_growth_percentage' => (float) $kpis['revenue_growth'],
                'previous_period_revenue' => (float) $kpis['prev_revenue'],
                'pending_transactions_count' => $pendingCount,
            ],
            'products_performance' => [
                'total_catalog_products' => $totalCatalog,
                'products_sold_count' => $totalCatalog - $zeroSalesCount,
                'products_zero_sales_count' => $zeroSalesCount,
                'top_selling_products' => $topSelling,
                'lowest_selling_products' => $lowestSelling,
                'declining_products' => array_slice($decliningProducts, 0, 5),
            ],
            'inventory_status' => [
                'out_of_stock_count' => count($outOfStock),
                'out_of_stock_items' => array_slice($outOfStock, 0, 5),
                'low_stock_count' => count($lowStock),
                'low_stock_items' => array_slice($lowStock, 0, 5),
            ],
            'customer_overview' => [
                'total_registered_customers' => $totalCustomers,
                'active_customers_in_period' => $activeCustomers,
                'idle_customers_count' => $idleCustomersCount,
            ],
            'phase7_findings' => array_slice($phase7Findings, 0, 10),
            'data_limitations' => $limitations,
        ];
    }
}
