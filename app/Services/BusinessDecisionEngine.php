<?php

namespace App\Services;

use App\DTOs\BusinessFinding;
use Carbon\Carbon;

class BusinessDecisionEngine
{
    protected $customerService;
    protected $productService;

    public function __construct(
        CustomerBehaviorAnalysisService $customerService,
        ProductBehaviorAnalysisService $productService
    ) {
        $this->customerService = $customerService;
        $this->productService = $productService;
    }

    public function evaluate(Carbon $startDate, Carbon $endDate, string $periodLabel): array
    {
        $findings = [];
        
        $customerData = $this->customerService->analyzeCustomers($startDate, $endDate);
        $productData = $this->productService->analyzeProducts($startDate, $endDate);
        
        $findings = array_merge($findings, $this->evaluateProducts($productData, $periodLabel));
        $findings = array_merge($findings, $this->evaluateCustomers($customerData, $periodLabel));
        
        // Remove duplicates if any (by ID) and sort by priority (High > Medium > Low)
        $priorityOrder = ['High' => 3, 'Medium' => 2, 'Low' => 1];
        usort($findings, function($a, $b) use ($priorityOrder) {
            return $priorityOrder[$b->priority] <=> $priorityOrder[$a->priority];
        });

        return $findings;
    }

    protected function evaluateProducts(array $productData, string $periodLabel): array
    {
        $findings = [];
        $minStock = config('taktik.decisions.min_stock_threshold', 10);
        $declineThreshold = config('taktik.decisions.sales_decline_threshold', 20);
        $minActivity = config('taktik.decisions.min_activity_for_decline', 5);

        foreach ($productData['products'] as $p) {
            // Rule A & B: Risiko kehabisan stok & Produk habis
            if ($p['stock'] <= $minStock) {
                if ($p['stock'] == 0) {
                    if ($p['units_sold'] > 0 || $p['prev_units_sold'] > 0) {
                        // Rule B
                        $findings[] = new BusinessFinding([
                            'id' => 'RULE-B-'.$p['id'],
                            'category' => 'Stok & Permintaan',
                            'title' => 'Produk Habis dengan Riwayat Permintaan',
                            'summary' => "Stok produk {$p['name']} habis padahal memiliki riwayat penjualan.",
                            'entity_type' => 'product',
                            'entity_id' => $p['id'],
                            'entity_name' => $p['name'],
                            'actual_value' => 'Stok 0',
                            'threshold' => 'Minimum > 0',
                            'reason' => "Stok habis namun terjual {$p['units_sold']} unit di periode berjalan.",
                            'priority' => 'High',
                            'action' => 'Evaluasi segera pengadaan stok kembali untuk menghindari kehilangan pendapatan lanjutan.',
                            'period_context' => $periodLabel
                        ]);
                    }
                } else {
                    // Rule A: mendekati habis
                    if ($p['units_sold'] > 0) {
                        $priority = $p['units_sold'] >= $p['stock'] ? 'High' : 'Medium';
                        $findings[] = new BusinessFinding([
                            'id' => 'RULE-A-'.$p['id'],
                            'category' => 'Stok & Permintaan',
                            'title' => 'Risiko Kehabisan Stok',
                            'summary' => "Produk {$p['name']} memiliki stok menipis dengan tren permintaan aktif.",
                            'entity_type' => 'product',
                            'entity_id' => $p['id'],
                            'entity_name' => $p['name'],
                            'actual_value' => "Stok {$p['stock']}",
                            'threshold' => "Batas minimum {$minStock}",
                            'reason' => "Stok berada di bawah ambang batas ({$minStock}) dan produk ini terjual {$p['units_sold']} unit pada periode ini.",
                            'priority' => $priority,
                            'action' => 'Prioritaskan restock secepatnya sesuai volume permintaan harian.',
                            'period_context' => $periodLabel
                        ]);
                    }
                }
            }

            // Rule C: Penurunan Penjualan
            if ($p['prev_units_sold'] >= $minActivity && $p['growth_units'] <= -$declineThreshold) {
                $findings[] = new BusinessFinding([
                    'id' => 'RULE-C-'.$p['id'],
                    'category' => 'Penjualan',
                    'title' => 'Penurunan Penjualan Signifikan',
                    'summary' => "Penjualan produk {$p['name']} menurun secara material dibandingkan periode sebelumnya.",
                    'entity_type' => 'product',
                    'entity_id' => $p['id'],
                    'entity_name' => $p['name'],
                    'actual_value' => round($p['growth_units'], 1) . '%',
                    'threshold' => "Batas toleransi penurunan -{$declineThreshold}%",
                    'reason' => "Penjualan turun dari {$p['prev_units_sold']} unit menjadi {$p['units_sold']} unit.",
                    'priority' => $p['growth_units'] <= -50 ? 'High' : 'Medium',
                    'action' => 'Periksa ketersediaan stok, harga kompetitor, atau lakukan promosi khusus untuk memulihkan permintaan.',
                    'period_context' => $periodLabel
                ]);
            }

            // Rule D: Produk Performa Tinggi (Top Contributors) - Let's say top 3 by revenue if they make up a chunk
            // Handled globally below loop for top rankings.
            
            // Rule E: Pergerakan lambat
            if ($p['units_sold'] == 0 && $p['prev_units_sold'] == 0 && $p['stock'] > 0) {
                // Assuming "lambat" applies if it hasn't sold at all in both periods (this+prev)
                $findings[] = new BusinessFinding([
                    'id' => 'RULE-E-'.$p['id'],
                    'category' => 'Performa Produk',
                    'title' => 'Produk Pergerakan Lambat',
                    'summary' => "Produk {$p['name']} tidak mencatat penjualan selama periode evaluasi berjalan.",
                    'entity_type' => 'product',
                    'entity_id' => $p['id'],
                    'entity_name' => $p['name'],
                    'actual_value' => '0 Penjualan',
                    'threshold' => '> 0 Penjualan',
                    'reason' => "Terdapat {$p['stock']} stok menganggur tanpa ada histori transaksi dalam rentang ini.",
                    'priority' => 'Low',
                    'action' => 'Evaluasi ulang harga jual, bundling, atau penempatan produk pada katalog utama.',
                    'period_context' => $periodLabel
                ]);
            }
        }

        // Global Rule D
        if (isset($productData['summary']['top_revenue_product']) && $productData['summary']['top_revenue_product']) {
            $topP = $productData['summary']['top_revenue_product'];
            $findings[] = new BusinessFinding([
                'id' => 'RULE-D-'.$topP['id'],
                'category' => 'Performa Produk',
                'title' => 'Kontributor Pendapatan Terbesar',
                'summary' => "Produk {$topP['name']} menyumbang pendapatan tertinggi pada periode ini.",
                'entity_type' => 'product',
                'entity_id' => $topP['id'],
                'entity_name' => $topP['name'],
                'actual_value' => 'Rp ' . number_format($topP['revenue'], 0, ',', '.'),
                'threshold' => 'Peringkat 1',
                'reason' => "Terjual {$topP['units_sold']} unit dengan total omzet yang memimpin keseluruhan katalog.",
                'priority' => 'Low', // Good thing, action is to maintain
                'action' => 'Pertahankan visibilitas produk dan ketersediaan stok agar momentum penjualan tetap terjaga.',
                'period_context' => $periodLabel
            ]);
        }

        return $findings;
    }

