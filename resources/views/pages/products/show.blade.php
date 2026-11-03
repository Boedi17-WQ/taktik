<x-app-layout title="Detail Produk" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Produk', 'url' => route('products.index')],
    ['label' => 'Detail']
]">

    <div class="card card--padded blur-fade" style="max-width: 900px;">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h2 style="font-size:1.5rem; font-weight:700; color:var(--color-text-primary); margin-bottom: 4px;">{{ $product->name }}</h2>
                <div style="font-size:0.875rem; color:var(--color-text-secondary);">
                    Kategori: <strong>{{ $product->category->name }}</strong> &bull; Satuan Dasar: <strong>{{ $product->unit ?? 'Pcs' }}</strong> &bull; ID: {{ $product->id }}
                </div>
            </div>
            <div class="w-full sm:w-auto">
                <a href="{{ route('products.edit', $product) }}" class="btn btn--secondary btn--sm w-full sm:w-auto justify-center">Edit Produk & Kemasan</a>
            </div>
        </div>

        @if(!$product->is_active)
            <div class="mb-6" style="padding:10px 14px; background-color:#111111; color:#FFFFFF; font-size:0.8125rem; border-radius:var(--radius-sm);">
                <strong>Produk Diarsipkan (Historis):</strong> Produk ini disimpan untuk integritas faktur transaksi lama dan tidak lagi ditawarkan pada penjualan baru.
            </div>
        @endif

        @if($product->verification_status === 'PERLU_VERIFIKASI')
            <div class="mb-6" style="padding:12px 16px; background-color:#F9FAFB; border:1px solid #D1D5DB; border-radius:var(--radius-md); font-size:0.8125rem; color:#374151;">
                <strong>Perhatian:</strong> Harga jual (Rp {{ number_format($product->price, 0, ',', '.') }}) dan stok awal ({{ $product->stock }} {{ $product->unit ?? 'Pcs' }}) masih merupakan estimasi awal sistem. Harap verifikasi stok fisik toko Anda sebelum operasional.
            </div>
        @endif

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-8">
            <div style="padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-md);">
                <div style="font-size:0.75rem; color:var(--color-text-secondary); margin-bottom:4px; text-transform:uppercase;">Modal Eceran (HPP)</div>
                <div style="font-size:1.125rem; font-weight:600; color:var(--color-text-secondary);">Rp {{ number_format($product->cost_price ?? 0, 0, ',', '.') }}</div>
                <div style="font-size:0.6875rem; color:#059669; font-weight:600; margin-top:2px;">Margin {{ $product->profit_margin }}%</div>
            </div>
            <div style="padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-md);">
                <div style="font-size:0.75rem; color:var(--color-text-secondary); margin-bottom:4px; text-transform:uppercase;">Harga Jual Eceran</div>
                <div style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary);">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                <div style="font-size:0.6875rem; color:var(--color-text-secondary); margin-top:2px;">per {{ $product->unit ?? 'Pcs' }}</div>
            </div>
            <div style="padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-md);">
                <div style="font-size:0.75rem; color:var(--color-text-secondary); margin-bottom:4px; text-transform:uppercase;">Stok Tersedia</div>
                <div style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary);">{{ $product->stock }} {{ $product->unit ?? 'Pcs' }}</div>
                <div style="font-size:0.6875rem; color:var(--color-text-secondary); margin-top:2px;">Batas Min: {{ $product->minimum_stock }}</div>
            </div>
            <div style="padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-md);">
                <div style="font-size:0.75rem; color:var(--color-text-secondary); margin-bottom:4px; text-transform:uppercase;">Status Stok</div>
                <div style="margin-top: 4px;">
                    @if($product->status === 'AVAILABLE')
                        <span class="badge" style="background-color:var(--color-bg-secondary); color:var(--color-text-primary); border:1px solid var(--color-text-primary); display:inline-flex; align-items:center; gap:4px;">
                            <svg style="width:11px; height:11px;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            Tersedia
                        </span>
                    @elseif($product->status === 'LOW STOCK')
                        <span class="badge" style="background-color:var(--color-bg-secondary); color:var(--color-text-secondary); border:1px solid var(--color-text-secondary); display:inline-flex; align-items:center; gap:4px;">
                            <svg style="width:11px; height:11px;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008z" />
                            </svg>
                            Stok Menipis
                        </span>
                    @else
                        <span class="badge" style="background-color:#111111; color:#FFFFFF; display:inline-flex; align-items:center; gap:4px;">
                            <svg style="width:11px; height:11px;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Habis
                        </span>
                    @endif
                </div>
            </div>
            <div style="padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-md);">
                <div style="font-size:0.75rem; color:var(--color-text-secondary); margin-bottom:4px; text-transform:uppercase;">Verifikasi Data</div>
                <div style="margin-top: 4px;">
                    @if($product->verification_status === 'PERLU_VERIFIKASI')
                        <span class="badge" style="background-color:#F3F4F6; color:#111111; border:1px dashed #6B7280; font-size:0.75rem; display:inline-flex; align-items:center; gap:4px;">
                            <svg style="width:11px; height:11px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                            Perlu Verifikasi
                        </span>
                    @else
                        <span class="badge" style="background-color:#FFFFFF; color:#111111; border:1px solid #111111; font-size:0.75rem; display:inline-flex; align-items:center; gap:4px;">
                            <svg style="width:11px; height:11px;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            Terverifikasi
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Rincian Konversi Kemasan (Multi-Satuan) --}}
        <div class="mb-8" style="border:1px solid var(--color-border); border-radius:var(--radius-md); padding:16px;">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-3">
                <h3 class="inline-flex items-center gap-2" style="font-size:1rem; font-weight:600; color:var(--color-text-primary);">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                    Multi-Satuan & Kemasan Grosir
                </h3>
                <span style="font-size:0.8125rem; color:var(--color-text-secondary);">
                    Konversi Stok: <strong>{{ $product->stock_breakdown }}</strong>
                </span>
            </div>

            @if($product->units->count() > 0)
                <div class="table-responsive">
                    <table style="width:100%; min-width:760px; border-collapse:collapse; text-align:left; font-size:0.875rem;">
                        <thead>
                            <tr style="background:var(--color-bg-secondary); border-bottom:1px solid var(--color-border); font-size:0.75rem; text-transform:uppercase;">
                                <th style="padding:10px 12px; font-weight:600;">Satuan Kemasan</th>
                                <th style="padding:10px 12px; font-weight:600;">Isi / Konversi</th>
                                <th style="padding:10px 12px; font-weight:600;">Modal Kemasan (HPP)</th>
                                <th style="padding:10px 12px; font-weight:600;">Harga Jual Grosir</th>
                                <th style="padding:10px 12px; font-weight:600;">Margin Laba</th>
                                <th style="padding:10px 12px; font-weight:600;">Hemat Pembeli</th>
                                <th style="padding:10px 12px; font-weight:600; text-align:right;">Kapasitas Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom:1px solid var(--color-border); background:#FFFFFF;">
                                <td style="padding:10px 12px; font-weight:600;">
                                    {{ $product->unit ?? 'Pcs' }} <span class="badge" style="background:#F3F4F6; color:#111111; font-size:0.6875rem;">Satuan Dasar</span>
                                </td>
                                <td style="padding:10px 12px; color:var(--color-text-secondary);">1 {{ $product->unit ?? 'Pcs' }}</td>
                                <td style="padding:10px 12px; color:var(--color-text-secondary);">Rp {{ number_format($product->cost_price ?? 0, 0, ',', '.') }}</td>
                                <td style="padding:10px 12px; font-weight:600; color:var(--color-text-primary);">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td style="padding:10px 12px; color:#059669; font-weight:600;">{{ $product->profit_margin }}%</td>
                                <td style="padding:10px 12px; color:var(--color-text-secondary);">-</td>
                                <td style="padding:10px 12px; font-weight:600; text-align:right;">{{ $product->stock }} {{ $product->unit ?? 'Pcs' }}</td>
                            </tr>
                            @foreach($product->units as $unit)
                                @php
                                    $maxWholesale = intdiv($product->stock, $unit->conversion_factor);
                                    $savings = ($product->price * $unit->conversion_factor) - $unit->price;
                                @endphp
                                <tr style="border-bottom:1px solid var(--color-border); background:#FFFFFF;">
                                    <td style="padding:10px 12px; font-weight:600; color:var(--color-text-primary);">
                                        {{ $unit->unit_name }}
                                    </td>
                                    <td style="padding:10px 12px; color:var(--color-text-secondary);">
                                        1 {{ $unit->unit_name }} = <strong>{{ $unit->conversion_factor }}</strong> {{ $product->unit ?? 'Pcs' }}
                                    </td>
                                    <td style="padding:10px 12px; color:var(--color-text-secondary);">
                                        Rp {{ number_format($unit->cost_price ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td style="padding:10px 12px; font-weight:600; color:var(--color-text-primary);">
                                        Rp {{ number_format($unit->price, 0, ',', '.') }}
                                    </td>
                                    <td style="padding:10px 12px; color:#059669; font-weight:600;">
                                        {{ $unit->profit_margin }}%
                                    </td>
                                    <td style="padding:10px 12px;">
                                        @if($savings > 0)
                                            <span style="font-size:0.75rem; color:#059669; font-weight:600;">
                                                Hemat Rp {{ number_format($savings, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span style="font-size:0.75rem; color:var(--color-text-secondary);">-</span>
                                        @endif
                                    </td>
                                    <td style="padding:10px 12px; font-weight:600; text-align:right;">
                                        {{ $maxWholesale }} {{ $unit->unit_name }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div style="padding:16px; text-align:center; font-size:0.8125rem; color:var(--color-text-secondary); background:var(--color-bg-secondary); border-radius:4px;">
                    Produk ini saat ini hanya dijual dalam satuan dasar ({{ $product->unit ?? 'Pcs' }}).
                    <a href="{{ route('products.edit', $product) }}" style="text-decoration:underline; font-weight:600; color:var(--color-text-primary); margin-left:4px;">
                        Tambahkan kemasan grosir (Dus / Renceng / Karton) di menu edit &rarr;
                    </a>
                </div>
            @endif
        </div>

        <div>
            <h3 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom: 8px;">Deskripsi</h3>
            <p style="font-size:0.875rem; color:var(--color-text-secondary); line-height:1.6;">
                {{ $product->description ?: 'Tidak ada deskripsi.' }}
            </p>
        </div>
    </div>

</x-app-layout>