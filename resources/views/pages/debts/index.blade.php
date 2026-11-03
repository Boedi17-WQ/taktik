<x-app-layout title="Buku Kasbon & Piutang" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Buku Kasbon']
]">

    {{-- Page Header --}}
    <x-page-header
        title="Buku Kasbon & Piutang Pelanggan"
        subtitle="Kelola pencatatan kasbon, sisa hutang belanja pelanggan, dan penerimaan pelunasan cicilan."
    >
        <x-slot:actions>
            <a href="{{ route('sales.create') }}" class="btn btn--outline btn--sm">
                + Kasir Penjualan Baru
            </a>
        </x-slot:actions>
    </x-page-header>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="card card--padded mb-6" style="background: var(--color-bg-secondary); border: 1px solid var(--color-border); padding: 14px 18px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <svg class="w-5 h-5 text-[var(--color-text-primary)] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span style="font-size: 0.875rem; color: var(--color-text-primary); font-weight: 500;">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="card card--padded mb-6" style="background: var(--color-bg-secondary); border: 1px solid var(--color-border); padding: 14px 18px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <svg class="w-5 h-5 text-[var(--color-surface-dark)] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <span style="font-size: 0.875rem; color: var(--color-surface-dark); font-weight: 500;">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- KPI Cards Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Total Piutang Belum Tertagih --}}
        <div class="kpi-card blur-fade anim-delay-1">
            <div class="kpi-card__header">
                <p class="kpi-card__label">Total Piutang Kasbon</p>
                <div class="kpi-card__icon">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="kpi-card__value">Rp {{ number_format((float) $summary['total_receivables'], 0, ',', '.') }}</p>
            <span class="kpi-card__change" style="color:var(--color-text-secondary);">Sisa belum tertagih</span>
        </div>

        {{-- Nota Kasbon Aktif --}}
        <div class="kpi-card blur-fade anim-delay-2">
            <div class="kpi-card__header">
                <p class="kpi-card__label">Nota Kasbon Aktif</p>
                <div class="kpi-card__icon">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </div>
            </div>
            <p class="kpi-card__value">{{ $summary['active_invoices_count'] }} <span style="font-size:0.875rem; font-weight:normal; color:var(--color-text-secondary);">Nota</span></p>
            <span class="kpi-card__change" style="color:var(--color-text-secondary);">Status Pending</span>
        </div>

        {{-- Pelanggan Berhutang --}}
        <div class="kpi-card blur-fade anim-delay-3">
            <div class="kpi-card__header">
                <p class="kpi-card__label">Pelanggan Berhutang</p>
                <div class="kpi-card__icon">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </div>
            </div>
            <p class="kpi-card__value">{{ $summary['debtors_count'] }} <span style="font-size:0.875rem; font-weight:normal; color:var(--color-text-secondary);">Orang</span></p>
            <span class="kpi-card__change" style="color:var(--color-text-secondary);">Memiliki tagihan aktif</span>
        </div>

        {{-- Kasbon Tertagih Bulan Ini --}}
        <div class="kpi-card blur-fade anim-delay-4">
            <div class="kpi-card__header">
                <p class="kpi-card__label">Tertagih Bulan Ini</p>
                <div class="kpi-card__icon">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="kpi-card__value">Rp {{ number_format((float) $summary['collected_this_month'], 0, ',', '.') }}</p>
            <span class="kpi-card__change" style="color:var(--color-text-secondary);">Total pelunasan cicilan</span>
        </div>
    </div>

    {{-- Main Content Tabs --}}
    <div x-data="{ activeTab: 'invoices', modalOpen: false, selectedSale: null, payAmount: 0, maxPay: 0, payMethod: 'Tunai', payNotes: '', payDate: '{{ date('Y-m-d') }}', submittingPayment: false }">
        
        {{-- Tab Switcher & Filter Bar --}}
        <div class="card card--padded mb-6 blur-fade">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                
                {{-- Tabs --}}
                <div class="flex items-center gap-2 border-b md:border-b-0 border-[var(--color-border)] pb-2 md:pb-0 w-full md:w-auto overflow-x-auto no-scrollbar" style="-webkit-overflow-scrolling: touch; white-space: nowrap;">
                    <button type="button" @click="activeTab = 'invoices'" :class="activeTab === 'invoices' ? 'btn btn--primary btn--sm' : 'btn btn--ghost btn--sm'" class="shrink-0 inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        <span>Daftar Nota Kasbon ({{ $invoices->total() }})</span>
                    </button>
                    <button type="button" @click="activeTab = 'debtors'" :class="activeTab === 'debtors' ? 'btn btn--primary btn--sm' : 'btn btn--ghost btn--sm'" class="shrink-0 inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                        <span>Rekap Per Pelanggan ({{ $debtorCustomers->count() }})</span>
                    </button>
                </div>

                {{-- Filter Form --}}
                <form action="{{ route('debts.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full md:w-auto" x-show="activeTab === 'invoices'">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-input flex-1 sm:w-48 min-w-[160px]" placeholder="Cari invoice / pelanggan..." style="height: 32px; font-size: 0.8125rem;">
                    
                    <select name="status" class="form-input flex-1 sm:flex-initial" style="height: 32px; font-size: 0.8125rem;" onchange="this.form.submit()">
                        <option value="Pending" {{ request('status', 'Pending') === 'Pending' ? 'selected' : '' }}>Hanya Belum Lunas</option>
                        <option value="Lunas" {{ request('status') === 'Lunas' ? 'selected' : '' }}>Sudah Dilunasi (Riwayat)</option>
                        <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>Semua Kasbon</option>
                    </select>

                    <button type="submit" class="btn btn--secondary btn--sm" style="height: 32px;">Filter</button>
                    @if(request()->hasAny(['search', 'status', 'customer_id']))
                        <a href="{{ route('debts.index') }}" class="btn btn--outline btn--sm" style="height: 32px;">Reset</a>
                    @endif
                </form>
            </div>
        </div>

        {{-- TAB 1: DAFTAR NOTA KASBON --}}
        <div x-show="activeTab === 'invoices'">
            <div class="card card--padded blur-fade">
                @if($invoices->count() > 0)
                    <div class="table-responsive">
                        <table style="width: 100%; min-width: 820px; border-collapse: collapse; text-align: left;">
                            <thead>
                                <tr style="background-color: var(--color-bg-secondary); color: var(--color-text-dark); font-size: 0.75rem; text-transform: uppercase;">
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600;">No. Invoice</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600;">Pelanggan</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600;">Tanggal Belanja</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600; text-align: right;">Total Belanja</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600; text-align: right;">Sudah Dibayar</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600; text-align: right;">Sisa Kasbon</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600; text-align: center;">Status</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600; text-align: right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoices as $sale)
                                    <tr style="border-bottom: 1px solid var(--color-border); background-color: var(--color-white);" class="hover:bg-[var(--color-bg-primary)]">
                                        <td style="padding: 12px 16px; font-weight: 600; font-size: 0.875rem;">
                                            <a href="{{ route('debts.show', $sale) }}" style="color: var(--color-text-primary); text-decoration: underline;">
                                                {{ $sale->invoice_number }}
                                            </a>
                                        </td>
                                        <td style="padding: 12px 16px; font-size: 0.875rem;">
                                            <div style="font-weight: 500; color: var(--color-text-primary);">
                                                {{ $sale->customer->name ?? 'Pelanggan Umum' }}
                                            </div>
                                            @if($sale->customer && $sale->customer->phone && $sale->customer->phone !== '-')
                                                <div style="font-size: 0.75rem; color: var(--color-text-secondary);">{{ $sale->customer->phone }}</div>
                                            @endif
                                        </td>
                                        <td style="padding: 12px 16px; color: var(--color-text-secondary); font-size: 0.875rem;">
                                            {{ $sale->sale_date->format('d M Y') }}
                                            <span style="font-size: 0.6875rem; color: var(--color-text-secondary); display: block;">{{ $sale->sale_date->diffForHumans() }}</span>
                                        </td>
                                        <td style="padding: 12px 16px; font-size: 0.875rem; text-align: right; color: var(--color-text-secondary);">
                                            Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}
                                        </td>
                                        <td style="padding: 12px 16px; font-size: 0.875rem; text-align: right; color: var(--color-text-secondary);">
                                            Rp {{ number_format((float) $sale->paid_amount, 0, ',', '.') }}
                                        </td>
                                        <td style="padding: 12px 16px; font-size: 0.9375rem; font-weight: 700; text-align: right; color: var(--color-text-primary);">
                                            Rp {{ number_format((float) $sale->remaining_debt, 0, ',', '.') }}
                                        </td>
                                        <td style="padding: 12px 16px; text-align: center;">
                                            @if($sale->payment_status === 'Pending')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-[var(--color-bg-secondary)] text-[var(--color-text-secondary)] border border-[var(--color-border)]">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                                    </svg>
                                                    <span>Belum Lunas</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-[var(--color-bg-secondary)] text-[var(--color-text-primary)] border border-[var(--color-text-primary)]">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                    </svg>
                                                    <span>Lunas</span>
                                                </span>
                                            @endif
                                        </td>
                                        <td style="padding: 12px 16px; text-align: right;">
                                            <div style="display: flex; gap: 6px; justify-content: flex-end;">
                                                @if($sale->payment_status === 'Pending')
                                                    <button type="button" @click="selectedSale = { id: {{ $sale->id }}, invoice: '{{ $sale->invoice_number }}', customer: '{{ addslashes($sale->customer->name ?? 'Pelanggan Umum') }}', remaining: {{ (int)$sale->remaining_debt }} }; maxPay = {{ (int)$sale->remaining_debt }}; payAmount = {{ (int)$sale->remaining_debt }}; modalOpen = true" class="btn btn--primary btn--sm" style="padding: 4px 10px; font-size: 0.75rem;">
                                                        Bayar / Cicil
                                                    </button>
                                                @endif
                                                <a href="{{ route('debts.show', $sale) }}" class="btn btn--outline btn--sm" style="padding: 4px 8px; font-size: 0.75rem;">
                                                    Rincian
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div style="margin-top: 16px;">
                        {{ $invoices->links() }}
                    </div>
                @else
                    <div class="empty-state" style="padding: 48px 24px; text-align: center;">
                        <svg class="empty-state__icon mx-auto" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 56px; height: 56px; color: var(--color-disabled);">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="empty-state__title" style="font-size: 1.125rem; font-weight: 600; margin-top: 16px;">Tidak ada kasbon yang cocok</h3>
                        <p class="empty-state__desc" style="color: var(--color-text-secondary); margin-top: 6px;">Semua kasbon dalam kategori ini sudah tertagih atau tidak ada data yang sesuai filter.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- TAB 2: REKAP PER PELANGGAN --}}
        <div x-show="activeTab === 'debtors'">
            <div class="card card--padded blur-fade">
                @if($debtorCustomers->count() > 0)
                    <div class="table-responsive">
                        <table style="width: 100%; min-width: 680px; border-collapse: collapse; text-align: left;">
                            <thead>
                                <tr style="background-color: var(--color-bg-secondary); color: var(--color-text-dark); font-size: 0.75rem; text-transform: uppercase;">
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600;">Nama Pelanggan</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600;">No. Telepon / Kontak</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600; text-align: center;">Jumlah Nota Kasbon</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600;">Kasbon Pertama</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600; text-align: right;">Total Sisa Hutang</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight: 600; text-align: right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($debtorCustomers as $debtor)
                                    <tr style="border-bottom: 1px solid var(--color-border); background-color: var(--color-white);" class="hover:bg-[var(--color-bg-primary)]">
                                        <td style="padding: 12px 16px; font-weight: 600; color: var(--color-text-primary); font-size: 0.875rem;">
                                            {{ $debtor['name'] }}
                                        </td>
                                        <td style="padding: 12px 16px; color: var(--color-text-secondary); font-size: 0.875rem;">
                                            {{ $debtor['phone'] }}
                                        </td>
                                        <td style="padding: 12px 16px; text-align: center; font-size: 0.875rem;">
                                            <span class="badge" style="background: var(--color-bg-secondary); color: var(--color-text-primary); font-weight: 600; padding: 2px 8px;">
                                                {{ $debtor['invoices_count'] }} Nota
                                            </span>
                                        </td>
                                        <td style="padding: 12px 16px; color: var(--color-text-secondary); font-size: 0.8125rem;">
                                            {{ $debtor['oldest_date'] ? \Carbon\Carbon::parse($debtor['oldest_date'])->format('d M Y') : '-' }}
                                        </td>
                                        <td style="padding: 12px 16px; font-size: 1rem; font-weight: 700; text-align: right; color: var(--color-text-primary);">
                                            Rp {{ number_format((float) $debtor['total_debt'], 0, ',', '.') }}
                                        </td>
                                        <td style="padding: 12px 16px; text-align: right;">
                                            @if($debtor['customer_id'])
                                                <a href="{{ route('debts.index', ['customer_id' => $debtor['customer_id']]) }}" class="btn btn--outline btn--sm" style="padding: 4px 10px; font-size: 0.75rem;">
                                                    Lihat Nota Pelanggan &rarr;
                                                </a>
                                            @else
                                                <a href="{{ route('debts.index', ['search' => 'Pelanggan Umum']) }}" class="btn btn--outline btn--sm" style="padding: 4px 10px; font-size: 0.75rem;">
                                                    Lihat Nota &rarr;
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state" style="padding: 48px 24px; text-align: center;">
                        <h3 class="empty-state__title" style="font-size: 1.125rem; font-weight: 600;">Tidak ada pelanggan yang memiliki kasbon aktif</h3>
                        <p class="empty-state__desc" style="color: var(--color-text-secondary); margin-top: 6px;">Seluruh transaksi telah lunas dibayar.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- QUICK PAYMENT MODAL --}}
        <div x-show="modalOpen" style="display: none; position: fixed; inset: 0; z-index: 50; overflow-y: auto;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div style="display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 16px; text-align: center;">
                <div x-show="modalOpen" @click="modalOpen = false" style="position: fixed; inset: 0; background-color: rgba(0, 0, 0, 0.5); transition: opacity 0.2s;" aria-hidden="true"></div>

                <div x-show="modalOpen" class="card card--padded" style="position: relative; width: 100%; max-width: 460px; text-align: left; background: var(--color-white); border-radius: 8px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); padding: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; border-bottom: 1px solid var(--color-border); padding-bottom: 12px;">
                        <div>
                            <h3 style="font-size: 1.125rem; font-weight: 700; color: var(--color-text-primary);" id="modal-title">Pelunasan / Cicilan Kasbon</h3>
                            <p style="font-size: 0.8125rem; color: var(--color-text-secondary);" x-text="selectedSale ? selectedSale.invoice + ' — ' + selectedSale.customer : ''"></p>
                        </div>
                        <button type="button" @click="modalOpen = false" class="text-[var(--color-text-secondary)] hover:text-[var(--color-text-primary)] p-1 transition-colors" aria-label="Tutup modal">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form :action="selectedSale ? '{{ url('/debts') }}/' + selectedSale.id + '/payments' : '#'" method="POST" @submit="submittingPayment = true">
                        @csrf

                        {{-- Total Info --}}
                        <div style="background: var(--color-bg-secondary); border-radius: 6px; padding: 12px; margin-bottom: 16px;">
                            <div style="font-size: 0.75rem; color: var(--color-text-secondary); text-transform: uppercase;">Sisa Hutang Kasbon</div>
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--color-text-primary);" x-text="'Rp ' + (selectedSale ? Number(selectedSale.remaining).toLocaleString('id-ID') : '0')"></div>
                        </div>

                        {{-- Nominal Input --}}
                        <div class="form-group mb-4">
                            <label for="modal_amount" class="form-label form-label--required">Nominal Pembayaran (Rp)</label>
                            <input type="number" id="modal_amount" name="amount" x-model.number="payAmount" min="1" :max="maxPay" step="1" class="form-input" style="font-size: 1.125rem; font-weight: 600;" required>
                            
                            {{-- Quick Pay Buttons --}}
                            <div style="display: flex; gap: 6px; margin-top: 6px; flex-wrap: wrap;">
                                <button type="button" @click="payAmount = maxPay" class="btn btn--outline btn--sm inline-flex items-center gap-1" style="font-size: 0.6875rem; padding: 2px 8px;">
                                    <svg class="w-3 h-3 text-[var(--color-text-primary)]" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    <span>Bayar Lunas (Pas)</span>
                                </button>
                                <template x-if="maxPay > 20000">
                                    <button type="button" @click="payAmount = 20000" class="btn btn--outline btn--sm" style="font-size: 0.6875rem; padding: 2px 8px;">20rb</button>
                                </template>
                                <template x-if="maxPay > 50000">
                                    <button type="button" @click="payAmount = 50000" class="btn btn--outline btn--sm" style="font-size: 0.6875rem; padding: 2px 8px;">50rb</button>
                                </template>
                                <template x-if="maxPay > 100000">
                                    <button type="button" @click="payAmount = 100000" class="btn btn--outline btn--sm" style="font-size: 0.6875rem; padding: 2px 8px;">100rb</button>
                                </template>
                            </div>
                        </div>

                        {{-- Tanggal & Metode --}}
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div class="form-group mb-0">
                                <label for="modal_payment_date" class="form-label form-label--required">Tanggal</label>
                                <input type="date" id="modal_payment_date" name="payment_date" x-model="payDate" class="form-input" required>
                            </div>
                            <div class="form-group mb-0">
                                <label for="modal_payment_method" class="form-label form-label--required">Metode</label>
                                <select id="modal_payment_method" name="payment_method" x-model="payMethod" class="form-input" required>
                                    <option value="Tunai">Tunai</option>
                                    <option value="Transfer">Transfer Bank</option>
                                    <option value="QRIS">QRIS</option>
                                </select>
                            </div>
                        </div>

                        {{-- Catatan --}}
                        <div class="form-group mb-4">
                            <label for="modal_notes" class="form-label">Catatan (Opsional)</label>
                            <input type="text" id="modal_notes" name="notes" x-model="payNotes" placeholder="Contoh: Cicilan ke-1, titip tetangga" class="form-input">
                        </div>

                        {{-- Buttons --}}
                        <div style="display: flex; gap: 8px; justify-content: flex-end; margin-top: 20px; border-top: 1px solid var(--color-border); padding-top: 14px;">
                            <button type="button" @click="modalOpen = false" class="btn btn--outline btn--sm">Batal</button>
                            <button type="submit" class="btn btn--primary btn--sm" :disabled="payAmount <= 0 || submittingPayment">
                                <span x-show="!submittingPayment">Simpan Pembayaran</span>
                                <span x-show="submittingPayment" class="inline-flex items-center gap-1.5" style="display: none;">
                                    <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                    Menyimpan...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

</x-app-layout>