    protected function evaluateCustomers(array $customerData, string $periodLabel): array
    {
        $findings = [];
        $idleDays = config('taktik.decisions.idle_customer_days', 30);
        $repeatMin = config('taktik.decisions.repeat_buyer_min_tx', 3);

        foreach ($customerData['customers'] as $c) {
            
            // Rule F: Pelanggan lama tidak bertransaksi
            if ($c['days_since_last'] !== null && $c['days_since_last'] >= $idleDays) {
                // Determine priority based on how valuable they were
                $priority = $c['total_spend'] > 500000 ? 'Medium' : 'Low';
                $findings[] = new BusinessFinding([
                    'id' => 'RULE-F-'.$c['id'],
                    'category' => 'Retensi Pelanggan',
                    'title' => 'Pelanggan Pasif Berisiko Churn',
                    'summary' => "Pelanggan {$c['name']} sudah lama tidak bertransaksi padahal memiliki riwayat.",
                    'entity_type' => 'customer',
                    'entity_id' => $c['id'],
                    'entity_name' => $c['name'],
                    'actual_value' => "{$c['days_since_last']} Hari",
                    'threshold' => "Maksimum idle {$idleDays} Hari",
                    'reason' => "Terakhir bertransaksi pada {$c['last_transaction_date']->format('d M Y')} dengan total histori belanja Rp " . number_format($c['total_spend'], 0, ',', '.') . ".",
                    'priority' => $priority,
                    'action' => 'Kirim pesan promosi re-engagement (win-back) atau tawarkan diskon khusus untuk pembelian berikutnya.',
                    'period_context' => $periodLabel
                ]);
            }

            // Rule G: Pelanggan berulang (Loyalty)
            if ($c['transactions'] >= $repeatMin) {
                $findings[] = new BusinessFinding([
                    'id' => 'RULE-G-'.$c['id'],
                    'category' => 'Retensi Pelanggan',
                    'title' => 'Pelanggan Setia Terdeteksi',
                    'summary' => "Pelanggan {$c['name']} melakukan transaksi berulang dengan frekuensi tinggi.",
                    'entity_type' => 'customer',
                    'entity_id' => $c['id'],
                    'entity_name' => $c['name'],
                    'actual_value' => "{$c['transactions']} Transaksi",
                    'threshold' => "Minimum {$repeatMin} Transaksi",
                    'reason' => "Telah bertransaksi sebanyak {$c['transactions']} kali dengan total Rp " . number_format($c['total_spend'], 0, ',', '.') . ".",
                    'priority' => 'Low',
                    'action' => 'Pertimbangkan pelanggan ini masuk dalam program loyalitas VIP atau berikan akses prioritas untuk rilis produk baru.',
                    'period_context' => $periodLabel
                ]);
            }
        }

        // Rule H: Top Spenders
        if (!empty($customerData['customers'])) {
            // They are already sorted by total_spend descending
            $topC = $customerData['customers'][0]; // Assuming index 0 is max because we usorted in Behavior Service
            if ($topC['total_spend'] > 0) {
                $findings[] = new BusinessFinding([
                    'id' => 'RULE-H-'.$topC['id'],
                    'category' => 'Nilai Pelanggan',
                    'title' => 'Kontributor Omzet Tertinggi',
                    'summary' => "Pelanggan {$topC['name']} memberikan kontribusi belanja paling signifikan.",
                    'entity_type' => 'customer',
                    'entity_id' => $topC['id'],
                    'entity_name' => $topC['name'],
                    'actual_value' => 'Rp ' . number_format($topC['total_spend'], 0, ',', '.'),
                    'threshold' => 'Peringkat 1',
                    'reason' => "Nilai akumulasi belanja mencapai posisi teratas mengalahkan pelanggan lain dalam periode ini.",
                    'priority' => 'Low',
                    'action' => 'Bangun relasi khusus (personalized service) agar pelanggan tetap loyal.',
                    'period_context' => $periodLabel
                ]);
            }
        }

        return $findings;
    }
}
