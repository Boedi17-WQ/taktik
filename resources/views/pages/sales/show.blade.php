<x-app-layout title="Detail Transaksi" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Transaksi', 'url' => route('sales.index')],
    ['label' => 'Detail']
]">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 blur-fade">
        <div class="md:col-span-2">
            <div class="card card--padded mb-6">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; padding-bottom:16px; border-bottom:1px solid var(--color-border);">
                    <div>
                        <h2 style="font-size:1.5rem; font-weight:700; color:var(--color-text-primary); margin-bottom:4px;">{{ $sale->invoice_number }}</h2>
                        <div style="font-size:0.875rem; color:var(--color-text-secondary);">Tanggal: {{ $sale->sale_date->format('d F Y') }}</div>
                    </div>
                    <div>
                        @if($sale->payment_status === 'Lunas')
                            <span class="badge" style="background-color:var(--color-bg-secondary); color:var(--color-text-primary); border:1px solid var(--color-text-primary); padding: 6px 12px; font-size:0.875rem;">
                                &#10003; Lunas
                            </span>
                        @elseif($sale->payment_status === 'Pending')
                            <span class="badge" style="background-color:var(--color-bg-secondary); color:var(--color-text-secondary); border:1px solid var(--color-text-secondary); padding: 6px 12px; font-size:0.875rem;">
                                ! Pending
                            </span>
                        @else
                            <span class="badge" style="background-color:var(--color-bg-secondary); color:var(--color-text-primary); border:1px solid var(--color-text-primary); padding: 6px 12px; font-size:0.875rem;">
                                &#10005; Dibatalkan
                            </span>
                        @endif
                    </div>
                </div>

                <div style="margin-bottom: 24px;">
                    <h3 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom:12px;">Item Produk</h3>
                    <div style="overflow-x:auto;">
                        <table style="width:100%; border-collapse: collapse; text-align: left;">
                            <thead>
                                <tr style="background-color: var(--color-bg-secondary); color: var(--color-text-dark); font-size: 0.75rem; text-transform: uppercase;">
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Produk</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Harga</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600; text-align:center;">Qty</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600; text-align:right;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sale->saleDetails as $detail)
                                    <tr style="border-bottom: 1px solid var(--color-border);">
                                        <td style="padding: 12px 16px; font-size: 0.875rem; color:var(--color-text-primary); font-weight:500;">{{ $detail->product->name }}</td>
                                        <td style="padding: 12px 16px; font-size: 0.875rem; color:var(--color-text-secondary);">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                        <td style="padding: 12px 16px; font-size: 0.875rem; color:var(--color-text-primary); text-align:center;">{{ $detail->quantity }}</td>
                                        <td style="padding: 12px 16px; font-size: 0.875rem; color:var(--color-text-primary); text-align:right;">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="md:col-span-1">
            <div class="card card--padded mb-6">
                <h3 style="font-size:0.875rem; font-weight:600; color:var(--color-text-secondary); text-transform:uppercase; margin-bottom:12px;">Informasi Pelanggan</h3>
                <div style="font-weight:600; color:var(--color-text-primary); font-size:1.125rem; margin-bottom:4px;">{{ $sale->customer->name }}</div>
                @if($sale->customer->phone)
                    <div style="font-size:0.875rem; color:var(--color-text-secondary); margin-bottom:4px;">{{ $sale->customer->phone }}</div>
                @endif
                @if($sale->customer->email)
                    <div style="font-size:0.875rem; color:var(--color-text-secondary);">{{ $sale->customer->email }}</div>
                @endif
            </div>

            <div class="card card--padded">
                <h3 style="font-size:0.875rem; font-weight:600; color:var(--color-text-secondary); text-transform:uppercase; margin-bottom:12px;">Ringkasan Pembayaran</h3>
                <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:0.875rem;">
                    <span style="color:var(--color-text-secondary);">Subtotal</span>
                    <span style="color:var(--color-text-primary); font-weight:500;">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:16px; font-size:0.875rem;">
                    <span style="color:var(--color-text-secondary);">Diskon</span>
                    <span style="color:var(--color-text-primary); font-weight:500;">- Rp {{ number_format($sale->discount, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; padding-top:16px; border-top:1px solid var(--color-border); margin-bottom:8px;">
                    <span style="font-weight:600; color:var(--color-text-primary);">Total Akhir</span>
                    <span style="font-weight:700; font-size:1.25rem; color:var(--color-text-primary);">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                </div>
                
                <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid var(--color-border); font-size:0.75rem; color:var(--color-text-secondary);">
                    Kasir: {{ $sale->user->name }}
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
