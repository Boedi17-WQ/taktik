<x-app-layout title="Analisis Penjualan" :breadcrumbs="[
    ['label' => 'Analitik & AI', 'url' => '#'],
    ['label' => 'Analisis Penjualan']
]">

    <div class="mb-6 blur-fade flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 style="font-size:1.5rem; font-weight:700; color:var(--color-text-primary); margin-bottom:4px;">Analisis Penjualan</h1>
            <p style="font-size:0.875rem; color:var(--color-text-secondary);">Pahami performa bisnis berdasarkan data transaksi tercatat.</p>
        </div>
        
        <form method="GET" action="{{ route('analytics.index') }}" class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto" style="background-color:var(--color-bg-secondary); padding:8px 12px; border-radius:var(--radius-md); border:1px solid var(--color-border);">
            <div class="flex items-center gap-2 flex-1 sm:flex-initial">
                <label for="start_date" style="font-size:0.75rem; color:var(--color-text-secondary); white-space:nowrap;">Mulai:</label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate->format('Y-m-d') }}" class="form-input flex-1 sm:w-32" style="padding:4px 8px; font-size:0.75rem;" required>
            </div>
            <div class="flex items-center gap-2 flex-1 sm:flex-initial">
                <label for="end_date" style="font-size:0.75rem; color:var(--color-text-secondary); white-space:nowrap;">Sampai:</label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate->format('Y-m-d') }}" class="form-input flex-1 sm:w-32" style="padding:4px 8px; font-size:0.75rem;" required>
            </div>
            <button type="submit" class="btn btn--primary btn--sm w-full sm:w-auto justify-center" style="padding:4px 12px; height:30px;">Filter</button>
        </form>
    </div>

    @if(session('error'))
        <div style="margin-bottom:16px; padding:12px; background-color:var(--color-bg-secondary); border:1px solid var(--color-border); border-radius:var(--radius-sm); font-size:0.875rem; color:var(--color-text-primary);">
            {{ session('error') }}
        </div>
    @endif

    @if($kpis['transactions'] == 0 && empty($trend))
        <div class="empty-state blur-fade" style="padding:64px 24px; text-align:center;">
            <svg class="empty-state__icon mx-auto" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:64px;height:64px; color:var(--color-disabled);">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
            </svg>
            <h2 class="empty-state__title" style="font-size:1.125rem; font-weight:600; margin-top:16px;">Belum ada data penjualan</h2>
            <p class="empty-state__desc" style="color:var(--color-text-secondary); margin-top:8px;">Analisis penjualan akan tersedia setelah transaksi mulai tercatat.</p>
            <a href="{{ route('sales.create') }}" class="btn btn--primary mt-4 inline-flex">
                Input Transaksi
            </a>
        </div>
    @else

        @if(!empty($insights))
            <div class="card card--padded mb-6 blur-fade" style="background-color: var(--color-bg-secondary);">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                    <svg style="width:20px; height:20px; color:var(--color-text-primary);" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18"/>
                    </svg>
                    <h3 style="font-size:1rem; font-weight:600; color:var(--color-text-primary);">Data Insight</h3>
                </div>
                <ul style="list-style-type:disc; padding-left:24px; font-size:0.875rem; color:var(--color-text-secondary); line-height:1.6;">
                    @foreach($insights as $insight)
                        <li>{{ $insight }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- KPIs --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-6 blur-fade">
            <div class="kpi-card">
                <p class="kpi-card__label">Total Pendapatan</p>
                <p class="kpi-card__value" x-data="numberTicker({target: {{ $kpis['revenue'] }}, prefix: 'Rp '})" x-init="start()" x-text="display">—</p>
                @if($kpis['revenue_growth'] != 0)
                    <span class="kpi-card__change {{ $kpis['revenue_growth'] > 0 ? 'kpi-card__change--up' : 'kpi-card__change--down' }}">
                        {{ $kpis['revenue_growth'] > 0 ? '+' : '' }}{{ number_format($kpis['revenue_growth'], 1, ',', '.') }}% dibanding periode sebelumnya
                    </span>
                @else
                    <span class="kpi-card__change" style="color:var(--color-text-secondary)">Tidak ada perubahan</span>
                @endif
            </div>

            <div class="kpi-card">
                <p class="kpi-card__label">Total Transaksi</p>
                <p class="kpi-card__value" x-data="numberTicker({target: {{ $kpis['transactions'] }}})" x-init="start()" x-text="display">—</p>
                @if($kpis['transaction_growth'] != 0)
                    <span class="kpi-card__change {{ $kpis['transaction_growth'] > 0 ? 'kpi-card__change--up' : 'kpi-card__change--down' }}">
                        {{ $kpis['transaction_growth'] > 0 ? '+' : '' }}{{ number_format($kpis['transaction_growth'], 1, ',', '.') }}% dibanding periode sebelumnya
                    </span>
                @else
                    <span class="kpi-card__change" style="color:var(--color-text-secondary)">Tidak ada perubahan</span>
                @endif
            </div>

            <div class="kpi-card">
                <p class="kpi-card__label">Unit Terjual</p>
                <p class="kpi-card__value" x-data="numberTicker({target: {{ $kpis['units_sold'] }}})" x-init="start()" x-text="display">—</p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary)">Berdasarkan qty produk</span>
            </div>

            <div class="kpi-card">
                <p class="kpi-card__label">Rata-rata Transaksi</p>
                <p class="kpi-card__value" x-data="numberTicker({target: {{ $kpis['avg_transaction'] }}, prefix: 'Rp '})" x-init="start()" x-text="display">—</p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary)">Nilai per transaksi</span>
            </div>
        </div>

        {{-- Sales Trend Chart --}}
        <div class="card card--padded mb-6 blur-fade">
            <h2 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom:16px;">Tren Pendapatan</h2>
            <div style="height:300px; width:100%; position:relative;">
                <canvas id="salesTrendChart"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            {{-- Top Products --}}
            <div class="card card--padded blur-fade">
                <h2 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom:16px;">Produk Terlaris (Top 5)</h2>
                @if(count($products['top']) > 0)
                    <div class="table-responsive">
                        <table style="width:100%; min-width:440px; text-align:left; border-collapse:collapse;">
                            <thead>
                                <tr style="border-bottom:1px solid var(--color-border); font-size:0.75rem; text-transform:uppercase; color:var(--color-text-secondary);">
                                    <th style="padding:8px 0; font-weight:600;">Produk</th>
                                    <th style="padding:8px 0; font-weight:600; text-align:center;">Unit</th>
                                    <th style="padding:8px 0; font-weight:600; text-align:right;">Pendapatan</th>
                                    <th style="padding:8px 0; font-weight:600; text-align:right;">Kontribusi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products['top'] as $p)
                                    <tr style="border-bottom:1px solid var(--color-border);">
                                        <td style="padding:12px 0; font-size:0.875rem; font-weight:500; color:var(--color-text-primary);">{{ $p['name'] }}</td>
                                        <td style="padding:12px 0; font-size:0.875rem; text-align:center; color:var(--color-text-secondary);">{{ $p['units_sold'] }}</td>
                                        <td style="padding:12px 0; font-size:0.875rem; text-align:right; color:var(--color-text-primary);">Rp {{ number_format($p['revenue'], 0, ',', '.') }}</td>
                                        <td style="padding:12px 0; font-size:0.875rem; text-align:right; color:var(--color-text-secondary);">{{ number_format($p['contribution'], 1, ',', '.') }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p style="font-size:0.875rem; color:var(--color-text-secondary);">Belum ada data produk terjual.</p>
                @endif
            </div>

            {{-- Low Performing Products --}}
            <div class="card card--padded blur-fade">
                <h2 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom:16px;">Produk Performa Rendah</h2>
                @if(count($products['low']) > 0)
                    <div class="table-responsive">
                        <table style="width:100%; min-width:380px; text-align:left; border-collapse:collapse;">
                            <thead>
                                <tr style="border-bottom:1px solid var(--color-border); font-size:0.75rem; text-transform:uppercase; color:var(--color-text-secondary);">
                                    <th style="padding:8px 0; font-weight:600;">Produk</th>
                                    <th style="padding:8px 0; font-weight:600; text-align:center;">Unit</th>
                                    <th style="padding:8px 0; font-weight:600; text-align:right;">Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products['low'] as $p)
                                    <tr style="border-bottom:1px solid var(--color-border);">
                                        <td style="padding:12px 0; font-size:0.875rem; font-weight:500; color:var(--color-text-primary);">{{ $p['name'] }}</td>
                                        <td style="padding:12px 0; font-size:0.875rem; text-align:center; color:var(--color-text-secondary);">{{ $p['units_sold'] }}</td>
                                        <td style="padding:12px 0; font-size:0.875rem; text-align:right; color:var(--color-text-primary);">Rp {{ number_format($p['revenue'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p style="font-size:0.875rem; color:var(--color-text-secondary);">Data belum memadai.</p>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            {{-- Category Performance --}}
            <div class="card card--padded blur-fade">
                <h2 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom:16px;">Performa Kategori</h2>
                @if(count($categories) > 0)
                    <div class="table-responsive">
                        <table style="width:100%; min-width:440px; text-align:left; border-collapse:collapse;">
                            <thead>
                                <tr style="border-bottom:1px solid var(--color-border); font-size:0.75rem; text-transform:uppercase; color:var(--color-text-secondary);">
                                    <th style="padding:8px 0; font-weight:600;">Kategori</th>
                                    <th style="padding:8px 0; font-weight:600; text-align:center;">Unit</th>
                                    <th style="padding:8px 0; font-weight:600; text-align:right;">Pendapatan</th>
                                    <th style="padding:8px 0; font-weight:600; text-align:right;">Kontribusi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $c)
                                    <tr style="border-bottom:1px solid var(--color-border);">
                                        <td style="padding:12px 0; font-size:0.875rem; font-weight:500; color:var(--color-text-primary);">{{ $c['name'] }}</td>
                                        <td style="padding:12px 0; font-size:0.875rem; text-align:center; color:var(--color-text-secondary);">{{ $c['units_sold'] }}</td>
                                        <td style="padding:12px 0; font-size:0.875rem; text-align:right; color:var(--color-text-primary);">Rp {{ number_format($c['revenue'], 0, ',', '.') }}</td>
                                        <td style="padding:12px 0; font-size:0.875rem; text-align:right; color:var(--color-text-secondary);">{{ number_format($c['contribution'], 1, ',', '.') }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p style="font-size:0.875rem; color:var(--color-text-secondary);">Belum ada data kategori.</p>
                @endif
            </div>

            {{-- Customer Performance --}}
            <div class="card card--padded blur-fade">
                <h2 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom:16px;">Pelanggan dengan Pengeluaran Tertinggi</h2>
                @if(count($customers['top_spending']) > 0)
                    <div style="overflow-x:auto;">
                        <table style="width:100%; text-align:left; border-collapse:collapse;">
                            <thead>
                                <tr style="border-bottom:1px solid var(--color-border); font-size:0.75rem; text-transform:uppercase; color:var(--color-text-secondary);">
                                    <th style="padding:8px 0; font-weight:600;">Pelanggan</th>
                                    <th style="padding:8px 0; font-weight:600; text-align:center;">Transaksi</th>
                                    <th style="padding:8px 0; font-weight:600; text-align:right;">Total Pengeluaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customers['top_spending'] as $c)
                                    <tr style="border-bottom:1px solid var(--color-border);">
                                        <td style="padding:12px 0; font-size:0.875rem; font-weight:500; color:var(--color-text-primary);">{{ $c['name'] }}</td>
                                        <td style="padding:12px 0; font-size:0.875rem; text-align:center; color:var(--color-text-secondary);">{{ $c['transactions'] }}</td>
                                        <td style="padding:12px 0; font-size:0.875rem; text-align:right; color:var(--color-text-primary);">Rp {{ number_format($c['revenue'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div style="margin-top:12px; font-size:0.75rem; color:var(--color-text-secondary);">
                        Total {{ $customers['active_count'] }} pelanggan aktif pada periode ini.
                    </div>
                @else
                    <p style="font-size:0.875rem; color:var(--color-text-secondary);">Belum ada data pelanggan.</p>
                @endif
            </div>
        </div>

        {{-- Add Chart.js --}}
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('salesTrendChart');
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
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: '#111111',
                                titleColor: '#ffffff',
                                bodyColor: '#ffffff',
                                padding: 12,
                                cornerRadius: 4,
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) {
                                            label += ': ';
                                        }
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
                                grid: {
                                    color: '#E5E5E5',
                                    drawBorder: false,
                                },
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
                                grid: {
                                    display: false,
                                    drawBorder: false,
                                },
                                ticks: {
                                    color: '#737373',
                                    font: { size: 11 },
                                    maxTicksLimit: 10
                                }
                            }
                        },
                        interaction: {
                            intersect: false,
                            mode: 'index',
                        },
                    }
                });
            });
        </script>
    @endif

</x-app-layout>
