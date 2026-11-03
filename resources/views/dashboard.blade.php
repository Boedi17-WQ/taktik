<x-app-layout title="Dashboard">
    <x-page-header
        title="Dashboard"
        subtitle="Ringkasan performa bisnis UMKM Anda."
    />

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-6">

        {{-- Revenue --}}
        <div class="kpi-card blur-fade anim-delay-1">
            <div class="kpi-card__header">
                <p class="kpi-card__label">Total Pendapatan</p>
                <div class="kpi-card__icon">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="kpi-card__value" x-data="numberTicker({target: {{ (int)$totalRevenue }}, prefix: 'Rp '})" x-init="start()" x-text="display">—</p>
            <span class="kpi-card__change kpi-card__change--up">Dari seluruh transaksi</span>
        </div>

        {{-- Gross Profit --}}
        <div class="kpi-card blur-fade anim-delay-2">
            <div class="kpi-card__header">
                <p class="kpi-card__label">Estimasi Laba Kotor</p>
                <div class="kpi-card__icon">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                    </svg>
                </div>
            </div>
            <p class="kpi-card__value" x-data="numberTicker({target: {{ (int)$totalProfit }}, prefix: 'Rp '})" x-init="start()" x-text="display">—</p>
            <span class="kpi-card__change" style="color:var(--color-text-secondary)">Margin: {{ $kpis['profit_margin'] ?? 0 }}%</span>
        </div>

        {{-- Transactions --}}
        <div class="kpi-card blur-fade anim-delay-2">
            <div class="kpi-card__header">
                <p class="kpi-card__label">Total Transaksi</p>
                <div class="kpi-card__icon">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75"/>
                    </svg>
                </div>
            </div>
            <p class="kpi-card__value" x-data="numberTicker({target: {{ $totalTransactions }}})" x-init="start()" x-text="display">—</p>
            <span class="kpi-card__change" style="color:var(--color-text-secondary)">Semua waktu</span>
        </div>

        {{-- Customers --}}
        <div class="kpi-card blur-fade anim-delay-3">
            <div class="kpi-card__header">
                <p class="kpi-card__label">Total Pelanggan</p>
                <div class="kpi-card__icon">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                </div>
            </div>
            <p class="kpi-card__value" x-data="numberTicker({target: {{ $totalCustomers }}})" x-init="start()" x-text="display">—</p>
            <span class="kpi-card__change" style="color:var(--color-text-secondary)">Terdaftar di sistem</span>
        </div>

        {{-- Products --}}
        <div class="kpi-card blur-fade anim-delay-4">
            <div class="kpi-card__header">
                <p class="kpi-card__label">Produk Aktif</p>
                <div class="kpi-card__icon">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                    </svg>
                </div>
            </div>
            <p class="kpi-card__value" x-data="numberTicker({target: {{ $activeProducts }}})" x-init="start()" x-text="display">—</p>
            <span class="kpi-card__change" style="color:var(--color-text-secondary)">Stok &gt; 0</span>
        </div>
    </div>

    {{-- Charts Row & Insights --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">

        {{-- Sales Trend --}}
        <div class="card card--padded xl:col-span-2 blur-fade">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                <div>
                    <h2 style="font-size:0.9375rem;font-weight:600;color:var(--color-text-primary);margin-bottom:2px;">Tren Penjualan</h2>
                    <p style="font-size:0.75rem;color:var(--color-text-secondary);">30 hari terakhir</p>
                </div>
                <div>
                    <a href="{{ route('analytics.index') }}" class="btn btn--ghost btn--sm" style="font-size:0.75rem;">Analisis Detail &rarr;</a>
                </div>
            </div>
            @if(count($trend) > 0)
                <div style="height:300px; width:100%; position:relative;">
                    <canvas id="dashboardSalesTrendChart"></canvas>
                </div>
            @else
                <div class="empty-state" style="padding:32px 0;">
                    <svg class="empty-state__icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                    </svg>
                    <p class="empty-state__title">Belum ada data penjualan</p>
                    <p class="empty-state__desc">Chart akan ditampilkan setelah transaksi diinput.</p>
                </div>
            @endif
        </div>

        {{-- Business Insights --}}
        <div class="card card--padded blur-fade">
            <div style="margin-bottom:16px;">
                <h2 style="font-size:0.9375rem;font-weight:600;color:var(--color-text-primary);margin-bottom:2px;">Data Insight</h2>
                <p style="font-size:0.75rem;color:var(--color-text-secondary);">Insight bisnis berdasarkan data transaksi</p>
            </div>
            @if(!empty($insights))
                <ul style="list-style-type:none; padding:0; margin:0; display:flex; flex-direction:column; gap:12px;">
                    @foreach($insights as $insight)
                        <li style="display:flex; align-items:flex-start; gap:12px; padding:12px; background-color:var(--color-bg-secondary); border-radius:var(--radius-md);">
                            <svg style="width:20px; height:20px; flex-shrink:0; color:var(--color-text-primary);" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                            <span style="font-size:0.875rem; color:var(--color-text-primary); line-height:1.5;">{{ $insight }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="empty-state" style="padding:32px 0;">
                    <svg class="empty-state__icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18"/>
                    </svg>
                    <p class="empty-state__title">Belum ada insight</p>
                    <p class="empty-state__desc">Input transaksi untuk mendapatkan insight performa bisnis.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Recent Transactions --}}
    <div class="card blur-fade">
        <div style="padding:20px 24px;border-bottom:1px solid var(--color-border);display:flex;align-items:center;justify-content:space-between;">
            <h2 style="font-size:0.9375rem;font-weight:600;color:var(--color-text-primary);">Transaksi Terbaru</h2>
            <a href="{{ route('sales.index') }}" class="btn btn--ghost btn--sm" style="font-size:0.8125rem;">Lihat Semua</a>
        </div>
        
        @if($recentTransactions->count() > 0)
            <div class="table-responsive">
                <table style="width:100%; min-width:560px; text-align:left; border-collapse:collapse;">
                    <thead>
                        <tr style="background-color:var(--color-bg-secondary);color:var(--color-text-dark);font-size:0.75rem;text-transform:uppercase;">
                            <th style="padding:12px 24px;font-weight:600;border-bottom:1px solid var(--color-border);">Invoice</th>
                            <th style="padding:12px 24px;font-weight:600;border-bottom:1px solid var(--color-border);">Pelanggan</th>
                            <th style="padding:12px 24px;font-weight:600;border-bottom:1px solid var(--color-border);">Tanggal</th>
                            <th style="padding:12px 24px;font-weight:600;border-bottom:1px solid var(--color-border);">Total</th>
                            <th style="padding:12px 24px;font-weight:600;border-bottom:1px solid var(--color-border);">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTransactions as $sale)
                            <tr style="border-bottom:1px solid var(--color-border);" class="hover:bg-[var(--color-bg-primary)] transition-colors">
                                <td style="padding:12px 24px;font-size:0.8125rem;font-weight:500;color:var(--color-text-primary);">{{ $sale->invoice_number }}</td>
                                <td style="padding:12px 24px;font-size:0.8125rem;color:var(--color-text-secondary);">{{ $sale->customer->name }}</td>
                                <td style="padding:12px 24px;font-size:0.8125rem;color:var(--color-text-secondary);">{{ $sale->sale_date->format('d M Y') }}</td>
                                <td style="padding:12px 24px;font-size:0.8125rem;color:var(--color-text-primary);">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                                <td style="padding:12px 24px;font-size:0.8125rem;">
                                    @if($sale->payment_status === 'Lunas')
                                        <span class="badge" style="background-color:var(--color-bg-secondary);color:var(--color-text-primary);border:1px solid var(--color-text-primary);">Lunas</span>
                                    @else
                                        <span class="badge" style="background-color:var(--color-bg-secondary);color:var(--color-text-secondary);border:1px solid var(--color-text-secondary);">{{ $sale->payment_status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state" style="padding:40px 24px;text-align:center;">
                <svg class="empty-state__icon mx-auto" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:48px;height:48px;color:var(--color-disabled);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75"/>
                </svg>
                <p class="empty-state__title" style="font-size:1rem;font-weight:600;margin-top:12px;">Belum ada transaksi</p>
                <p class="empty-state__desc" style="color:var(--color-text-secondary);margin-top:4px;font-size:0.875rem;">Transaksi akan muncul di sini setelah input data dimulai.</p>
                <a href="{{ route('sales.create') }}" class="btn btn--primary mt-4 inline-flex">Mulai Input Transaksi</a>
            </div>
        @endif
    </div>

    @if(count($trend) > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('dashboardSalesTrendChart');
                if(!ctx) return;

                const trendData = @json($trend);
                const labels = trendData.map(item => item.date);
                const data = trendData.map(item => item.revenue);

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Pendapatan (Rp)',
                            data: data,
                            borderColor: '#000000',
                            backgroundColor: 'rgba(0,0,0,0.05)',
                            borderWidth: 2,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#000000',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            fill: true,
                            tension: 0.3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#111111',
                                titleColor: '#ffffff',
                                bodyColor: '#ffffff',
                                padding: 12,
                                cornerRadius: 4,
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) label += ': ';
                                        if (context.parsed.y !== null) {
                                            label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(context.parsed.y);
                                        }
                                        return label;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#E5E5E5', drawBorder: false },
                                ticks: {
                                    color: '#737373',
                                    font: { size: 11 },
                                    callback: function(value) {
                                        if(value >= 1000000) return (value / 1000000) + 'M';
                                        if(value >= 1000) return (value / 1000) + 'K';
                                        return value;
                                    }
                                }
                            },
                            x: {
                                grid: { display: false, drawBorder: false },
                                ticks: { color: '#737373', font: { size: 11 }, maxTicksLimit: 10 }
                            }
                        },
                        interaction: { intersect: false, mode: 'index' },
                    }
                });
            });
        </script>
    @endif

</x-app-layout>
