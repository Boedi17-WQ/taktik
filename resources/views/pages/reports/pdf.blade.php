<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>TAKTIK - Laporan Penjualan dan Bisnis ({{ $periodLabel }})</title>
    <style>
        @page {
            margin: 15mm 12mm 18mm 12mm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 8.5pt;
            line-height: 1.35;
            color: #111111;
            background-color: #FFFFFF;
            margin: 0;
            padding: 0;
        }

        /* Utility & Typography */
        h1, h2, h3, h4, p {
            margin: 0;
            padding: 0;
        }

        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .text-muted { color: #555555; }
        .text-dark { color: #111111; }
        .text-xs { font-size: 7.5pt; }
        .text-sm { font-size: 8pt; }
        .text-base { font-size: 9pt; }
        .text-lg { font-size: 11pt; }
        .text-xl { font-size: 13pt; }

        /* Document Header */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #111111;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .logo-img {
            max-width: 140px;
            max-height: 48px;
            object-fit: contain;
        }

        .meta-box {
            background-color: #F8F9FA;
            border: 1px solid #E5E7EB;
            padding: 8px 12px;
            margin-bottom: 14px;
        }

        .meta-table {
            width: 100%;
            font-size: 8pt;
        }

        .meta-table td {
            padding: 2px 4px;
            vertical-align: top;
        }

        /* Section Headings */
        .section-title {
            font-size: 10pt;
            font-weight: bold;
            color: #111111;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-left: 3.5px solid #111111;
            padding-left: 6px;
            margin-top: 14px;
            margin-bottom: 8px;
        }

        /* KPI Cards Grid Table */
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px;
            margin-left: -6px;
            margin-right: -6px;
            margin-bottom: 12px;
        }

        .kpi-cell {
            background-color: #F9FAFB;
            border: 1px solid #D1D5DB;
            padding: 8px 10px;
            vertical-align: top;
            width: 20%;
        }

        .kpi-label {
            font-size: 7pt;
            color: #4B5563;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .kpi-value {
            font-size: 11pt;
            font-weight: bold;
            color: #111111;
            margin-bottom: 2px;
        }

        .kpi-desc {
            font-size: 6.5pt;
            color: #6B7280;
        }

        /* Report Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 8pt;
        }

        .data-table thead th {
            background-color: #111111;
            color: #FFFFFF;
            font-weight: bold;
            padding: 5px 6px;
            font-size: 7.5pt;
            text-align: left;
            border: 1px solid #111111;
        }

        .data-table thead th.text-center { text-align: center; }
        .data-table thead th.text-right { text-align: right; }

        .data-table tbody td {
            padding: 4.5px 6px;
            border: 1px solid #E5E7EB;
            vertical-align: middle;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #F9FAFB;
        }

        .data-table tfoot td {
            background-color: #F3F4F6;
            border-top: 1.5px solid #111111;
            border-bottom: 1.5px solid #111111;
            border-left: 1px solid #E5E7EB;
            border-right: 1px solid #E5E7EB;
            padding: 5px 6px;
            font-weight: bold;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 1.5px 5px;
            font-size: 6.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .badge-dark {
            background-color: #111111;
            color: #FFFFFF;
        }

        .badge-outline {
            background-color: #FFFFFF;
            color: #111111;
            border: 1px solid #111111;
        }

        .badge-light {
            background-color: #E5E7EB;
            color: #374151;
        }

        /* Empty state */
        .empty-row {
            text-align: center;
            padding: 18px !important;
            color: #6B7280;
            font-style: italic;
        }

        /* AI Executive Summary Box */
        .ai-box {
            border: 1px solid #9CA3AF;
            border-left: 4px solid #111111;
            background-color: #F9FAFB;
            padding: 9px 12px;
            margin-top: 14px;
            margin-bottom: 12px;
        }

        .ai-badge {
            display: inline-block;
            background-color: #111111;
            color: #FFFFFF;
            font-size: 6.5pt;
            font-weight: bold;
            padding: 1.5px 5px;
            margin-right: 6px;
        }

        /* Avoid breaks inside rows */
        tr {
            page-break-inside: avoid;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>

    {{-- ======================================================== --}}
    {{-- HEADER DOKUMEN                                           --}}
    {{-- ======================================================== --}}
    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 50%; vertical-align: middle;">
                @if(!empty($logoBase64))
                    <img src="{{ $logoBase64 }}" class="logo-img" alt="TAKTIK Logo">
                @else
                    <div style="font-size: 16pt; font-weight: bold; letter-spacing: -0.5px; color: #111111;">TAKTIK</div>
                @endif
                <div class="text-xs text-muted" style="margin-top: 3px;">
                    Sistem Analisis Penjualan &amp; Rekomendasi Strategi Bisnis UMKM Sembako
                </div>
            </td>
            <td style="width: 50%; text-align: right; vertical-align: middle;">
                <div class="text-xl text-bold text-dark">LAPORAN PENJUALAN &amp; BISNIS</div>
                <div class="text-xs text-muted" style="margin-top: 2px;">
                    ID Laporan: RPT-{{ $startDate->format('Ymd') }}-{{ $endDate->format('Ymd') }}
                </div>
            </td>
        </tr>
    </table>

    {{-- Metadata Bar --}}
    <div class="meta-box">
        <table class="meta-table" cellpadding="0" cellspacing="0">
            <tr>
                <td style="width: 18%;" class="text-bold text-muted">Periode Laporan:</td>
                <td style="width: 32%;" class="text-bold text-dark">{{ $periodLabel }}</td>
                <td style="width: 18%;" class="text-bold text-muted">Dicetak Pada:</td>
                <td style="width: 32%;" class="text-dark">{{ $printedAt }}</td>
            </tr>
            <tr>
                <td class="text-bold text-muted">Basis Data:</td>
                <td class="text-dark">MySQL (umkm_bi) &bull; Hanya Transaksi Lunas</td>
                <td class="text-bold text-muted">Penanggung Jawab:</td>
                <td class="text-dark">{{ $printedBy }}</td>
            </tr>
        </table>
    </div>

    {{-- ======================================================== --}}
    {{-- 1. RINGKASAN KINERJA PENJUALAN                           --}}
    {{-- ======================================================== --}}
    <div class="section-title">1. Ringkasan Kinerja Penjualan</div>

    <table class="kpi-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="kpi-cell" style="border-left: 3px solid #111111;">
                <div class="kpi-label">Total Penjualan</div>
                <div class="kpi-value">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
                <div class="kpi-desc">Omzet transaksi lunas</div>
            </td>
            <td class="kpi-cell" style="border-left: 3px solid #374151;">
                <div class="kpi-label">Transaksi Selesai</div>
                <div class="kpi-value">{{ number_format($summary['total_transactions'], 0, ',', '.') }}</div>
                <div class="kpi-desc">Faktur status lunas</div>
            </td>
            <td class="kpi-cell" style="border-left: 3px solid #4B5563;">
                <div class="kpi-label">Unit Terjual</div>
                <div class="kpi-value">{{ number_format($summary['total_units_sold'], 0, ',', '.') }}</div>
                <div class="kpi-desc">Kuantitas fisik produk</div>
            </td>
            <td class="kpi-cell" style="border-left: 3px solid #6B7280;">
                <div class="kpi-label">Rata-rata Transaksi</div>
                <div class="kpi-value">Rp {{ number_format($summary['avg_transaction_value'], 0, ',', '.') }}</div>
                <div class="kpi-desc">Nilai belanja rata-rata</div>
            </td>
            <td class="kpi-cell" style="border-left: 3px solid #9CA3AF;">
                <div class="kpi-label">Total Diskon</div>
                <div class="kpi-value">Rp {{ number_format($summary['total_discount'], 0, ',', '.') }}</div>
                <div class="kpi-desc">Potongan harga diberikan</div>
            </td>
        </tr>
    </table>

    @if($summary['pending_transactions_count'] > 0)
        <div style="font-size: 7pt; color: #4B5563; background-color: #F3F4F6; padding: 4px 8px; border: 1px dashed #9CA3AF; margin-bottom: 12px;">
            <strong>Catatan Faktual:</strong> Terdapat {{ $summary['pending_transactions_count'] }} transaksi dengan status 'Pending' pada periode ini yang belum diselesaikan dan tidak diperhitungkan dalam total omzet penjualan.
        </div>
    @endif

    {{-- ======================================================== --}}
    {{-- 2. DETAIL TRANSAKSI PENJUALAN LUNAS                      --}}
    {{-- ======================================================== --}}
    <div class="section-title">2. Detail Transaksi Penjualan Lunas</div>

    <table class="data-table" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th style="width: 4%;" class="text-center">No</th>
                <th style="width: 14%;">Tanggal</th>
                <th style="width: 22%;">No. Invoice</th>
                <th style="width: 16%;">Pelanggan</th>
                <th style="width: 6%;" class="text-center">Unit</th>
                <th style="width: 12%;" class="text-right">Subtotal</th>
                <th style="width: 10%;" class="text-right">Diskon</th>
                <th style="width: 16%;" class="text-right">Total Transaksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $index => $sale)
                @php
                    $saleUnits = $sale->saleDetails ? $sale->saleDetails->sum('quantity') : 0;
                    $custName = $sale->customer ? $sale->customer->name : 'Pelanggan Umum';
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $sale->sale_date ? $sale->sale_date->format('d/m/Y H:i') : '-' }}</td>
                    <td class="text-bold">{{ $sale->invoice_number }}</td>
                    <td>{{ $custName }}</td>
                    <td class="text-center">{{ number_format($saleUnits, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td>
                    <td class="text-right">
                        @if($sale->discount > 0)
                            -Rp {{ number_format($sale->discount, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right text-bold">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-row">
                        Tidak ada transaksi penjualan berstatus lunas yang tercatat pada rentang periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if(count($transactions) > 0)
            <tfoot>
                <tr>
                    <td colspan="4" class="text-right">TOTAL KESELURUHAN PERIODE:</td>
                    <td class="text-center">{{ number_format($summary['total_units_sold'], 0, ',', '.') }}</td>
                    <td class="text-right">-</td>
                    <td class="text-right">Rp {{ number_format($summary['total_discount'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    {{-- ======================================================== --}}
    {{-- 3. PERFORMA PRODUK TERJUAL                               --}}
    {{-- ======================================================== --}}
    <div class="section-title">3. Performa Produk Terjual (Kontribusi Penjualan)</div>

    <table class="data-table" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">Rank</th>
                <th style="width: 33%;">Nama Produk</th>
                <th style="width: 17%;">Kategori</th>
                <th style="width: 10%;" class="text-center">Terjual</th>
                <th style="width: 15%;" class="text-right">Total Omzet</th>
                <th style="width: 10%;" class="text-center">Frekuensi</th>
                <th style="width: 10%;" class="text-right">Kontribusi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productPerformance['products'] as $idx => $prod)
                <tr>
                    <td class="text-center text-bold">#{{ $idx + 1 }}</td>
                    <td class="text-bold">{{ $prod['name'] }}</td>
                    <td class="text-muted">{{ $prod['category'] }}</td>
                    <td class="text-center">{{ number_format($prod['units_sold'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($prod['total_revenue'], 0, ',', '.') }}</td>
                    <td class="text-center">{{ $prod['total_transactions'] }}x</td>
                    <td class="text-right text-bold">{{ $prod['revenue_percentage'] }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-row">
                        Belum ada data produk terjual pada periode laporan yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ======================================================== --}}
    {{-- 4. STATUS PERSEDIAAN STOK TERKINI                        --}}
    {{-- ======================================================== --}}
    <div class="section-title">4. Status Persediaan Stok Terkini</div>

    {{-- Inventory Mini Summary --}}
    <div style="margin-bottom: 8px; font-size: 7.5pt; color: #374151;">
        <strong>Total Katalog:</strong> {{ $inventoryData['summary']['total_skus'] }} SKU &bull;
        <strong>Total Fisik:</strong> {{ number_format($inventoryData['summary']['total_stock_units'], 0, ',', '.') }} Unit &bull;
        <strong>Stok Kritis / Menipis:</strong> {{ $inventoryData['summary']['low_stock_count'] }} Produk &bull;
        <strong>Stok Habis:</strong> {{ $inventoryData['summary']['out_of_stock_count'] }} Produk
    </div>

    <table class="data-table" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 35%;">Nama Produk</th>
                <th style="width: 18%;">Kategori</th>
                <th style="width: 14%;" class="text-right">Harga Jual</th>
                <th style="width: 9%;" class="text-center">Stok</th>
                <th style="width: 9%;" class="text-center">Min</th>
                <th style="width: 10%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inventoryData['products'] as $no => $item)
                <tr>
                    <td class="text-center">{{ $no + 1 }}</td>
                    <td class="text-bold">{{ $item['name'] }}</td>
                    <td class="text-muted">{{ $item['category'] }}</td>
                    <td class="text-right">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                    <td class="text-center text-bold">{{ $item['stock'] }}</td>
                    <td class="text-center text-muted">{{ $item['minimum_stock'] }}</td>
                    <td class="text-center">
                        @if($item['status'] === 'OUT OF STOCK')
                            <span class="badge badge-dark">HABIS</span>
                        @elseif($item['status'] === 'LOW STOCK')
                            <span class="badge badge-outline">MENIPIS</span>
                        @else
                            <span class="badge badge-light">TERSEDIA</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ======================================================== --}}
    {{-- 5. RINGKASAN EKSEKUTIF AI (JIKA TERSEDIA)                --}}
    {{-- ======================================================== --}}
    @if(!empty($aiSummary))
        <div class="section-title">5. Ringkasan Eksekutif AI</div>
        <div class="ai-box">
            <div style="margin-bottom: 5px;">
                <span class="ai-badge">AI EXECUTIVE SUMMARY</span>
                <span class="text-xs text-muted">Disintesis oleh Model AI berbasis data faktual UMKM</span>
            </div>
            <div class="text-sm text-bold text-dark" style="margin-bottom: 4px;">
                Diagnosis Kondisi Toko Sembako:
            </div>
            <div class="text-xs" style="line-height: 1.45; color: #222222;">
                {{ $aiSummary }}
            </div>
        </div>
    @endif

    {{-- Document Sign-off Footer --}}
    <div style="margin-top: 24px; font-size: 7.5pt; color: #6B7280; border-top: 1px solid #D1D5DB; padding-top: 6px;">
        Dokumen ini dibuat otomatis oleh <strong>TAKTIK (Sistem Analisis &amp; Rekomendasi Bisnis UMKM)</strong> berdasarkan data transaksi aktual MySQL. Seluruh hak cipta dilindungi.
    </div>

    {{-- Dynamic Page Numbering script via Dompdf --}}
    <script type="text/php">
        if (isset($pdf)) {
            $text = "Halaman {PAGE_NUM} dari {PAGE_COUNT}";
            $size = 7.5;
            $font = $fontMetrics->getFont("Helvetica", "normal");
            $width = $fontMetrics->getTextWidth($text, $font, $size);
            $pdf->page_text($pdf->get_width() - $width - 34, $pdf->get_height() - 28, $text, $font, $size, [0.35, 0.35, 0.35]);
            $docText = "TAKTIK UMKM — Laporan Bisnis Resmi";
            $pdf->page_text(34, $pdf->get_height() - 28, $docText, $font, $size, [0.45, 0.45, 0.45]);
        }
    </script>
</body>
</html>
