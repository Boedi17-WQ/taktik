<x-app-layout title="Transaksi" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Transaksi']
]">

    <div class="card card--padded blur-fade">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 24px;">
            <h2 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary);">Daftar Transaksi</h2>
            <div style="display:flex; gap:12px;">
                <form action="{{ route('sales.index') }}" method="GET" style="display:flex;">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="Cari invoice, pelanggan..." style="width:200px; height:32px; border-radius:4px 0 0 4px; font-size:0.8125rem;">
                    <button type="submit" class="btn btn--secondary" style="height:32px; border-radius:0 4px 4px 0; border-left:0; padding:0 12px; font-size:0.8125rem;">Cari</button>
                </form>
                <a href="{{ route('sales.create') }}" class="btn btn--primary btn--sm" style="height:32px;">
                    Buat Transaksi
                </a>
            </div>
        </div>

        @if($sales->count() > 0)
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: var(--color-bg-secondary); color: var(--color-text-dark); font-size: 0.75rem; text-transform: uppercase;">
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Invoice</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Pelanggan</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Tanggal</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Total</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Status</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600; text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sales as $sale)
                            <tr style="border-bottom: 1px solid var(--color-border); background-color: var(--color-white);" class="hover:bg-[var(--color-bg-primary)]">
                                <td style="padding: 12px 16px; font-weight: 500; color: var(--color-text-primary); font-size: 0.875rem;">{{ $sale->invoice_number }}</td>
                                <td style="padding: 12px 16px; color: var(--color-text-secondary); font-size: 0.875rem;">{{ $sale->customer->name }}</td>
                                <td style="padding: 12px 16px; color: var(--color-text-secondary); font-size: 0.875rem;">{{ $sale->sale_date->format('d M Y') }}</td>
                                <td style="padding: 12px 16px; color: var(--color-text-primary); font-size: 0.875rem;">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                                <td style="padding: 12px 16px;">
                                    @if($sale->payment_status === 'Lunas')
                                        <span class="badge" style="background-color:var(--color-bg-secondary); color:var(--color-text-primary); border:1px solid var(--color-text-primary);">
                                            &#10003; Lunas
                                        </span>
                                    @elseif($sale->payment_status === 'Pending')
                                        <span class="badge" style="background-color:var(--color-bg-secondary); color:var(--color-text-secondary); border:1px solid var(--color-text-secondary);">
                                            ! Pending
                                        </span>
                                    @else
                                        <span class="badge" style="background-color:var(--color-bg-secondary); color:var(--color-text-primary); border:1px solid var(--color-text-primary);">
                                            &#10005; Dibatalkan
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 12px 16px; text-align: right;">
                                    <a href="{{ route('sales.show', $sale) }}" class="btn btn--ghost btn--sm" style="padding: 4px 8px; font-size:0.75rem;">Detail</a>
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
