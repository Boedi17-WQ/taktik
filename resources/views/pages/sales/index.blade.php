<x-app-layout title="Transaksi" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Transaksi']
]">

    <div class="card card--padded blur-fade">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <h2 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary);">Daftar Transaksi</h2>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full sm:w-auto">
                <form action="{{ route('sales.index') }}" method="GET" class="flex w-full sm:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-input flex-1 sm:w-60" placeholder="Cari invoice, pelanggan..." style="height:36px; border-radius:4px 0 0 4px; font-size:0.8125rem;">
                    <button type="submit" class="btn btn--secondary" style="height:36px; border-radius:0 4px 4px 0; border-left:0; padding:0 14px; font-size:0.8125rem;">Cari</button>
                </form>
                <a href="{{ route('sales.create') }}" class="btn btn--primary btn--sm justify-center w-full sm:w-auto" style="height:36px; white-space:nowrap;">
                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Buat Transaksi
                </a>
            </div>
        </div>

        @if($sales->count() > 0)
            <div class="table-responsive">
                <table style="width:100%; min-width:680px; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: #F9FAFB; border-bottom: 1px solid var(--color-border); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #4B5563;">
                            <th style="padding: 12px 16px; font-weight:600;">Invoice</th>
                            <th style="padding: 12px 16px; font-weight:600;">Pelanggan</th>
                            <th style="padding: 12px 16px; font-weight:600;">Tanggal</th>
                            <th style="padding: 12px 16px; font-weight:600;">Total Belanja</th>
                            <th style="padding: 12px 16px; font-weight:600;">Status Pembayaran</th>
                            <th style="padding: 12px 16px; font-weight:600; text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sales as $sale)
                            <tr style="border-bottom: 1px solid #F3F4F6; background-color: #FFFFFF;" class="hover:bg-neutral-50/70 transition-colors">
                                <td style="padding: 14px 16px; vertical-align: middle; font-weight: 600; color: var(--color-text-primary); font-size: 0.875rem;">
                                    {{ $sale->invoice_number }}
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; color: var(--color-text-secondary); font-size: 0.875rem;">
                                    {{ $sale->customer->name }}
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; color: var(--color-text-secondary); font-size: 0.8125rem;">
                                    {{ $sale->sale_date->format('d M Y') }}
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; font-weight: 600; color: var(--color-text-primary); font-size: 0.875rem;">
                                    Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; white-space: nowrap;">
                                    @if($sale->payment_status === 'Lunas')
                                        <span style="display:inline-flex; align-items:center; gap:5px; padding:3px 9px; border-radius:12px; font-size:0.75rem; font-weight:500; background:#F4F4F5; color:#18181B; border:1px solid #E4E4E7;">
                                            <svg style="width:11px; height:11px; color:#18181B;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                            Lunas
                                        </span>
                                    @elseif($sale->payment_status === 'Pending')
                                        <span style="display:inline-flex; align-items:center; gap:5px; padding:3px 9px; border-radius:12px; font-size:0.75rem; font-weight:600; background:#18181B; color:#FFFFFF;">
                                            <svg style="width:11px; height:11px; color:#FFFFFF;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008z" />
                                            </svg>
                                            Pending Kasbon
                                        </span>
                                    @else
                                        <span style="display:inline-flex; align-items:center; gap:5px; padding:3px 9px; border-radius:12px; font-size:0.75rem; font-weight:500; background:#FFFFFF; color:#71717A; border:1px dashed #A1A1AA;">
                                            <svg style="width:11px; height:11px; color:#71717A;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Dibatalkan
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; text-align: right; white-space: nowrap;">
                                    <a href="{{ route('sales.show', $sale) }}" class="btn btn--secondary btn--sm" style="height: 28px; padding: 0 10px; font-size: 0.75rem; border-radius: 4px;">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 16px;">
                {{ $sales->links() }}
            </div>
        @else
            <div class="empty-state" style="padding:56px 24px; text-align:center;">
                <svg class="empty-state__icon mx-auto" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:64px;height:64px; color:var(--color-disabled);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                </svg>
                <h2 class="empty-state__title" style="font-size:1.125rem; font-weight:600; margin-top:16px;">Belum ada transaksi</h2>
                <p class="empty-state__desc" style="color:var(--color-text-secondary); margin-top:8px;">Transaksi penjualan yang berhasil dibuat akan muncul di sini.</p>
                <a href="{{ route('sales.create') }}" class="btn btn--primary mt-4 inline-flex">
                    Buat Transaksi
                </a>
            </div>
        @endif
    </div>

</x-app-layout>
