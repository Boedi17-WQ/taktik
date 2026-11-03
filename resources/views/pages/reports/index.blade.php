<x-app-layout title="Laporan Bisnis & Penjualan" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Laporan']
]">

    {{-- Print Only Header --}}
    <div class="print-header" style="display:none; margin-bottom:24px; border-bottom:2px solid #111111; padding-bottom:12px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
            <div>
                <h1 style="font-size:1.5rem; font-weight:800; margin:0; text-transform:uppercase; letter-spacing:0.05em; color:#000000;">
                    TAKTIK &mdash; LAPORAN PENJUALAN TOKO SEMBAKO
                </h1>
                <p style="font-size:0.875rem; color:#4B5563; margin:4px 0 0 0;">
                    Sistem Analisis Penjualan &amp; Rekomendasi Strategi Bisnis UMKM
                </p>
            </div>
            <div style="text-align:right; font-size:0.8125rem; color:#4B5563;">
                <p style="margin:0;">Periode: <strong style="color:#000000;">{{ $periodLabel }}</strong></p>
                <p style="margin:2px 0 0 0;">Dicetak pada: {{ now()->translatedFormat('d F Y H:i:s') }}</p>
            </div>
        </div>
    </div>

    {{-- Main Page Header & Actions --}}
    <div class="mb-6 blur-fade no-print" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px;">
        <div>
            <h1 style="font-size:1.5rem; font-weight:700; color:var(--color-text-primary); margin-bottom:4px; display:flex; align-items:center; gap:8px;">
                <svg style="width:24px; height:24px; color:var(--color-text-primary);" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                Laporan Bisnis &amp; Penjualan
            </h1>
            <p style="font-size:0.875rem; color:var(--color-text-secondary); max-width:680px;">
                Rekapitulasi komprehensif transaksi penjualan, kontribusi produk, dan status persediaan stok toko sembako berdasarkan data aktual.
            </p>
        </div>

        {{-- Export & Print Actions --}}
        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
            {{-- 1. Main Action: Download True PDF --}}
            <a href="{{ route('reports.export-pdf', ['start_date' => $startDateFormatted, 'end_date' => $endDateFormatted]) }}" 
               id="btn-download-pdf"
               class="btn btn--primary" 
               style="display:inline-flex; align-items:center; gap:6px; font-size:0.8125rem;">
                <svg style="width:16px; height:16px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.5V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span id="btn-pdf-label">Unduh PDF</span>
            </a>

            {{-- 2. Download CSV (Excel) --}}
            <a href="{{ route('reports.export-csv', ['start_date' => $startDateFormatted, 'end_date' => $endDateFormatted]) }}" 
               class="btn btn--outline" 
               style="display:inline-flex; align-items:center; gap:6px; font-size:0.8125rem;">
                <svg style="width:16px; height:16px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                <span>Unduh CSV (Excel)</span>
            </a>

            {{-- 3. Optional: Browser Page Print --}}
            <button onclick="window.print()" 
                    class="btn btn--outline" 
                    title="Cetak tampilan halaman web saat ini"
                    style="display:inline-flex; align-items:center; gap:6px; font-size:0.8125rem; color:var(--color-text-secondary);">
                <svg style="width:16px; height:16px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24-1.076-.672-2.03-1.272-2.829M12 3v13.5m0 0l-3-3m3 3l3-3m5.28 3.829c.24-1.076.672-2.03 1.272-2.829M3.75 19.5h16.5" />
                </svg>
                <span>Cetak Halaman</span>
            </button>
        </div>
    </div>

    {{-- Error Flash Messages --}}
    @if ($errors->any())
        <div class="alert alert--error mb-6 blur-fade no-print" role="alert" style="background-color:var(--color-bg-secondary); border:1px solid var(--color-black); color:var(--color-text-primary);">
            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <div style="font-size:0.875rem;">
                <strong style="display:block;">Terjadi Kesalahan Validasi Filter</strong>
                <ul style="margin:4px 0 0 16px; padding:0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Filter Card --}}
    <div class="card card--padded mb-6 blur-fade no-print" style="background-color:#FFFFFF; border:1px solid var(--color-border); padding:16px 20px;">
        <form method="GET" action="{{ route('reports.index') }}" style="display:flex; flex-direction:column; gap:12px;">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                    {{-- Start Date Input --}}
                    <div style="display:flex; align-items:center; gap:6px;">
                        <label for="start_date" style="font-size:0.8125rem; font-weight:600; color:var(--color-text-secondary); white-space:nowrap;">
                            Mulai:
                        </label>
                        <input type="date" 
                               id="start_date" 
                               name="start_date" 
                               value="{{ $startDateFormatted }}" 
                               class="form-input" 
                               style="padding:6px 10px; font-size:0.8125rem; width:auto; border-radius:var(--radius-sm); border:1px solid var(--color-border);">
                    </div>

                    {{-- End Date Input --}}
                    <div style="display:flex; align-items:center; gap:6px;">
                        <label for="end_date" style="font-size:0.8125rem; font-weight:600; color:var(--color-text-secondary); white-space:nowrap;">
                            Sampai:
                        </label>
                        <input type="date" 
                               id="end_date" 
                               name="end_date" 
                               value="{{ $endDateFormatted }}" 
                               class="form-input" 
                               style="padding:6px 10px; font-size:0.8125rem; width:auto; border-radius:var(--radius-sm); border:1px solid var(--color-border);">
                    </div>

                    {{-- Submit & Reset Buttons --}}
                    <button type="submit" class="btn btn--primary btn--sm" style="height:34px;">
                        <svg style="width:14px; height:14px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <span>Tampilkan Laporan</span>
                    </button>

                    <a href="{{ route('reports.index') }}" class="btn btn--outline btn--sm" style="height:34px;">
                        Reset
                    </a>
                </div>

                {{-- Presets Quick Filter Links --}}
                <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap; font-size:0.75rem;">
                    <span style="color:var(--color-text-secondary);">Preset:</span>
                    <a href="{{ route('reports.index', ['start_date' => now()->format('Y-m-d'), 'end_date' => now()->format('Y-m-d'), 'tab' => $tab]) }}" 
                       class="btn btn--outline btn--sm" style="padding:2px 8px; height:26px; font-size:0.75rem;">Hari Ini</a>
                    <a href="{{ route('reports.index', ['start_date' => now()->subDays(6)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d'), 'tab' => $tab]) }}" 
                       class="btn btn--outline btn--sm" style="padding:2px 8px; height:26px; font-size:0.75rem;">7 Hari</a>
                    <a href="{{ route('reports.index', ['start_date' => now()->subDays(29)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d'), 'tab' => $tab]) }}" 
                       class="btn btn--outline btn--sm" style="padding:2px 8px; height:26px; font-size:0.75rem;">30 Hari</a>
                    <a href="{{ route('reports.index', ['start_date' => now()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->format('Y-m-d'), 'tab' => $tab]) }}" 
                       class="btn btn--outline btn--sm" style="padding:2px 8px; height:26px; font-size:0.75rem;">Bulan Ini</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Period Status Callout (Rule Banner) --}}
    <div class="card card--padded mb-6 blur-fade" style="background-color:var(--color-bg-secondary); border:1px solid var(--color-border); padding:12px 18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div style="display:flex; align-items:center; gap:10px;">
            <span style="display:inline-block; width:8px; height:8px; border-radius:50%; background-color:#111111;"></span>
            <span style="font-size:0.875rem; font-weight:600; color:var(--color-text-primary);">
                Periode Laporan: {{ $periodLabel }}
            </span>
            <span style="font-size:0.75rem; color:var(--color-text-secondary); border-left:1px solid var(--color-border); padding-left:10px;">
                Hanya transaksi lunas yang dihitung sebagai penjualan selesai
            </span>
        </div>
        @if($salesData['summary']['pending_transactions_count'] > 0)
            <div style="font-size:0.75rem; color:#4B5563; background-color:#FFFFFF; border:1px solid var(--color-border); padding:3px 8px; border-radius:4px;">
                Terdapat <strong>{{ $salesData['summary']['pending_transactions_count'] }}</strong> transaksi pending (belum diselesaikan).
            </div>
        @endif
    </div>

    {{-- Navigation Tabs --}}
    <div class="mb-6 blur-fade no-print flex items-center border-b border-[var(--color-border)] gap-2 overflow-x-auto no-scrollbar pb-1" style="-webkit-overflow-scrolling: touch; white-space: nowrap;">
        <a href="{{ route('reports.index', ['start_date' => $startDateFormatted, 'end_date' => $endDateFormatted, 'tab' => 'sales']) }}"
           class="tab-link shrink-0 {{ $tab === 'sales' ? 'active' : '' }}"
           style="padding:10px 16px; font-size:0.875rem; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:8px; border-bottom:2px solid {{ $tab === 'sales' ? '#000000' : 'transparent' }}; color:{{ $tab === 'sales' ? '#000000' : 'var(--color-text-secondary)' }};">
            <svg style="width:16px; height:16px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v.375c0 .621.504 1.125 1.125 1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125H18" />
            </svg>
            <span>Ringkasan &amp; Detail Transaksi</span>
            <span style="font-size:0.75rem; background-color:{{ $tab === 'sales' ? '#111111' : '#E5E7EB' }}; color:{{ $tab === 'sales' ? '#FFFFFF' : '#374151' }}; padding:1px 6px; border-radius:10px;">
                {{ $salesData['summary']['total_transactions'] }}
            </span>
        </a>

        <a href="{{ route('reports.index', ['start_date' => $startDateFormatted, 'end_date' => $endDateFormatted, 'tab' => 'products']) }}"
           class="tab-link shrink-0 {{ $tab === 'products' ? 'active' : '' }}"
           style="padding:10px 16px; font-size:0.875rem; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:8px; border-bottom:2px solid {{ $tab === 'products' ? '#000000' : 'transparent' }}; color:{{ $tab === 'products' ? '#000000' : 'var(--color-text-secondary)' }};">
            <svg style="width:16px; height:16px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
            </svg>
            <span>Performa Produk</span>
            <span style="font-size:0.75rem; background-color:{{ $tab === 'products' ? '#111111' : '#E5E7EB' }}; color:{{ $tab === 'products' ? '#FFFFFF' : '#374151' }}; padding:1px 6px; border-radius:10px;">
                {{ count($productPerformance['products']) }}
            </span>
        </a>

        <a href="{{ route('reports.index', ['start_date' => $startDateFormatted, 'end_date' => $endDateFormatted, 'tab' => 'inventory']) }}"
           class="tab-link shrink-0 {{ $tab === 'inventory' ? 'active' : '' }}"
           style="padding:10px 16px; font-size:0.875rem; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:8px; border-bottom:2px solid {{ $tab === 'inventory' ? '#000000' : 'transparent' }}; color:{{ $tab === 'inventory' ? '#000000' : 'var(--color-text-secondary)' }};">
            <svg style="width:16px; height:16px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            <span>Status Persediaan Stok</span>
            <span style="font-size:0.75rem; background-color:{{ $tab === 'inventory' ? '#111111' : '#E5E7EB' }}; color:{{ $tab === 'inventory' ? '#FFFFFF' : '#374151' }}; padding:1px 6px; border-radius:10px;">
                {{ $inventoryData['summary']['total_skus'] }} SKU
            </span>
        </a>
    </div>

    {{-- ======================================================== --}}
    {{-- TAB 1: RINGKASAN & DETAIL TRANSAKSI PENJUALAN            --}}
    {{-- ======================================================== --}}
    @if($tab === 'sales')
        {{-- KPI Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6 blur-fade">
            {{-- Omzet --}}
            <div class="kpi-card">
                <p class="kpi-card__label">Total Penjualan Lunas</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    Rp {{ number_format($salesData['summary']['total_revenue'], 0, ',', '.') }}
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary)">Omzet kotor periode ini</span>
            </div>

            {{-- Laba Kotor --}}
            <div class="kpi-card">
                <p class="kpi-card__label">Estimasi Laba Kotor</p>
                <p class="kpi-card__value" style="font-size:1.25rem; color:#10b981;">
                    Rp {{ number_format($salesData['summary']['total_profit'] ?? 0, 0, ',', '.') }}
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary)">Keuntungan kotor produk</span>
            </div>

            {{-- Transaksi --}}
            <div class="kpi-card">
                <p class="kpi-card__label">Transaksi Selesai</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    {{ number_format($salesData['summary']['total_transactions'], 0, ',', '.') }}
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-primary)">Transaksi berstatus lunas</span>
            </div>

            {{-- Units Sold --}}
            <div class="kpi-card">
                <p class="kpi-card__label">Total Unit Terjual</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    {{ number_format($salesData['summary']['total_units_sold'], 0, ',', '.') }} Unit
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary)">Volume barang keluar</span>
            </div>

            {{-- AOV --}}
            <div class="kpi-card">
                <p class="kpi-card__label">Rata-Rata Transaksi</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    Rp {{ number_format($salesData['summary']['avg_transaction_value'], 0, ',', '.') }}
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary)">Nilai belanja per transaksi</span>
            </div>

            {{-- Diskon --}}
            <div class="kpi-card">
                <p class="kpi-card__label">Total Diskon</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    Rp {{ number_format($salesData['summary']['total_discount'], 0, ',', '.') }}
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary)">Potongan harga diberikan</span>
            </div>
        </div>

        {{-- Transactions Table Card --}}
        <div class="card card--padded blur-fade" style="padding:0; overflow:hidden;">
            <div style="padding:16px 20px; border-bottom:1px solid var(--color-border); display:flex; justify-content:space-between; align-items:center;">
                <h2 style="font-size:1rem; font-weight:700; margin:0; color:var(--color-text-primary);">
                    Daftar Transaksi Penjualan Lunas
                </h2>
                <span style="font-size:0.75rem; color:var(--color-text-secondary);">
                    Menampilkan {{ $salesData['transactions']->count() }} dari {{ $salesData['transactions']->total() }} transaksi
                </span>
            </div>

            @if($salesData['transactions']->isEmpty())
                <div class="empty-state" style="padding:56px 24px; text-align:center;">
                    <svg class="empty-state__icon mx-auto" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:56px;height:56px; color:var(--color-disabled);">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    <h3 class="empty-state__title" style="font-size:1.125rem; font-weight:600; margin-top:14px; color:var(--color-text-primary);">
                        Tidak Ada Transaksi Lunas
                    </h3>
                    <p class="empty-state__desc" style="color:var(--color-text-secondary); max-width:480px; margin:6px auto 0; font-size:0.875rem;">
                        Tidak ditemukan transaksi penjualan berstatus 'Lunas' pada rentang periode <strong>{{ $periodLabel }}</strong>. Silakan ubah filter tanggal untuk melihat periode lain.
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table" style="width:100%; min-width:860px; border-collapse:collapse; font-size:0.875rem;">
                        <thead>
                            <tr style="background-color:var(--color-bg-secondary); border-bottom:1px solid var(--color-border); text-align:left;">
                                <th style="padding:12px 16px; font-weight:600; width:50px;">No</th>
                                <th style="padding:12px 16px; font-weight:600;">Tanggal</th>
                                <th style="padding:12px 16px; font-weight:600;">Nomor Invoice</th>
                                <th style="padding:12px 16px; font-weight:600;">Pelanggan</th>
                                <th style="padding:12px 16px; font-weight:600; text-align:center;">Unit Terjual</th>
                                <th style="padding:12px 16px; font-weight:600; text-align:right;">Subtotal</th>
                                <th style="padding:12px 16px; font-weight:600; text-align:right;">Diskon</th>
                                <th style="padding:12px 16px; font-weight:600; text-align:right;">Total Transaksi</th>
                                <th style="padding:12px 16px; font-weight:600; text-align:center;">Status</th>
                                <th style="padding:12px 16px; font-weight:600; text-align:center;" class="no-print">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($salesData['transactions'] as $idx => $sale)
                                @php
                                    $unitCount = $sale->saleDetails->sum('quantity');
                                    $rowNumber = ($salesData['transactions']->currentPage() - 1) * $salesData['transactions']->perPage() + $idx + 1;
                                @endphp
                                <tr style="border-bottom:1px solid var(--color-border);">
                                    <td style="padding:12px 16px; color:var(--color-text-secondary);">{{ $rowNumber }}</td>
                                    <td style="padding:12px 16px; white-space:nowrap; font-weight:500;">
                                        {{ $sale->sale_date ? $sale->sale_date->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td style="padding:12px 16px; font-family:monospace; font-weight:600; color:#111111;">
                                        {{ $sale->invoice_number }}
                                    </td>
                                    <td style="padding:12px 16px;">
                                        @if($sale->customer)
                                            <a href="{{ route('customers.show', $sale->customer) }}" style="color:var(--color-text-primary); text-decoration:none; font-weight:500;">
                                                {{ $sale->customer->name }}
                                            </a>
                                        @else
                                            <span style="color:var(--color-text-secondary);">Pelanggan Umum</span>
                                        @endif
                                    </td>
                                    <td style="padding:12px 16px; text-align:center; font-weight:600;">
                                        {{ $unitCount }}
                                    </td>
                                    <td style="padding:12px 16px; text-align:right; color:var(--color-text-secondary);">
                                        Rp {{ number_format($sale->subtotal, 0, ',', '.') }}
                                    </td>
                                    <td style="padding:12px 16px; text-align:right; color:var(--color-text-secondary);">
                                        {{ $sale->discount > 0 ? 'Rp ' . number_format($sale->discount, 0, ',', '.') : '-' }}
                                    </td>
                                    <td style="padding:12px 16px; text-align:right; font-weight:700; color:#111111;">
                                        Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td style="padding:12px 16px; text-align:center;">
                                        <span style="background-color:#111111; color:#FFFFFF; font-size:0.75rem; font-weight:600; padding:2px 8px; border-radius:10px;">
                                            {{ $sale->payment_status }}
                                        </span>
                                    </td>
                                    <td style="padding:12px 16px; text-align:center;" class="no-print">
                                        <a href="{{ route('sales.show', $sale) }}" class="btn btn--outline btn--sm" style="padding:3px 10px; font-size:0.75rem;">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background-color:var(--color-bg-secondary); border-top:2px solid #111111; font-weight:700;">
                                <td colspan="4" style="padding:12px 16px; text-align:right;">TOTAL PERIODE INI:</td>
                                <td style="padding:12px 16px; text-align:center;">{{ number_format($salesData['summary']['total_units_sold'], 0, ',', '.') }}</td>
                                <td colspan="2" style="padding:12px 16px; text-align:right; color:var(--color-text-secondary);">
                                    Diskon: Rp {{ number_format($salesData['summary']['total_discount'], 0, ',', '.') }}
                                </td>
                                <td style="padding:12px 16px; text-align:right; font-size:1rem; color:#111111;">
                                    Rp {{ number_format($salesData['summary']['total_revenue'], 0, ',', '.') }}
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Pagination Links --}}
                @if($salesData['transactions']->hasPages())
                    <div style="padding:16px 20px; border-top:1px solid var(--color-border);" class="no-print">
                        {{ $salesData['transactions']->withQueryString()->links() }}
                    </div>
                @endif
            @endif
        </div>
    @endif

    {{-- ======================================================== --}}
    {{-- TAB 2: LAPORAN PERFORMA PRODUK                           --}}
    {{-- ======================================================== --}}
    @if($tab === 'products')
        {{-- Product Performance Summary --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 blur-fade">
            <div class="kpi-card">
                <p class="kpi-card__label">Total Produk Berkontribusi</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    {{ $productPerformance['summary']['total_products_sold'] }} Produk
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary)">Mencatatkan penjualan periode ini</span>
            </div>

            <div class="kpi-card">
                <p class="kpi-card__label">Total Unit Produk Terjual</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    {{ number_format($productPerformance['summary']['total_units_sold'], 0, ',', '.') }} Unit
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-primary)">Volume seluruh produk</span>
            </div>

            <div class="kpi-card">
                <p class="kpi-card__label">Total Nilai Penjualan Produk</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    Rp {{ number_format($productPerformance['summary']['total_revenue'], 0, ',', '.') }}
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary)">Akumulasi subtotal produk</span>
            </div>
        </div>

        <div class="card card--padded blur-fade" style="padding:0; overflow:hidden;">
            <div style="padding:16px 20px; border-bottom:1px solid var(--color-border); display:flex; justify-content:space-between; align-items:center;">
                <h2 style="font-size:1rem; font-weight:700; margin:0; color:var(--color-text-primary);">
                    Peringkat Kontribusi Penjualan Produk
                </h2>
                <span style="font-size:0.75rem; color:var(--color-text-secondary);">
                    Diurutkan berdasarkan total omzet penjualan tertinggi
                </span>
            </div>

            @if(empty($productPerformance['products']))
                <div class="empty-state" style="padding:56px 24px; text-align:center;">
                    <svg class="empty-state__icon mx-auto" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:56px;height:56px; color:var(--color-disabled);">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                    <h3 class="empty-state__title" style="font-size:1.125rem; font-weight:600; margin-top:14px; color:var(--color-text-primary);">
                        Belum Ada Data Penjualan Produk
                    </h3>
                    <p class="empty-state__desc" style="color:var(--color-text-secondary); max-width:480px; margin:6px auto 0; font-size:0.875rem;">
                        Tidak ada penjualan produk pada periode <strong>{{ $periodLabel }}</strong>.
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table" style="width:100%; min-width:860px; border-collapse:collapse; font-size:0.875rem;">
                        <thead>
                            <tr style="background-color:var(--color-bg-secondary); border-bottom:1px solid var(--color-border); text-align:left;">
                                <th style="padding:12px 16px; font-weight:600; width:60px; text-align:center;">Rank</th>
                                <th style="padding:12px 16px; font-weight:600;">Nama Produk</th>
                                <th style="padding:12px 16px; font-weight:600;">Kategori</th>
                                <th style="padding:12px 16px; font-weight:600; text-align:center;">Unit Terjual</th>
                                <th style="padding:12px 16px; font-weight:600; text-align:right;">Total Omzet Produk</th>
                                <th style="padding:12px 16px; font-weight:600; text-align:center;">Frekuensi Transaksi</th>
                                <th style="padding:12px 16px; font-weight:600; text-align:right;">Kontribusi Omzet</th>
                                <th style="padding:12px 16px; font-weight:600; text-align:center;">Stok Saat Ini</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($productPerformance['products'] as $idx => $prod)
                                <tr style="border-bottom:1px solid var(--color-border);">
                                    <td style="padding:12px 16px; text-align:center;">
                                        @if($idx === 0)
                                            <span style="background-color:#111111; color:#FFFFFF; font-size:0.75rem; font-weight:700; padding:2px 8px; border-radius:10px;">#1</span>
                                        @else
                                            <span style="color:var(--color-text-secondary); font-weight:600;">#{{ $idx + 1 }}</span>
                                        @endif
                                    </td>
                                    <td style="padding:12px 16px; font-weight:600; color:#111111;">
                                        {{ $prod['name'] }}
                                    </td>
                                    <td style="padding:12px 16px; color:var(--color-text-secondary);">
                                        {{ $prod['category'] }}
                                    </td>
                                    <td style="padding:12px 16px; text-align:center; font-weight:700;">
                                        {{ number_format($prod['units_sold'], 0, ',', '.') }}
                                    </td>
                                    <td style="padding:12px 16px; text-align:right; font-weight:700; color:#111111;">
                                        Rp {{ number_format($prod['total_revenue'], 0, ',', '.') }}
                                    </td>
                                    <td style="padding:12px 16px; text-align:center; color:var(--color-text-secondary);">
                                        {{ $prod['total_transactions'] }} Transaksi
                                    </td>
                                    <td style="padding:12px 16px; text-align:right;">
                                        <div style="display:flex; align-items:center; justify-content:flex-end; gap:8px;">
                                            <span style="font-weight:600; font-size:0.8125rem;">{{ $prod['revenue_percentage'] }}%</span>
                                            <div style="width:50px; height:6px; background-color:#E5E7EB; border-radius:3px; overflow:hidden;">
                                                <div style="width:{{ min(100, $prod['revenue_percentage']) }}%; height:100%; background-color:#111111;"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding:12px 16px; text-align:center;">
                                        <span style="font-weight:500; {{ $prod['current_stock'] <= $prod['minimum_stock'] ? 'color:#111111; font-weight:700;' : '' }}">
                                            {{ $prod['current_stock'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif

    {{-- ======================================================== --}}
    {{-- TAB 3: STATUS PERSEDIAAN STOK                            --}}
    {{-- ======================================================== --}}
    @if($tab === 'inventory')
        {{-- Inventory KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6 blur-fade">
            <div class="kpi-card">
                <p class="kpi-card__label">Total Item Katalog (SKU)</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    {{ $inventoryData['summary']['total_skus'] }} SKU
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary)">Seluruh variasi produk</span>
            </div>

            <div class="kpi-card">
                <p class="kpi-card__label">Total Unit Fisik Stok</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    {{ number_format($inventoryData['summary']['total_stock_units'], 0, ',', '.') }} Unit
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-primary)">Akumulasi kuantitas stok fisik</span>
            </div>

            <div class="kpi-card">
                <p class="kpi-card__label">Stok Kritis (Menipis)</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    {{ $inventoryData['summary']['low_stock_count'] }} Produk
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary)">Di bawah batas minimum</span>
            </div>

            <div class="kpi-card">
                <p class="kpi-card__label">Stok Habis (Kosong)</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    {{ $inventoryData['summary']['out_of_stock_count'] }} Produk
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-primary)">Stok tersisa 0 unit</span>
            </div>
        </div>

        <div class="card card--padded blur-fade" style="padding:0; overflow:hidden;">
            <div style="padding:16px 20px; border-bottom:1px solid var(--color-border); display:flex; justify-content:space-between; align-items:center;">
                <h2 style="font-size:1rem; font-weight:700; margin:0; color:var(--color-text-primary);">
                    Status Persediaan Seluruh Katalog Produk
                </h2>
                <span style="font-size:0.75rem; color:var(--color-text-secondary);">
                    Kondisi fisik terkini (diurutkan dari stok paling sedikit)
                </span>
            </div>

            <div class="table-responsive">
                <table class="table" style="width:100%; min-width:760px; border-collapse:collapse; font-size:0.875rem;">
                    <thead>
                        <tr style="background-color:var(--color-bg-secondary); border-bottom:1px solid var(--color-border); text-align:left;">
                            <th style="padding:12px 16px; font-weight:600; width:50px;">No</th>
                            <th style="padding:12px 16px; font-weight:600;">Nama Produk</th>
                            <th style="padding:12px 16px; font-weight:600;">Kategori</th>
                            <th style="padding:12px 16px; font-weight:600; text-align:right;">Harga Jual</th>
                            <th style="padding:12px 16px; font-weight:600; text-align:center;">Stok Saat Ini</th>
                            <th style="padding:12px 16px; font-weight:600; text-align:center;">Batas Minimum</th>
                            <th style="padding:12px 16px; font-weight:600; text-align:center;">Status Persediaan</th>
                            <th style="padding:12px 16px; font-weight:600; text-align:center;" class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inventoryData['products'] as $idx => $prod)
                            @php
                                $statusBadgeBg = match($prod['status']) {
                                    'OUT OF STOCK' => '#111111',
                                    'LOW STOCK' => '#525252',
                                    'AVAILABLE' => '#E5E7EB',
                                    default => '#E5E7EB',
                                };
                                $statusBadgeText = match($prod['status']) {
                                    'OUT OF STOCK', 'LOW STOCK' => '#FFFFFF',
                                    'AVAILABLE' => '#111111',
                                    default => '#111111',
                                };
                                $statusLabel = match($prod['status']) {
                                    'OUT OF STOCK' => 'STOK HABIS',
                                    'LOW STOCK' => 'STOK MENIPIS',
                                    'AVAILABLE' => 'TERSEDIA',
                                    default => $prod['status'],
                                };
                            @endphp
                            <tr style="border-bottom:1px solid var(--color-border);">
                                <td style="padding:12px 16px; color:var(--color-text-secondary);">{{ $idx + 1 }}</td>
                                <td style="padding:12px 16px; font-weight:600; color:#111111;">
                                    {{ $prod['name'] }}
                                </td>
                                <td style="padding:12px 16px; color:var(--color-text-secondary);">
                                    {{ $prod['category'] }}
                                </td>
                                <td style="padding:12px 16px; text-align:right;">
                                    Rp {{ number_format($prod['price'], 0, ',', '.') }}
                                </td>
                                <td style="padding:12px 16px; text-align:center; font-weight:700; font-size:0.9375rem;">
                                    {{ $prod['stock'] }}
                                </td>
                                <td style="padding:12px 16px; text-align:center; color:var(--color-text-secondary);">
                                    {{ $prod['minimum_stock'] }}
                                </td>
                                <td style="padding:12px 16px; text-align:center;">
                                    <span style="background-color:{{ $statusBadgeBg }}; color:{{ $statusBadgeText }}; font-size:0.75rem; font-weight:600; padding:2px 8px; border-radius:10px;">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td style="padding:12px 16px; text-align:center;" class="no-print">
                                    <a href="{{ route('products.edit', $prod['id']) }}" class="btn btn--outline btn--sm" style="padding:3px 10px; font-size:0.75rem;">
                                        Ubah Stok
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Print Style Sheet --}}
    <style>
        @media print {
            /* Hide UI components not relevant for print */
            .sidebar,
            .header,
            .no-print,
            .alert,
            nav,
            button,
            .btn {
                display: none !important;
            }

            .main-wrapper {
                margin: 0 !important;
                padding: 0 !important;
            }

            .content-area {
                padding: 0 !important;
            }

            .print-header {
                display: block !important;
            }

            body {
                background: #FFFFFF !important;
                color: #000000 !important;
                font-size: 11pt !important;
            }

            .card {
                border: 1px solid #111111 !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                page-break-inside: auto;
            }

            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }

            th, td {
                border: 1px solid #333333 !important;
                padding: 6px 8px !important;
            }

            tr {
                page-break-inside: avoid;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnPdf = document.getElementById('btn-download-pdf');
            const labelPdf = document.getElementById('btn-pdf-label');
            if (btnPdf && labelPdf) {
                btnPdf.addEventListener('click', function () {
                    const originalText = labelPdf.textContent;
                    labelPdf.textContent = 'Menyiapkan PDF...';
                    btnPdf.style.opacity = '0.7';
                    btnPdf.style.pointerEvents = 'none';

                    setTimeout(function () {
                        labelPdf.textContent = originalText;
                        btnPdf.style.opacity = '1';
                        btnPdf.style.pointerEvents = 'auto';
                    }, 4000);
                });
            }
        });
    </script>

</x-app-layout>
