<x-app-layout title="Detail Transaksi" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Transaksi', 'url' => route('sales.index')],
    ['label' => 'Detail']
]">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 blur-fade">
        <div class="md:col-span-2">
            <div class="card card--padded mb-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6 pb-4 border-b border-[var(--color-border)]">
                    <div>
                        <h2 style="font-size:1.5rem; font-weight:700; color:var(--color-text-primary); margin-bottom:4px;">{{ $sale->invoice_number }}</h2>
                        <div style="font-size:0.875rem; color:var(--color-text-secondary);">Tanggal: {{ $sale->sale_date->format('d F Y') }}</div>
                    </div>
                    <div class="w-full sm:w-auto">
                        <div class="flex flex-wrap gap-2 items-center">
                            <button type="button" onclick="printThermalReceipt()" class="btn btn--primary btn--sm flex-1 sm:flex-initial justify-center" style="display:inline-flex; align-items:center; gap:6px;">
                                <svg style="width:16px; height:16px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24-1.076-.672-2.03-1.272-2.829M12 3v13.5m0 0l-3-3m3 3l3-3m5.28 3.829c.24-1.076.672-2.03 1.272-2.829M3.75 19.5h16.5" />
                                </svg>
                                <span>Cetak Struk Thermal</span>
                            </button>

                            @if($sale->payment_status === 'Lunas')
                                <span class="badge" style="background-color:var(--color-bg-secondary); color:var(--color-text-primary); border:1px solid var(--color-text-primary); padding: 6px 12px; font-size:0.875rem; display:inline-flex; align-items:center; gap:5px;">
                                    <svg style="width:13px; height:13px;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    Lunas
                                </span>
                            @elseif($sale->payment_status === 'Pending')
                                <span class="badge" style="background-color:var(--color-bg-secondary); color:var(--color-text-secondary); border:1px solid var(--color-text-secondary); padding: 6px 12px; font-size:0.875rem; display:inline-flex; align-items:center; gap:5px;">
                                    <svg style="width:13px; height:13px;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008z" />
                                    </svg>
                                    Pending
                                </span>
                            @else
                                <span class="badge" style="background-color:var(--color-bg-secondary); color:var(--color-text-primary); border:1px solid var(--color-text-primary); padding: 6px 12px; font-size:0.875rem; display:inline-flex; align-items:center; gap:5px;">
                                    <svg style="width:13px; height:13px;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Dibatalkan
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 24px;">
                    <h3 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom:12px;">Item Produk</h3>
                    <div class="table-responsive">
                        <table style="width:100%; min-width:480px; border-collapse: collapse; text-align: left;">
                            <thead>
                                <tr style="background-color: var(--color-bg-secondary); color: var(--color-text-dark); font-size: 0.75rem; text-transform: uppercase;">
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Produk</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Harga Jual</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600; text-align:center;">Qty</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600; text-align:right;">Subtotal</th>
                                    <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600; text-align:right;">Laba Item</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sale->saleDetails as $detail)
                                    <tr style="border-bottom: 1px solid var(--color-border);">
                                        <td style="padding: 12px 16px; font-size: 0.875rem; color:var(--color-text-primary); font-weight:500;">
                                            {{ $detail->product->name }}
                                            @if($detail->conversion_factor > 1)
                                                <span class="badge" style="background:#111111; color:#FFFFFF; font-size:0.6875rem; margin-left:6px; padding:2px 6px;">
                                                    {{ $detail->unit_name }} (Isi {{ $detail->conversion_factor }} {{ $detail->product->unit ?? 'Pcs' }})
                                                </span>
                                            @elseif($detail->unit_name)
                                                <span style="font-size:0.75rem; color:var(--color-text-secondary); margin-left:4px;">
                                                    ({{ $detail->unit_name }})
                                                </span>
                                            @endif
                                        </td>
                                        <td style="padding: 12px 16px; font-size: 0.875rem; color:var(--color-text-secondary);">
                                            Rp {{ number_format($detail->price, 0, ',', '.') }}
                                            <span style="font-size:0.6875rem; color:var(--color-text-muted);">/{{ $detail->unit_name ?? 'Pcs' }}</span>
                                        </td>
                                        <td style="padding: 12px 16px; font-size: 0.875rem; color:var(--color-text-primary); text-align:center;">
                                            <strong>{{ $detail->quantity }}</strong> {{ $detail->unit_name ?? '' }}
                                            @if($detail->conversion_factor > 1)
                                                <div style="font-size:0.6875rem; color:var(--color-text-secondary);">
                                                    = {{ $detail->quantity * $detail->conversion_factor }} {{ $detail->product->unit ?? 'Pcs' }}
                                                </div>
                                            @endif
                                        </td>
                                        <td style="padding: 12px 16px; font-size: 0.875rem; color:var(--color-text-primary); text-align:right; font-weight:500;">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                        <td style="padding: 12px 16px; font-size: 0.8125rem; color:#059669; text-align:right;">+ Rp {{ number_format($detail->profit ?? 0, 0, ',', '.') }}</td>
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
                <div style="font-weight:600; color:var(--color-text-primary); font-size:1.125rem; margin-bottom:4px;">
                    {{ $sale->customer->name ?? 'Pelanggan Umum' }}
                </div>
                @if($sale->customer && $sale->customer->phone && $sale->customer->phone !== '-')
                    <div style="font-size:0.875rem; color:var(--color-text-secondary); margin-bottom:4px;">{{ $sale->customer->phone }}</div>
                @endif
                @if($sale->customer && $sale->customer->email)
                    <div style="font-size:0.875rem; color:var(--color-text-secondary);">{{ $sale->customer->email }}</div>
                @endif
                @if(!$sale->customer_id)
                    <span class="badge" style="background:#F3F4F6; color:#4B5563; font-size:0.6875rem; margin-top:4px;">Non-Member (Walk-in)</span>
                @endif
            </div>

            <div class="card card--padded">
                <h3 style="font-size:0.875rem; font-weight:600; color:var(--color-text-secondary); text-transform:uppercase; margin-bottom:12px;">Ringkasan Pembayaran</h3>
                <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:0.875rem;">
                    <span style="color:var(--color-text-secondary);">Subtotal</span>
                    <span style="color:var(--color-text-primary); font-weight:500;">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:0.875rem;">
                    <span style="color:var(--color-text-secondary);">Diskon</span>
                    <span style="color:var(--color-text-primary); font-weight:500;">- Rp {{ number_format($sale->discount, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; padding-top:12px; border-top:1px solid var(--color-border); margin-bottom:12px;">
                    <span style="font-weight:600; color:var(--color-text-primary);">Total Akhir</span>
                    <span style="font-weight:700; font-size:1.25rem; color:var(--color-text-primary);">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                </div>

                <div style="padding: 10px 12px; background: var(--color-bg-secondary); border-radius: 6px; margin-bottom: 16px; font-size: 0.8125rem;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                        <span style="color:var(--color-text-secondary);">Metode:</span>
                        <span style="font-weight:600; color:var(--color-text-primary);">{{ $sale->payment_method ?? 'Tunai' }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                        <span style="color:var(--color-text-secondary);">Uang Diterima / Dibayar:</span>
                        <span style="font-weight:600;">Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</span>
                    </div>
                    @if($sale->payment_status === 'Pending')
                        <div style="display:flex; justify-content:space-between; color:var(--color-text-primary); font-weight:700; border-top:1px dashed var(--color-border); padding-top:4px; margin-top:4px;">
                            <span>Sisa Hutang Kasbon:</span>
                            <span>Rp {{ number_format($sale->remaining_debt, 0, ',', '.') }}</span>
                        </div>
                    @else
                        <div style="display:flex; justify-content:space-between; color:#10B981; font-weight:600;">
                            <span>Kembalian:</span>
                            <span>Rp {{ number_format($sale->change_amount ?? 0, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>

                @if($sale->payment_status === 'Pending')
                    <div style="margin-bottom: 16px;">
                        <a href="{{ route('debts.show', $sale) }}" class="btn btn--primary" style="width:100%; justify-content:center; padding:8px 12px; font-size:0.875rem;">
                            <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                            </svg>
                            Bayar / Cicil Kasbon Ini &rarr;
                        </a>
                    </div>
                @endif

                {{-- Estimasi Laba --}}
                <div style="display:flex; justify-content:space-between; padding-top:12px; border-top:1px solid var(--color-border); margin-bottom:16px; font-size:0.875rem;">
                    <span style="color:var(--color-text-secondary);">Estimasi Laba Kotor</span>
                    <span style="font-weight:600; color:#10B981;">Rp {{ number_format($sale->total_profit, 0, ',', '.') }}</span>
                </div>
                
                <div style="padding-top: 12px; border-top: 1px solid var(--color-border); font-size:0.75rem; color:var(--color-text-secondary); display:flex; justify-content:space-between;">
                    <span>Kasir: {{ $sale->user->name }}</span>
                    <a href="{{ route('sales.create') }}" class="btn btn--outline btn--sm" style="font-size:0.75rem;">+ Transaksi Baru</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Thermal Receipt Area (Hidden, used for printing) --}}
    <div id="thermal-receipt" style="display: none;">
        <div style="width: 280px; font-family: 'Courier New', Courier, monospace; font-size: 12px; line-height: 1.4; color: #000; padding: 10px;">
            <div style="text-align: center; margin-bottom: 10px;">
                <h2 style="font-size: 16px; font-weight: bold; margin: 0;">{{ \App\Models\Setting::get('store_name', 'TAKTIK TOKO SEMBAKO') }}</h2>
                <p style="margin: 2px 0; font-size: 11px;">{{ \App\Models\Setting::get('store_address', 'Jl. Raya Pasar Sembako No. 17') }}</p>
                <p style="margin: 2px 0; font-size: 11px;">Telp / WA: {{ \App\Models\Setting::get('store_phone', '0812-3456-7890') }}</p>
                <div style="border-bottom: 1px dashed #000; margin: 8px 0;"></div>
            </div>

            <div style="margin-bottom: 8px; font-size: 11px;">
                <div>No: {{ $sale->invoice_number }}</div>
                <div>Tgl: {{ $sale->sale_date->format('d/m/Y H:i') }}</div>
                <div>Kasir: {{ $sale->user->name }}</div>
                <div>Pelanggan: {{ $sale->customer->name ?? 'Pelanggan Umum' }}</div>
            </div>

            <div style="border-bottom: 1px dashed #000; margin: 6px 0;"></div>

            <div style="margin-bottom: 8px;">
                @foreach($sale->saleDetails as $detail)
                    <div style="margin-bottom: 4px;">
                        <div style="font-weight: bold;">
                            {{ $detail->product->name }}
                            @if($detail->conversion_factor > 1)
                                [{{ $detail->unit_name }}]
                            @endif
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>
                                {{ $detail->quantity }} {{ $detail->unit_name ?? 'Pcs' }}
                                @if($detail->conversion_factor > 1)
                                    ({{ $detail->quantity * $detail->conversion_factor }} {{ $detail->product->unit ?? 'Pcs' }})
                                @endif
                                x {{ number_format($detail->price, 0, ',', '.') }}
                            </span>
                            <span>{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="border-bottom: 1px dashed #000; margin: 6px 0;"></div>

            <div style="margin-bottom: 8px;">
                <div style="display: flex; justify-content: space-between;">
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($sale->discount > 0)
                    <div style="display: flex; justify-content: space-between;">
                        <span>Diskon:</span>
                        <span>- Rp {{ number_format($sale->discount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 13px; margin-top: 4px;">
                    <span>TOTAL:</span>
                    <span>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-top: 4px;">
                    <span>Bayar ({{ $sale->payment_method ?? 'Tunai' }}):</span>
                    <span>Rp {{ number_format($sale->paid_amount > 0 ? $sale->paid_amount : $sale->total_amount, 0, ',', '.') }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-weight: bold;">
                    <span>Kembalian:</span>
                    <span>Rp {{ number_format($sale->change_amount ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>

            <div style="border-bottom: 1px dashed #000; margin: 8px 0;"></div>

            <div style="text-align: center; font-size: 11px;">
                <p style="margin: 2px 0; font-size: 10px; white-space: pre-line;">{{ \App\Models\Setting::get('receipt_footer', "Terima Kasih Atas Kunjungan Anda!\nBarang yang sudah dibeli tidak dapat ditukar/dikembalikan.") }}</p>
            </div>
        </div>
    </div>

    <script>
        function printThermalReceipt() {
            const printContent = document.getElementById('thermal-receipt').innerHTML;
            const printWindow = window.open('', '', 'width=350,height=600');
            printWindow.document.write('<html><head><title>Struk Pembayaran - {{ $sale->invoice_number }}</title>');
            printWindow.document.write('<style>');
            printWindow.document.write('@page { size: auto; margin: 0; }');
            printWindow.document.write('body { margin: 10px; font-family: "Courier New", Courier, monospace; }');
            printWindow.document.write('</style>');
            printWindow.document.write('</head><body>');
            printWindow.document.write(printContent);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.focus();
            setTimeout(() => {
                printWindow.print();
                printWindow.close();
            }, 300);
        }
    </script>
</x-app-layout>
