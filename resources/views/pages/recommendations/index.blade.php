<x-app-layout title="Rekomendasi Strategi AI" :breadcrumbs="[
    ['label' => 'Analitik & AI', 'url' => '#'],
    ['label' => 'Rekomendasi AI']
]">

    {{-- Header & Action Controls --}}
    <div class="mb-6 blur-fade" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px;">
        <div>
            <h1 style="font-size:1.5rem; font-weight:700; color:var(--color-text-primary); margin-bottom:4px; display:flex; align-items:center; gap:8px;">
                <svg style="width:24px; height:24px; color:var(--color-text-primary);" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                </svg>
                Rekomendasi Strategi AI
            </h1>
            <p style="font-size:0.875rem; color:var(--color-text-secondary); max-width:650px;">
                Analisis strategis toko sembako yang disintesis oleh model AI berbasis data penjualan aktual, status stok, dan temuan Business Decision Engine.
            </p>
        </div>

        <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
            {{-- Period Filter --}}
            <form method="GET" action="{{ route('recommendations.index') }}" style="display:flex; align-items:center; gap:8px; background-color:var(--color-bg-secondary); padding:6px 12px; border-radius:var(--radius-md); border:1px solid var(--color-border);">
                <label for="period" style="font-size:0.75rem; color:var(--color-text-secondary); white-space:nowrap;">Periode:</label>
                <select name="period" id="period" class="form-input" style="padding:4px 8px; font-size:0.75rem; width:auto;" onchange="this.form.submit()">
                    <option value="today" {{ $period == 'today' ? 'selected' : '' }}>Hari ini</option>
                    <option value="7_days" {{ $period == '7_days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                    <option value="30_days" {{ $period == '30_days' ? 'selected' : '' }}>30 Hari Terakhir</option>
                    <option value="this_month" {{ $period == 'this_month' ? 'selected' : '' }}>Bulan ini</option>
                    <option value="last_month" {{ $period == 'last_month' ? 'selected' : '' }}>Bulan sebelumnya</option>
                </select>
            </form>

            {{-- Generate AI Button --}}
            <form method="POST" action="{{ route('recommendations.generate') }}" x-data="{ submitting: false }" @submit="submitting = true" style="margin:0;">
                @csrf
                <input type="hidden" name="period" value="{{ $period }}">
                <button type="submit" class="btn btn--primary" :disabled="submitting" style="display:flex; align-items:center; gap:8px;">
                    <template x-if="!submitting">
                        <span style="display:flex; align-items:center; gap:6px;">
                            <svg style="width:16px; height:16px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" />
                            </svg>
                            <span>{{ $recommendationData ? 'Generate Ulang AI' : 'Generate Rekomendasi AI' }}</span>
                        </span>
                    </template>
                    <template x-if="submitting">
                        <span style="display:flex; align-items:center; gap:6px;">
                            <svg class="animate-spin" style="width:16px; height:16px;" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Menghubungi AI Backend...</span>
                        </span>
                    </template>
                </button>
            </form>

            @if($recommendationData)
                <form method="POST" action="{{ route('recommendations.reset') }}" style="margin:0;">
                    @csrf
                    <input type="hidden" name="period" value="{{ $period }}">
                    <button type="submit" class="btn btn--outline" title="Reset hasil rekomendasi yang disimpan" style="padding:8px 12px;">
                        <svg style="width:14px; height:14px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Status Flash Messages --}}
    @if(session('ai_success'))
        <div class="alert alert--success mb-6 blur-fade" role="alert" style="background-color:var(--color-bg-secondary); border:1px solid var(--color-black); color:var(--color-text-primary);">
            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div style="font-size:0.875rem;">
                <strong style="display:block;">Berhasil</strong>
                {{ session('ai_success') }}
            </div>
        </div>
    @endif

    @if(session('ai_warning'))
        <div class="alert alert--warning mb-6 blur-fade" role="alert" style="background-color:var(--color-bg-secondary); border:1px solid var(--color-text-secondary); color:var(--color-text-primary);">
            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
            </svg>
            <div style="font-size:0.875rem;">
                <strong style="display:block;">Perhatian Konfigurasi AI</strong>
                {{ session('ai_warning') }}
            </div>
        </div>
    @endif

    @if(session('ai_error'))
        <div class="alert alert--error mb-6 blur-fade" role="alert" style="background-color:var(--color-bg-secondary); border:1px solid var(--color-black); color:var(--color-text-primary);">
            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <div style="font-size:0.875rem;">
                <strong style="display:block;">Gagal Menghubungi Model AI</strong>
                {{ session('ai_error') }}
            </div>
        </div>
    @endif

    @if(session('ai_info'))
        <div class="alert alert--info mb-6 blur-fade" role="alert" style="background-color:var(--color-bg-secondary); border:1px solid var(--color-border); color:var(--color-text-primary);">
            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
            </svg>
            <div style="font-size:0.875rem;">{{ session('ai_info') }}</div>
        </div>
    @endif

    {{-- AI Backend Setup Warning Box (If API key not configured) --}}
    @if(!$isConfigured)
        <div class="card card--padded mb-6 blur-fade" style="background-color:var(--color-bg-secondary); border:1px solid var(--color-border);">
            <div style="display:flex; align-items:flex-start; gap:16px;">
                <div style="background-color:var(--color-black); color:var(--color-white); width:36px; height:36px; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg style="width:20px; height:20px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                    </svg>
                </div>
                <div style="flex:1;">
                    <h3 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom:4px;">Integrasi AI Belum Dikonfigurasi di Backend</h3>
                    <p style="font-size:0.875rem; color:var(--color-text-secondary); line-height:1.5; margin-bottom:12px;">
                        Untuk menyusun rekomendasi menggunakan model kecerdasan buatan asli via backend Laravel, tambahkan kunci API resmi pada file <code>.env</code> aplikasi Anda:
                    </p>
                    <div style="background-color:var(--color-white); padding:12px 16px; border-radius:var(--radius-sm); border:1px solid var(--color-border); font-family:monospace; font-size:0.8125rem; color:var(--color-text-primary); margin-bottom:12px;">
                        <span style="color:var(--color-text-secondary);"># Opsi Google Gemini API (Disarankan)</span><br>
                        GEMINI_API_KEY=AIzaSy...<br><br>
                        <span style="color:var(--color-text-secondary);"># Atau OpenAI API</span><br>
                        TAKTIK_AI_PROVIDER=openai<br>
                        OPENAI_API_KEY=sk-...
                    </div>
                    <div style="display:flex; gap:16px; align-items:center; flex-wrap:wrap; font-size:0.75rem; color:var(--color-text-secondary);">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-neutral-800" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            Kunci API tersimpan privat di server backend
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-neutral-800" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            Tidak pernah diekspos ke klien browser
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-neutral-800" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            Hanya ringkasan data aktual yang diteruskan ke model
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- Connected Status Badge --}}
        <div class="mb-4 blur-fade" style="display:flex; justify-content:space-between; align-items:center; background-color:var(--color-bg-secondary); padding:8px 16px; border-radius:var(--radius-sm); border:1px solid var(--color-border); font-size:0.75rem;">
            <div style="display:flex; align-items:center; gap:8px;">
                <span style="display:inline-block; width:8px; height:8px; border-radius:50%; background-color:var(--color-black);"></span>
                <span style="font-weight:600; color:var(--color-text-primary);">AI Backend Ready</span>
                <span style="color:var(--color-text-secondary);">Provider: {{ $provider }} &bull; Model: {{ $model }}</span>
            </div>
            <div style="color:var(--color-text-secondary);">
                Panggilan aman via Laravel HTTP Client
            </div>
        </div>
    @endif

    {{-- SECTION 1: Ringkasan Kondisi Bisnis Aktual (Grounding Context) --}}
    <div class="mb-6 blur-fade">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <h2 style="font-size:0.875rem; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; color:var(--color-text-secondary);">
                Ringkasan Data Aktual (Periode {{ $periodLabel }})
            </h2>
            <span style="font-size:0.75rem; color:var(--color-text-secondary);">Hanya transaksi dengan status 'Lunas'</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            {{-- KPI 1: Omzet & Transaksi --}}
            <div class="kpi-card">
                <p class="kpi-card__label">Omzet Penjualan Lunas</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    Rp {{ number_format($context['sales_summary']['total_revenue'], 0, ',', '.') }}
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary);">
                    {{ $context['sales_summary']['total_transactions'] }} Transaksi ({{ $context['sales_summary']['total_units_sold'] }} Unit Terjual)
                </span>
            </div>

            {{-- KPI 2: Status Stok --}}
            <div class="kpi-card">
                <p class="kpi-card__label">Stok Kritis & Habis</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    {{ $context['inventory_status']['out_of_stock_count'] }} Habis / {{ $context['inventory_status']['low_stock_count'] }} Kritis
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-primary);">
                    Stok di bawah batas minimum sistem
                </span>
            </div>

            {{-- KPI 3: Aktivitas Katalog --}}
            <div class="kpi-card">
                <p class="kpi-card__label">Katalog Produk Terjual</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    {{ $context['products_performance']['products_sold_count'] }} / {{ $context['products_performance']['total_catalog_products'] }}
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary);">
                    {{ $context['products_performance']['products_zero_sales_count'] }} produk tanpa penjualan periode ini
                </span>
            </div>

            {{-- KPI 4: Temuan Phase 7 --}}
            <div class="kpi-card">
                <p class="kpi-card__label">Temuan Mesin Aturan (P7)</p>
                <p class="kpi-card__value" style="font-size:1.25rem;">
                    {{ count($context['phase7_findings']) }} Temuan
                </p>
                <span class="kpi-card__change" style="color:var(--color-text-secondary);">
                    <a href="{{ route('decisions.index', ['period' => $period]) }}" style="text-decoration:underline; color:var(--color-text-secondary);">
                        Lihat evaluasi deterministik &rarr;
                    </a>
                </span>
            </div>
        </div>
    </div>

    {{-- SECTION 2: Catatan Keterbatasan Data (Data Limitations Callout) --}}
    @if(!empty($context['data_limitations']))
        <div class="card card--padded mb-6 blur-fade" style="background-color:var(--color-bg-secondary); border:1px solid var(--color-border); padding:16px 20px;">
            <div style="display:flex; align-items:flex-start; gap:12px;">
                <svg style="width:20px; height:20px; color:var(--color-text-secondary); flex-shrink:0; margin-top:2px;" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <div style="flex:1;">
                    <h3 style="font-size:0.875rem; font-weight:600; color:var(--color-text-primary); margin-bottom:6px;">
                        Keterbatasan Data Periode (Faktual & Transparan)
                    </h3>
                    <ul style="margin:0; padding-left:18px; font-size:0.8125rem; color:var(--color-text-secondary); line-height:1.6;">
                        @foreach($context['data_limitations'] as $limit)
                            <li>{{ $limit }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- SECTION 3: Hasil Rekomendasi AI --}}
    @if(!$recommendationData)
        {{-- EMPTY STATE: Belum di-generate --}}
        <div class="empty-state blur-fade card card--padded" style="padding:64px 24px; text-align:center;">
            <div style="width:64px; height:64px; border-radius:50%; background-color:var(--color-bg-secondary); border:1px solid var(--color-border); display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                <svg style="width:32px; height:32px; color:var(--color-text-secondary);" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" />
                </svg>
            </div>
            <h2 class="empty-state__title" style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary);">
                Belum Ada Analisis Rekomendasi AI untuk Periode Ini
            </h2>
            <p class="empty-state__desc" style="color:var(--color-text-secondary); max-width:540px; margin:8px auto 24px; font-size:0.875rem;">
                Ringkasan data aktual telah disiapkan di atas. Klik tombol di bawah ini untuk mengirim ringkasan data ke model AI backend dan menyusun rekomendasi strategi bisnis toko sembako Anda.
            </p>
            <form method="POST" action="{{ route('recommendations.generate') }}" style="display:inline-block;">
                @csrf
                <input type="hidden" name="period" value="{{ $period }}">
                <button type="submit" class="btn btn--primary" style="display:inline-flex; align-items:center; gap:8px;">
                    <svg style="width:16px; height:16px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                    </svg>
                    <span>Mulai Analisis & Generate AI Sekarang</span>
                </button>
            </form>
        </div>
    @else
        {{-- HAS RECOMMENDATIONS: Tampilkan Hasil AI --}}
        <div class="mb-6 blur-fade">
            {{-- Summary Card (High Contrast Light Background) --}}
            <div class="card card--padded mb-6" style="background-color:#FFFFFF; border:1px solid var(--color-border); border-radius:var(--radius-lg); padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap; margin-bottom:14px;">
                    <div style="display:flex; align-items:flex-start; gap:12px;">
                        <div style="width:36px; height:36px; border-radius:8px; background-color:#F3F4F6; border:1px solid #E5E7EB; display:flex; align-items:center; justify-content:center; flex-shrink:0; color:#111827;">
                            <svg style="width:20px; height:20px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" />
                            </svg>
                        </div>
                        <div>
                            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:4px;">
                                <span style="font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; color:#4B5563;">
                                    Ringkasan Eksekutif AI
                                </span>
                                <span style="font-size:0.75rem; color:#111827; background-color:#F3F4F6; border:1px solid #E5E7EB; padding:2px 8px; border-radius:12px; font-weight:500;">
                                    {{ $recommendationData['provider'] }} &bull; {{ $recommendationData['model'] }}
                                </span>
                            </div>
                            <h2 style="font-size:1.25rem; font-weight:700; color:#111827; margin:0;">
                                Diagnosis Kondisi Toko Sembako
                            </h2>
                        </div>
                    </div>
                    <div style="font-size:0.75rem; color:#4B5563; background-color:#F9FAFB; border:1px solid #E5E7EB; padding:4px 10px; border-radius:6px; display:flex; align-items:center; gap:6px;">
                        <svg style="width:14px; height:14px; color:#4B5563;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Dibuat: <strong style="color:#111827;">{{ $recommendationData['generated_at'] }}</strong></span>
                    </div>
                </div>
                <div style="border-top:1px solid #F3F4F6; padding-top:14px; margin-top:4px;">
                    <p style="font-size:0.9375rem; line-height:1.65; color:#374151; margin:0; font-weight:450;">
                        {{ $recommendationData['summary'] }}
                    </p>
                </div>
            </div>

            {{-- Filter Tabs for Recommendations --}}
            <div class="mb-4 blur-fade flex items-center gap-2 overflow-x-auto no-scrollbar pb-1" style="-webkit-overflow-scrolling: touch; white-space: nowrap;">
                <button class="btn btn--primary btn--sm rec-filter-btn active shrink-0" data-filter="all">Semua Rekomendasi ({{ count($recommendationData['recommendations']) }})</button>
                <button class="btn btn--outline btn--sm rec-filter-btn shrink-0" data-filter="priority-Tinggi">Prioritas Tinggi</button>
                <button class="btn btn--outline btn--sm rec-filter-btn shrink-0" data-filter="category-stok">Stok & Pengadaan</button>
                <button class="btn btn--outline btn--sm rec-filter-btn shrink-0" data-filter="category-promosi">Promosi & Penjualan</button>
                <button class="btn btn--outline btn--sm rec-filter-btn shrink-0" data-filter="category-operasional">Operasional</button>
            </div>

            {{-- Recommendations Grid --}}
            <div class="grid grid-cols-1 gap-6 blur-fade" id="recommendationsList">
                @foreach($recommendationData['recommendations'] as $idx => $rec)
                    @php
                        $priorityBg = match($rec->priority) {
                            'Tinggi' => '#111111',
                            'Sedang' => '#525252',
                            'Rendah' => '#E5E5E5',
                            default => '#525252'
                        };
                        $priorityColor = match($rec->priority) {
                            'Tinggi', 'Sedang' => '#FFFFFF',
                            'Rendah' => '#111111',
                            default => '#FFFFFF'
                        };

                        $catSlug = strtolower(str_replace(['&', ' ', '/'], ['-', '-', '-'], $rec->category));
                    @endphp
                    <div class="card card--padded rec-item" data-priority="priority-{{ $rec->priority }}" data-category="{{ $catSlug }}" style="display:flex; flex-direction:column; gap:16px; border:1px solid var(--color-border); box-shadow:0 1px 3px rgba(0,0,0,0.05);">
                        {{-- Top Metadata --}}
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap;">
                            <div style="flex:1;">
                                <div style="display:flex; align-items:center; gap:8px; margin-bottom:8px;">
                                    <span style="background-color:{{ $priorityBg }}; color:{{ $priorityColor }}; font-size:0.75rem; font-weight:600; padding:2px 10px; border-radius:12px;">
                                        Prioritas {{ $rec->priority }}
                                    </span>
                                    <span style="font-size:0.75rem; color:var(--color-text-secondary); text-transform:uppercase; letter-spacing:0.05em; border:1px solid var(--color-border); padding:2px 8px; border-radius:12px;">
                                        {{ $rec->category }}
                                    </span>
                                </div>
                                <h3 style="font-size:1.125rem; font-weight:700; color:var(--color-text-primary); line-height:1.4;">
                                    {{ $rec->title }}
                                </h3>
                                <p style="font-size:0.875rem; color:var(--color-text-secondary); margin-top:6px; line-height:1.5;">
                                    {{ $rec->problem_or_opportunity }}
                                </p>
                            </div>
                        </div>

                        {{-- Evidence & Action Grid --}}
                        <div style="display:grid; grid-template-columns:1fr; gap:12px;">
                            {{-- Evidence Box --}}
                            <div style="background-color:var(--color-bg-secondary); border:1px solid var(--color-border); padding:12px 16px; border-radius:var(--radius-sm);">
                                <span style="font-size:0.75rem; font-weight:600; text-transform:uppercase; letter-spacing:0.05em; color:var(--color-text-secondary); display:flex; align-items:center; gap:6px; margin-bottom:4px;">
                                    <svg style="width:14px; height:14px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                    </svg>
                                    Bukti Data Faktual
                                </span>
                                <p style="font-size:0.875rem; color:var(--color-text-primary); margin:0; line-height:1.5;">
                                    {{ $rec->data_evidence }}
                                </p>
                            </div>

                            {{-- Suggested Action Box --}}
                            <div style="background-color:var(--color-bg-primary); border:1px solid var(--color-border); padding:12px 16px; border-radius:var(--radius-sm);">
                                <span style="font-size:0.75rem; font-weight:600; text-transform:uppercase; letter-spacing:0.05em; color:var(--color-text-primary); display:flex; align-items:center; gap:6px; margin-bottom:4px;">
                                    <svg style="width:14px; height:14px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                    Tindakan yang Disarankan
                                </span>
                                <p style="font-size:0.875rem; color:var(--color-text-primary); margin:0; line-height:1.5; font-weight:500;">
                                    {{ $rec->suggested_action }}
                                </p>
                            </div>

                            {{-- Risk / Limitation Note --}}
                            @if(!empty($rec->risk_or_limitation_note))
                                <div style="padding:8px 12px; font-size:0.75rem; color:var(--color-text-secondary); border-top:1px dashed var(--color-border); display:flex; align-items:center; gap:8px;">
                                    <svg style="width:14px; height:14px; flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                                    </svg>
                                    <span><strong>Catatan Verifikasi Pemilik Toko:</strong> {{ $rec->risk_or_limitation_note }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Client-side Filter Script --}}
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const buttons = document.querySelectorAll('.rec-filter-btn');
                const items = document.querySelectorAll('.rec-item');

                buttons.forEach(btn => {
                    btn.addEventListener('click', () => {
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
                            } else if (item.getAttribute('data-priority') === filter) {
                                item.style.display = 'flex';
                            } else if (item.getAttribute('data-category').includes(filter.replace('category-', ''))) {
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
