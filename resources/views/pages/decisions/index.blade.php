<x-app-layout title="Pusat Keputusan Bisnis" :breadcrumbs="[
    ['label' => 'Analitik & AI', 'url' => '#'],
    ['label' => 'Pusat Keputusan Bisnis']
]">

    <div class="mb-6 blur-fade flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 style="font-size:1.5rem; font-weight:700; color:var(--color-text-primary); margin-bottom:4px;">Pusat Keputusan Bisnis</h1>
            <p style="font-size:0.875rem; color:var(--color-text-secondary);">Rekomendasi tindakan awal berdasarkan evaluasi aturan bisnis (Rule-Based Engine).</p>
        </div>
        
        <form method="GET" action="{{ route('decisions.index') }}" class="flex items-center gap-3 w-full sm:w-auto" style="background-color:var(--color-bg-secondary); padding:8px 14px; border-radius:var(--radius-md); border:1px solid var(--color-border);">
            <label for="period" style="font-size:0.75rem; color:var(--color-text-secondary); white-space:nowrap;">Periode:</label>
            <select name="period" id="period" class="form-input flex-1 sm:w-auto" style="padding:4px 8px; font-size:0.75rem;" onchange="this.form.submit()">
                <option value="today" {{ $period == 'today' ? 'selected' : '' }}>Hari ini</option>
                <option value="7_days" {{ $period == '7_days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                <option value="30_days" {{ $period == '30_days' ? 'selected' : '' }}>30 Hari Terakhir</option>
                <option value="this_month" {{ $period == 'this_month' ? 'selected' : '' }}>Bulan ini</option>
                <option value="last_month" {{ $period == 'last_month' ? 'selected' : '' }}>Bulan sebelumnya</option>
            </select>
        </form>
    </div>

    {{-- Ringkasan Temuan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6 blur-fade">
        <div class="kpi-card">
            <p class="kpi-card__label">Total Temuan</p>
            <p class="kpi-card__value" x-data="numberTicker({target: {{ $totalFindings }}})" x-init="start()" x-text="display">—</p>
            <span class="kpi-card__change" style="color:var(--color-text-secondary)">Untuk periode {{ $periodLabel }}</span>
        </div>

        <div class="kpi-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <p class="kpi-card__label" style="margin-bottom:0;">Prioritas Tinggi</p>
                <span class="badge" style="background:#111111; color:#FFFFFF; font-size:0.6875rem; padding:1px 6px;">Tinggi</span>
            </div>
            <p class="kpi-card__value" x-data="numberTicker({target: {{ $highPriority }}})" x-init="start()" x-text="display">—</p>
            <span class="kpi-card__change" style="color:var(--color-text-secondary)">Butuh perhatian segera</span>
        </div>

        <div class="kpi-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <p class="kpi-card__label" style="margin-bottom:0;">Prioritas Sedang</p>
                <span class="badge" style="background:#F5F5F5; color:#111111; border:1px solid var(--color-border); font-size:0.6875rem; padding:1px 6px;">Sedang</span>
            </div>
            <p class="kpi-card__value" x-data="numberTicker({target: {{ $mediumPriority }}})" x-init="start()" x-text="display">—</p>
            <span class="kpi-card__change" style="color:var(--color-text-secondary)">Perlu dievaluasi</span>
        </div>

        <div class="kpi-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <p class="kpi-card__label" style="margin-bottom:0;">Prioritas Rendah</p>
                <span class="badge" style="background:#FAFAFA; color:#737373; border:1px solid var(--color-border); font-size:0.6875rem; padding:1px 6px;">Rendah</span>
            </div>
            <p class="kpi-card__value" x-data="numberTicker({target: {{ $lowPriority }}})" x-init="start()" x-text="display">—</p>
            <span class="kpi-card__change" style="color:var(--color-text-secondary)">Observasi/Informasi</span>
        </div>
    </div>

    @if($totalFindings == 0)
        <div class="empty-state blur-fade" style="padding:64px 24px; text-align:center;">
            <svg class="empty-state__icon mx-auto" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:64px;height:64px; color:var(--color-disabled);">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
            </svg>
            <h2 class="empty-state__title" style="font-size:1.125rem; font-weight:600; margin-top:16px;">Tidak Ada Temuan Bisnis</h2>
            <p class="empty-state__desc" style="color:var(--color-text-secondary); margin-top:8px;">Berdasarkan evaluasi data pada periode ini, tidak ada kondisi operasional yang memerlukan intervensi khusus.</p>
        </div>
    @else
        {{-- Filter Client-side --}}
        <div class="mb-4 blur-fade flex items-center gap-2 overflow-x-auto no-scrollbar pb-1" style="-webkit-overflow-scrolling: touch; white-space: nowrap;">
            <button class="btn btn--primary btn--sm filter-btn active shrink-0" data-filter="all">Semua</button>
            <button class="btn btn--outline btn--sm filter-btn shrink-0" data-filter="priority-High">Prioritas Tinggi</button>
            <button class="btn btn--outline btn--sm filter-btn shrink-0" data-filter="entity-product">Produk & Stok</button>
            <button class="btn btn--outline btn--sm filter-btn shrink-0" data-filter="entity-customer">Pelanggan</button>
        </div>

        <div class="grid grid-cols-1 gap-4 blur-fade" id="findingsList">
            @foreach($findings as $f)
                @php
                    $priorityColor = match($f->priority) {
                        'High' => '#111111',
                        'Medium' => '#525252',
                        'Low' => '#A3A3A3',
                        default => '#A3A3A3',
                    };
                    $priorityTextColor = match($f->priority) {
                        'High' => '#FFFFFF',
                        'Medium' => '#FFFFFF',
                        'Low' => '#111111',
                        default => '#111111',
                    };
                    $url = $f->entity_type == 'product' ? route('products.index') : route('customers.index');
                @endphp
                <div class="card card--padded finding-item" data-priority="priority-{{ $f->priority }}" data-entity="entity-{{ $f->entity_type }}" style="display:flex; flex-direction:column; gap:16px;">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap;">
                        <div style="flex:1; min-width:220px;">
                            <div style="display:flex; align-items:center; gap:8px; margin-bottom:8px;">
                                <span style="background-color:{{ $priorityColor }}; color:{{ $priorityTextColor }}; font-size:0.75rem; font-weight:600; padding:2px 8px; border-radius:12px;">
                                    {{ $f->priority }} Priority
                                </span>
                                <span style="font-size:0.75rem; color:var(--color-text-secondary); text-transform:uppercase; letter-spacing:0.05em;">
                                    {{ $f->category }}
                                </span>
                            </div>
                            <h3 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary);">{{ $f->title }}</h3>
                            <p style="font-size:0.875rem; color:var(--color-text-secondary); margin-top:4px;">{{ $f->summary }}</p>
                        </div>
                        <div>
                            <a href="{{ $url }}" class="btn btn--outline btn--sm" style="white-space:nowrap;">Lihat {{ ucfirst($f->entity_type) }}</a>
                        </div>
                    </div>
                    
                    <div style="background-color:var(--color-bg-secondary); padding:16px; border-radius:var(--radius-md); display:grid; grid-template-columns:repeat(auto-fit, minmax(130px, 1fr)); gap:14px;">
                        <div>
                            <span style="font-size:0.75rem; color:var(--color-text-secondary); display:block; margin-bottom:2px;">Entitas Terkait</span>
                            <span style="font-size:0.875rem; font-weight:500; color:var(--color-text-primary);">{{ $f->entity_name }}</span>
                        </div>
                        <div>
                            <span style="font-size:0.75rem; color:var(--color-text-secondary); display:block; margin-bottom:2px;">Kondisi Aktual</span>
                            <span style="font-size:0.875rem; font-weight:500; color:var(--color-text-primary);">{{ $f->actual_value }}</span>
                        </div>
                        <div>
                            <span style="font-size:0.75rem; color:var(--color-text-secondary); display:block; margin-bottom:2px;">Ambang Batas (Threshold)</span>
                            <span style="font-size:0.875rem; font-weight:500; color:var(--color-text-primary);">{{ $f->threshold }}</span>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span style="font-size:0.75rem; color:var(--color-text-secondary); display:block; margin-bottom:2px;">Alasan Deteksi</span>
                            <span style="font-size:0.875rem; color:var(--color-text-primary);">{{ $f->reason }}</span>
                        </div>
                        <div style="grid-column: 1 / -1; margin-top:8px; padding-top:12px; border-top:1px dashed var(--color-border);">
                            <span style="font-size:0.75rem; color:var(--color-text-secondary); display:block; margin-bottom:4px;">Tindakan Awal Disarankan</span>
                            <span style="font-size:0.875rem; font-weight:500; color:var(--color-text-primary);">
                                <svg style="width:16px; height:16px; display:inline-block; vertical-align:text-bottom; margin-right:4px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                                {{ $f->action }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const buttons = document.querySelectorAll('.filter-btn');
                const items = document.querySelectorAll('.finding-item');

                buttons.forEach(btn => {
                    btn.addEventListener('click', () => {
                        // Update active state
                        buttons.forEach(b => {
                            b.classList.remove('btn--primary');
                            b.classList.add('btn--outline');
                        });
                        btn.classList.remove('btn--outline');
                        btn.classList.add('btn--primary');

                        const filter = btn.getAttribute('data-filter');

                        items.forEach(item => {
                            if (filter === 'all') {
                                item.style.display = 'flex';
                            } else if (item.getAttribute('data-priority') === filter || item.getAttribute('data-entity') === filter) {
                                item.style.display = 'flex';
                            } else {
                                item.style.display = 'none';
                            }
                        });
                    });
                });
            });
        </script>
    @endif
</x-app-layout>
