<x-app-layout title="Analisis Perilaku" :breadcrumbs="[
    ['label' => 'Analitik & AI', 'url' => '#'],
    ['label' => 'Analisis Perilaku']
]">

    <div class="mb-6 blur-fade" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div>
            <h1 style="font-size:1.5rem; font-weight:700; color:var(--color-text-primary); margin-bottom:4px;">Analisis Perilaku</h1>
            <p style="font-size:0.875rem; color:var(--color-text-secondary);">Analisis aktivitas pelanggan dan performa produk secara mendalam.</p>
        </div>
        
        <form method="GET" action="{{ route('behavior.index') }}" style="display:flex; align-items:center; gap:12px; background-color:var(--color-bg-secondary); padding:8px 16px; border-radius:var(--radius-md); border:1px solid var(--color-border);">
            <div style="display:flex; align-items:center; gap:8px;">
                <label for="period" style="font-size:0.75rem; color:var(--color-text-secondary);">Periode:</label>
                <select name="period" id="period" class="form-input" style="padding:4px 8px; font-size:0.75rem; width:auto;" onchange="this.form.submit()">
                    <option value="today" {{ $period == 'today' ? 'selected' : '' }}>Hari ini</option>
                    <option value="7_days" {{ $period == '7_days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                    <option value="30_days" {{ $period == '30_days' ? 'selected' : '' }}>30 Hari Terakhir</option>
                    <option value="this_month" {{ $period == 'this_month' ? 'selected' : '' }}>Bulan ini</option>
                    <option value="last_month" {{ $period == 'last_month' ? 'selected' : '' }}>Bulan sebelumnya</option>
                </select>
            </div>
        </form>
    </div>

    @if($customerData['summary']['total_transactions'] == 0 && $productData['summary']['total_units_sold'] == 0)
        <div class="empty-state blur-fade" style="padding:64px 24px; text-align:center;">
            <svg class="empty-state__icon mx-auto" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:64px;height:64px; color:var(--color-disabled);">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
            </svg>
            <h2 class="empty-state__title" style="font-size:1.125rem; font-weight:600; margin-top:16px;">Belum ada data pada periode ini</h2>
            <p class="empty-state__desc" style="color:var(--color-text-secondary); margin-top:8px;">Silakan pilih periode lain atau masukkan data transaksi baru.</p>
        </div>
    @else
        {{-- Section 1: Customer Behavior --}}
        <div class="mb-8">
            <h2 style="font-size:1.25rem; font-weight:600; color:var(--color-text-primary); margin-bottom:16px; padding-bottom:8px; border-bottom:1px solid var(--color-border);">Analisis Pelanggan</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-6 blur-fade">
                <div class="kpi-card magic-card">
                    <p class="kpi-card__label">Pelanggan Aktif</p>
                    <p class="kpi-card__value" x-data="numberTicker({target: {{ $customerData['summary']['active_customers'] }}})" x-init="start()" x-text="display">—</p>
                    <span class="kpi-card__change" style="color:var(--color-text-secondary)">Bertransaksi di periode ini</span>
                </div>

                <div class="kpi-card magic-card">
                    <p class="kpi-card__label">Total Transaksi</p>
                    <p class="kpi-card__value" x-data="numberTicker({target: {{ $customerData['summary']['total_transactions'] }}})" x-init="start()" x-text="display">—</p>
                    <span class="kpi-card__change" style="color:var(--color-text-secondary)">Transaksi tervalidasi</span>
                </div>

                <div class="kpi-card magic-card">
                    <p class="kpi-card__label">Total Belanja</p>
                    <p class="kpi-card__value" x-data="numberTicker({target: {{ $customerData['summary']['total_spend'] }}, prefix: 'Rp '})" x-init="start()" x-text="display">—</p>
                    <span class="kpi-card__change" style="color:var(--color-text-secondary)">Nilai belanja dari pelanggan</span>
                </div>

                <div class="kpi-card magic-card">
                    <p class="kpi-card__label">Rata-rata Transaksi</p>
                    <p class="kpi-card__value" x-data="numberTicker({target: {{ $customerData['summary']['avg_transaction_all'] }}, prefix: 'Rp '})" x-init="start()" x-text="display">—</p>
                    <span class="kpi-card__change" style="color:var(--color-text-secondary)">Rata-rata belanja per transaksi</span>
                </div>
            </div>

            <div class="card card--padded blur-fade">
                <h3 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom:16px;">Tabel Perilaku Pelanggan</h3>
                <div style="overflow-x:auto;">
                    <table style="width:100%; text-align:left; border-collapse:collapse;">
                        <thead>
                            <tr style="border-bottom:1px solid var(--color-border); font-size:0.75rem; text-transform:uppercase; color:var(--color-text-secondary);">
                                <th style="padding:8px 0; font-weight:600;">Nama Pelanggan</th>
                                <th style="padding:8px 0; font-weight:600; text-align:center;">Transaksi</th>
                                <th style="padding:8px 0; font-weight:600; text-align:right;">Total Belanja</th>
                                <th style="padding:8px 0; font-weight:600; text-align:right;">Rata-rata</th>
                                <th style="padding:8px 0; font-weight:600; text-align:center;">Terakhir Beli</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customerData['customers'] as $c)
                                @if($c['transactions'] > 0)
                                <tr style="border-bottom:1px solid var(--color-border);">
                                    <td style="padding:12px 0; font-size:0.875rem; font-weight:500; color:var(--color-text-primary);">{{ $c['name'] }}</td>
                                    <td style="padding:12px 0; font-size:0.875rem; text-align:center; color:var(--color-text-secondary);">{{ $c['transactions'] }}x</td>
                                    <td style="padding:12px 0; font-size:0.875rem; text-align:right; color:var(--color-text-primary);">Rp {{ number_format($c['total_spend'], 0, ',', '.') }}</td>
                                    <td style="padding:12px 0; font-size:0.875rem; text-align:right; color:var(--color-text-secondary);">Rp {{ number_format($c['avg_transaction'], 0, ',', '.') }}</td>
                                    <td style="padding:12px 0; font-size:0.875rem; text-align:center;">
                                        @if($c['days_since_last'] !== null)
                                            <span style="color:var(--color-text-primary);">{{ $c['last_transaction_date']->format('d M Y') }}</span>
                                            <br>
                                            <span style="color:var(--color-text-secondary); font-size:0.75rem;">{{ $c['days_since_last'] == 0 ? 'Hari ini' : $c['days_since_last'] . ' hari lalu' }}</span>
                                        @else
                                            <span style="color:var(--color-disabled);">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                            @if($customerData['summary']['active_customers'] == 0)
                                <tr><td colspan="5" style="padding:12px 0; text-align:center; color:var(--color-text-secondary); font-size:0.875rem;">Tidak ada pelanggan yang bertransaksi.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Section 2: Product Performance --}}
        <div class="mb-8">
            <h2 style="font-size:1.25rem; font-weight:600; color:var(--color-text-primary); margin-bottom:16px; padding-bottom:8px; border-bottom:1px solid var(--color-border);">Performa Produk</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-6 blur-fade">
                <div class="kpi-card magic-card">
                    <p class="kpi-card__label">Produk Terjual</p>
                    <p class="kpi-card__value" x-data="numberTicker({target: {{ $productData['summary']['total_products_sold'] }}})" x-init="start()" x-text="display">—</p>
                    <span class="kpi-card__change" style="color:var(--color-text-secondary)">SKU unik yang laku</span>
                </div>

                <div class="kpi-card magic-card">
                    <p class="kpi-card__label">Total Unit</p>
                    <p class="kpi-card__value" x-data="numberTicker({target: {{ $productData['summary']['total_units_sold'] }}})" x-init="start()" x-text="display">—</p>
                    <span class="kpi-card__change" style="color:var(--color-text-secondary)">Kuantitas fisik</span>
                </div>

                <div class="kpi-card magic-card">
                    <p class="kpi-card__label">Top Revenue</p>
                    @if($productData['summary']['top_revenue_product'])
                        <p class="kpi-card__value" style="font-size:1.1rem; line-height:1.2; word-break:break-word;">{{ $productData['summary']['top_revenue_product']['name'] }}</p>
                        <span class="kpi-card__change" style="color:var(--color-text-secondary)">Rp {{ number_format($productData['summary']['top_revenue_product']['revenue'], 0, ',', '.') }}</span>
                    @else
                        <p class="kpi-card__value">—</p>
                    @endif
                </div>

                <div class="kpi-card magic-card">
                    <p class="kpi-card__label">Top Volume</p>
                    @if($productData['summary']['top_volume_product'])
                        <p class="kpi-card__value" style="font-size:1.1rem; line-height:1.2; word-break:break-word;">{{ $productData['summary']['top_volume_product']['name'] }}</p>
                        <span class="kpi-card__change" style="color:var(--color-text-secondary)">{{ $productData['summary']['top_volume_product']['units_sold'] }} Unit</span>
                    @else
                        <p class="kpi-card__value">—</p>
                    @endif
                </div>
            </div>

            <div class="card card--padded blur-fade">
                <h3 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom:16px;">Tabel Performa Produk</h3>
                <div style="overflow-x:auto;">
                    <table style="width:100%; text-align:left; border-collapse:collapse;">
                        <thead>
                            <tr style="border-bottom:1px solid var(--color-border); font-size:0.75rem; text-transform:uppercase; color:var(--color-text-secondary);">
                                <th style="padding:8px 0; font-weight:600;">Produk</th>
                                <th style="padding:8px 0; font-weight:600;">Kategori</th>
                                <th style="padding:8px 0; font-weight:600; text-align:center;">Unit</th>
                                <th style="padding:8px 0; font-weight:600; text-align:right;">Pendapatan</th>
                                <th style="padding:8px 0; font-weight:600; text-align:right;">Tren Pendapatan</th>
                                <th style="padding:8px 0; font-weight:600; text-align:center;">Stok Aktual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($productData['products'] as $p)
                                @if($p['units_sold'] > 0 || $p['prev_units_sold'] > 0)
                                <tr style="border-bottom:1px solid var(--color-border);">
                                    <td style="padding:12px 0; font-size:0.875rem; font-weight:500; color:var(--color-text-primary);">{{ $p['name'] }}</td>
                                    <td style="padding:12px 0; font-size:0.875rem; color:var(--color-text-secondary);">{{ $p['category'] }}</td>
                                    <td style="padding:12px 0; font-size:0.875rem; text-align:center; color:var(--color-text-secondary);">{{ $p['units_sold'] }}</td>
                                    <td style="padding:12px 0; font-size:0.875rem; text-align:right; color:var(--color-text-primary);">Rp {{ number_format($p['revenue'], 0, ',', '.') }}</td>
                                    <td style="padding:12px 0; font-size:0.875rem; text-align:right;">
                                        @if($p['growth_revenue'] > 0)
                                            <span style="color:#111111; font-weight:500;">+{{ number_format($p['growth_revenue'], 1, ',', '.') }}%</span>
                                        @elseif($p['growth_revenue'] < 0)
                                            <span style="color:#737373;">{{ number_format($p['growth_revenue'], 1, ',', '.') }}%</span>
                                        @else
                                            <span style="color:var(--color-text-secondary);">-</span>
                                        @endif
                                    </td>
                                    <td style="padding:12px 0; font-size:0.875rem; text-align:center;">
                                        @if($p['stock'] <= 5 && $p['stock'] > 0)
                                            <span style="display:inline-block; padding:2px 8px; background-color:var(--color-border); border-radius:12px; font-size:0.75rem; font-weight:600;">Sisa {{ $p['stock'] }}</span>
                                        @elseif($p['stock'] == 0)
                                            <span style="display:inline-block; padding:2px 8px; background-color:#111111; color:#ffffff; border-radius:12px; font-size:0.75rem; font-weight:600;">Habis</span>
                                        @else
                                            <span style="color:var(--color-text-secondary);">{{ $p['stock'] }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                            @if($productData['summary']['total_products_sold'] == 0)
                                <tr><td colspan="6" style="padding:12px 0; text-align:center; color:var(--color-text-secondary); font-size:0.875rem;">Tidak ada produk yang terjual.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        {{-- Section 3: Visualisasi --}}
        <div class="mb-8">
            <h2 style="font-size:1.25rem; font-weight:600; color:var(--color-text-primary); margin-bottom:16px; padding-bottom:8px; border-bottom:1px solid var(--color-border);">Visualisasi Data</h2>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="card card--padded blur-fade">
                    <h3 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom:16px;">Top 5 Produk Pendapatan Tertinggi</h3>
                    <div style="height:300px; width:100%; position:relative;">
                        <canvas id="topProductsChart"></canvas>
                    </div>
                </div>
                <div class="card card--padded blur-fade">
                    <h3 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom:16px;">Kontribusi Kategori Terhadap Pendapatan</h3>
                    <div style="height:300px; width:100%; position:relative;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Top Products Chart
                const productsData = @json(array_slice($productData['products'], 0, 5));
                const topProductsCtx = document.getElementById('topProductsChart');
                
                if (topProductsCtx && productsData.length > 0) {
                    new Chart(topProductsCtx, {
                        type: 'bar',
                        data: {
                            labels: productsData.map(p => p.name),
                            datasets: [{
                                label: 'Pendapatan (Rp)',
                                data: productsData.map(p => p.revenue),
                                backgroundColor: '#111111',
                                borderRadius: 4,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: { color: '#E5E5E5', drawBorder: false },
                                    ticks: {
                                        color: '#737373',
                                        callback: function(value) {
                                            if(value >= 1000000) return (value / 1000000) + 'M';
                                            if(value >= 1000) return (value / 1000) + 'K';
                                            return value;
                                        }
                                    }
                                },
                                x: {
                                    grid: { display: false, drawBorder: false },
                                    ticks: { color: '#737373' }
                                }
                            }
                        }
                    });
                }

                // Category Chart
                const categoryData = @json($productData['category_data']);
                const categoryCtx = document.getElementById('categoryChart');
                
                if (categoryCtx && categoryData.length > 0) {
                    new Chart(categoryCtx, {
                        type: 'doughnut',
                        data: {
                            labels: categoryData.map(c => c.name),
                            datasets: [{
                                data: categoryData.map(c => c.revenue),
                                backgroundColor: ['#000000', '#333333', '#666666', '#999999', '#CCCCCC'],
                                borderWidth: 0,
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'right',
                                    labels: { color: '#737373', font: { size: 12 } }
                                }
                            },
                            cutout: '70%'
                        }
                    });
                }
            });
        </script>
    @endif
</x-app-layout>
