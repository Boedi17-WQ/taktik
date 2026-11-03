<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportService
{
    /**
     * Get Sales Report including aggregated KPI summaries and transactions.
     * Strict Rule: Only completed sales ('Lunas') are included in sales revenue and unit counts.
     * When $perPage is null, returns all transactions as Collection (for PDF/full exports).
     */
    public function getSalesReport(Carbon $startDate, Carbon $endDate, ?int $perPage = 15): array
    {
        $startStr = $startDate->copy()->startOfDay()->format('Y-m-d H:i:s');
        $endStr = $endDate->copy()->endOfDay()->format('Y-m-d H:i:s');

        // Base query for valid completed transactions
        $baseQuery = Sale::where('payment_status', 'Lunas')
            ->whereBetween('sale_date', [$startStr, $endStr]);

        // Aggregated KPI Metrics
        $totalRevenue = (float) $baseQuery->sum('total_amount');
        $totalDiscount = (float) $baseQuery->sum('discount');
        $totalTransactions = (int) $baseQuery->count();

        // Total units sold across all completed sales in period
        $totalUnitsSold = (int) SaleDetail::whereHas('sale', function ($query) use ($startStr, $endStr) {
            $query->where('payment_status', 'Lunas')
                ->whereBetween('sale_date', [$startStr, $endStr]);
        })->sum('quantity');

        // Total gross profit across all completed sales in period
        $grossProfitDetails = (float) SaleDetail::whereHas('sale', function ($query) use ($startStr, $endStr) {
            $query->where('payment_status', 'Lunas')
                ->whereBetween('sale_date', [$startStr, $endStr]);
        })->sum('profit');
        $totalProfit = max(0, $grossProfitDetails - $totalDiscount);

        $avgTransactionValue = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0.0;

        // Count pending / non-completed sales in period for informational notice
        $pendingCount = Sale::where('payment_status', '!=', 'Lunas')
            ->whereBetween('sale_date', [$startStr, $endStr])
            ->count();

        // Transaction records (paginated if $perPage is specified, all if null)
        $txQuery = Sale::where('payment_status', 'Lunas')
            ->whereBetween('sale_date', [$startStr, $endStr])
            ->with(['customer', 'user', 'saleDetails.product'])
            ->latest('sale_date');

        $transactions = $perPage !== null ? $txQuery->paginate($perPage) : $txQuery->get();

        return [
            'summary' => [
                'total_revenue' => $totalRevenue,
                'total_profit' => $totalProfit,
                'total_transactions' => $totalTransactions,
                'total_units_sold' => $totalUnitsSold,
                'avg_transaction_value' => $avgTransactionValue,
                'total_discount' => $totalDiscount,
                'pending_transactions_count' => $pendingCount,
            ],
            'transactions' => $transactions,
        ];
    }

    /**
     * Get Product Performance Report aggregated efficiently from database.
     */
    public function getProductPerformanceReport(Carbon $startDate, Carbon $endDate): array
    {
        $startStr = $startDate->copy()->startOfDay()->format('Y-m-d H:i:s');
        $endStr = $endDate->copy()->endOfDay()->format('Y-m-d H:i:s');

        // Aggregate by product_id directly in SQL
        $aggregated = SaleDetail::whereHas('sale', function ($query) use ($startStr, $endStr) {
            $query->where('payment_status', 'Lunas')
                ->whereBetween('sale_date', [$startStr, $endStr]);
        })
            ->select(
                'product_id',
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(subtotal) as total_revenue'),
                DB::raw('COUNT(DISTINCT sale_id) as total_transactions')
            )
            ->groupBy('product_id')
            ->orderByDesc('total_revenue')
            ->with(['product.category'])
            ->get();

        $totalRevenueAll = $aggregated->sum('total_revenue');
        $totalUnitsAll = $aggregated->sum('total_quantity');

        $products = [];
        foreach ($aggregated as $item) {
            if (! $item->product) {
                continue;
            }

            $revenue = (float) $item->total_revenue;
            $quantity = (int) $item->total_quantity;
            $revenuePercent = $totalRevenueAll > 0 ? round(($revenue / $totalRevenueAll) * 100, 1) : 0;

            $products[] = [
                'id' => $item->product->id,
                'name' => $item->product->name,
                'category' => $item->product->category ? $item->product->category->name : 'Tanpa Kategori',
                'units_sold' => $quantity,
                'total_revenue' => $revenue,
                'total_transactions' => (int) $item->total_transactions,
                'revenue_percentage' => $revenuePercent,
                'current_stock' => (int) $item->product->stock,
                'minimum_stock' => (int) $item->product->minimum_stock,
            ];
        }

        return [
            'products' => $products,
            'summary' => [
                'total_products_sold' => count($products),
                'total_units_sold' => $totalUnitsAll,
                'total_revenue' => $totalRevenueAll,
            ],
        ];
    }

    /**
     * Get Current Inventory Status Report based on products table.
     */
    public function getInventoryStatusReport(): array
    {
        $products = Product::where('is_active', true)
            ->with('category')
            ->orderBy('stock', 'asc')
            ->get();

        $outOfStock = 0;
        $lowStock = 0;
        $healthyStock = 0;
        $totalStockUnits = 0;

        $items = [];
        foreach ($products as $p) {
            $status = $p->status; // uses Product model accessor: 'OUT OF STOCK', 'LOW STOCK', 'AVAILABLE'
            $totalStockUnits += $p->stock;

            if ($status === 'OUT OF STOCK') {
                $outOfStock++;
            } elseif ($status === 'LOW STOCK') {
                $lowStock++;
            } else {
                $healthyStock++;
            }

            $items[] = [
                'id' => $p->id,
                'name' => $p->name,
                'category' => $p->category ? $p->category->name : 'Tanpa Kategori',
                'price' => (float) $p->price,
                'stock' => (int) $p->stock,
                'minimum_stock' => (int) $p->minimum_stock,
                'status' => $status,
            ];
        }

        return [
            'products' => $items,
            'summary' => [
                'total_skus' => count($products),
                'total_stock_units' => $totalStockUnits,
                'out_of_stock_count' => $outOfStock,
                'low_stock_count' => $lowStock,
                'healthy_stock_count' => $healthyStock,
            ],
        ];
    }

    /**
     * Stream CSV export of sales transactions matching filter range.
     * Compatible with Microsoft Excel (includes UTF-8 BOM).
     */
    public function exportTransactionsCsv(Carbon $startDate, Carbon $endDate): StreamedResponse
    {
        $startStr = $startDate->copy()->startOfDay()->format('Y-m-d H:i:s');
        $endStr = $endDate->copy()->endOfDay()->format('Y-m-d H:i:s');

        $sales = Sale::where('payment_status', 'Lunas')
            ->whereBetween('sale_date', [$startStr, $endStr])
            ->with(['customer', 'user', 'saleDetails.product'])
            ->orderBy('sale_date', 'asc')
            ->get();

        $totalRevenue = (float) $sales->sum('total_amount');
        $totalDiscount = (float) $sales->sum('discount');
        $totalTransactions = count($sales);
        $totalUnits = (int) $sales->sum(function ($s) {
            return $s->saleDetails->sum('quantity');
        });

        $filename = 'laporan-penjualan-taktik-'.$startDate->format('Ymd').'-'.$endDate->format('Ymd').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return new StreamedResponse(function () use ($sales, $startDate, $endDate, $totalRevenue, $totalDiscount, $totalTransactions, $totalUnits) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for Microsoft Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Metadata Headers
            fputcsv($handle, ['TAKTIK — SISTEM ANALISIS PENJUALAN DAN STRATEGI BISNIS UMKM']);
            fputcsv($handle, ['LAPORAN PENJUALAN TOKO SEMBAKO']);
            fputcsv($handle, ['Periode Laporan', $startDate->format('d/m/Y').' - '.$endDate->format('d/m/Y')]);
            fputcsv($handle, ['Tanggal Unduh', now()->format('d/m/Y H:i:s')]);
            fputcsv($handle, ['Total Transaksi Selesai', $totalTransactions]);
            fputcsv($handle, ['Total Unit Terjual', $totalUnits]);
            fputcsv($handle, ['Total Diskon (Rp)', number_format($totalDiscount, 0, ',', '.')]);
            fputcsv($handle, ['Total Omzet Penjualan (Rp)', number_format($totalRevenue, 0, ',', '.')]);
            fputcsv($handle, []); // Empty row divider

            // Table Columns
            fputcsv($handle, [
                'No',
                'Tanggal',
                'Nomor Invoice',
                'Pelanggan',
                'Kasir',
                'Unit Terjual',
                'Subtotal (Rp)',
                'Diskon (Rp)',
                'Total Transaksi (Rp)',
                'Status Pembayaran',
            ]);

            $no = 1;
            foreach ($sales as $sale) {
                $units = $sale->saleDetails->sum('quantity');
                $customerName = $sale->customer ? $sale->customer->name : 'Pelanggan Umum';
                $userName = $sale->user ? $sale->user->name : '-';

                fputcsv($handle, [
                    $no++,
                    $sale->sale_date ? $sale->sale_date->format('d/m/Y H:i') : '-',
                    $sale->invoice_number,
                    $customerName,
                    $userName,
                    $units,
                    (float) $sale->subtotal,
                    (float) $sale->discount,
                    (float) $sale->total_amount,
                    $sale->payment_status,
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Generate true PDF document for sales, products, and inventory report.
     */
    public function generatePdf(Carbon $startDate, Carbon $endDate): \Barryvdh\DomPDF\PDF
    {
        // 1. Fetch complete sales data without pagination (all transactions in period)
        $salesData = $this->getSalesReport($startDate, $endDate, null);

        // 2. Fetch product performance report
        $productPerformance = $this->getProductPerformanceReport($startDate, $endDate);

        // 3. Fetch current inventory status
        $inventoryData = $this->getInventoryStatusReport();

        // 4. Prepare branding logo (base64 data URI for reliable offline embedding if GD is active)
        $logoBase64 = null;
        if (extension_loaded('gd') && function_exists('imagecreatefrompng')) {
            $logoPath = public_path('images/branding/taktik-logo-for-light-bg.png');
            if (file_exists($logoPath)) {
                $imageData = base64_encode(file_get_contents($logoPath));
                $logoBase64 = 'data:image/png;base64,'.$imageData;
            }
        }

        // 5. Check if AI Executive Recommendation is available in session
        $aiSummary = null;
        $sessionKeys = ['taktik_ai_recommendations_30_days', 'taktik_ai_recommendations_7_days', 'taktik_ai_recommendations_90_days'];
        foreach ($sessionKeys as $key) {
            $saved = session($key);
            if (! empty($saved['executive_summary'])) {
                $aiSummary = $saved['executive_summary'];
                break;
            }
        }

        // 6. Metadata
        $printedAt = now()->translatedFormat('d F Y, H:i').' WIB';
        $printedBy = auth()->user() ? auth()->user()->name : 'Administrator';
        $periodLabel = $startDate->translatedFormat('d F Y').' — '.$endDate->translatedFormat('d F Y');

        $data = [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'periodLabel' => $periodLabel,
            'printedAt' => $printedAt,
            'printedBy' => $printedBy,
            'logoBase64' => $logoBase64,
            'summary' => $salesData['summary'],
            'transactions' => $salesData['transactions'],
            'productPerformance' => $productPerformance,
            'inventoryData' => $inventoryData,
            'aiSummary' => $aiSummary,
        ];

        $pdf = Pdf::loadView('pages.reports.pdf', $data);
        $pdf->setPaper('a4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'isPhpEnabled' => true,
            'defaultFont' => 'Helvetica',
        ]);

        return $pdf;
    }
}
