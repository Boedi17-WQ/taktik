<x-app-layout title="Detail Produk" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Produk', 'url' => route('products.index')],
    ['label' => 'Detail']
]">

    <div class="card card--padded blur-fade" style="max-width: 800px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom: 24px;">
            <div>
                <h2 style="font-size:1.5rem; font-weight:700; color:var(--color-text-primary); margin-bottom: 4px;">{{ $product->name }}</h2>
                <div style="font-size:0.875rem; color:var(--color-text-secondary);">Kategori: {{ $product->category->name }} &bull; ID: {{ $product->id }}</div>
            </div>
            <div>
                <a href="{{ route('products.edit', $product) }}" class="btn btn--secondary btn--sm">Edit Produk</a>
            </div>
        </div>

        @if(!$product->is_active)
            <div class="mb-6" style="padding:10px 14px; background-color:#111111; color:#FFFFFF; font-size:0.8125rem; border-radius:var(--radius-sm);">
                <strong>Produk Diarsipkan (Historis):</strong> Produk ini disimpan untuk integritas faktur transaksi lama dan tidak lagi ditawarkan pada penjualan baru.
            </div>
        @endif

        @if($product->verification_status === 'PERLU_VERIFIKASI')
            <div class="mb-6" style="padding:12px 16px; background-color:#F9FAFB; border:1px solid #D1D5DB; border-left:4px solid #111111; font-size:0.8125rem; color:#374151;">
                <strong>Perhatian:</strong> Harga jual (Rp {{ number_format($product->price, 0, ',', '.') }}) dan stok awal ({{ $product->stock }}) masih merupakan estimasi awal sistem. Harap verifikasi stok fisik toko Anda sebelum operasional.
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div style="padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-md);">
                <div style="font-size:0.75rem; color:var(--color-text-secondary); margin-bottom:4px; text-transform:uppercase;">Harga</div>
                <div style="font-size:1.25rem; font-weight:600; color:var(--color-text-primary);">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
            </div>
            <div style="padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-md);">
                <div style="font-size:0.75rem; color:var(--color-text-secondary); margin-bottom:4px; text-transform:uppercase;">Stok Tersedia</div>
                <div style="font-size:1.25rem; font-weight:600; color:var(--color-text-primary);">{{ $product->stock }}</div>
                <div style="font-size:0.75rem; color:var(--color-text-muted); margin-top:2px;">Minimum: {{ $product->minimum_stock }}</div>
            </div>
            <div style="padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-md);">
                <div style="font-size:0.75rem; color:var(--color-text-secondary); margin-bottom:4px; text-transform:uppercase;">Status Stok</div>
                <div style="margin-top: 4px;">
                    @if($product->status === 'AVAILABLE')
                        <span class="badge" style="background-color:var(--color-bg-secondary); color:var(--color-text-primary); border:1px solid var(--color-text-primary);">
                            &#10003; Tersedia
                        </span>
                    @elseif($product->status === 'LOW STOCK')
                        <span class="badge" style="background-color:var(--color-bg-secondary); color:var(--color-text-secondary); border:1px solid var(--color-text-secondary);">
                            ! Stok Menipis
                        </span>
                    @else
                        <span class="badge" style="background-color:#111111; color:#FFFFFF;">
                            &#10005; Habis
                        </span>
                    @endif
                </div>
            </div>
            <div style="padding: 16px; border: 1px solid var(--color-border); border-radius: var(--radius-md);">
                <div style="font-size:0.75rem; color:var(--color-text-secondary); margin-bottom:4px; text-transform:uppercase;">Verifikasi Data</div>
                <div style="margin-top: 4px;">
                    @if($product->verification_status === 'PERLU_VERIFIKASI')
                        <span class="badge" style="background-color:#F3F4F6; color:#111111; border:1px dashed #6B7280; font-size:0.75rem;">
                            Perlu Verifikasi
                        </span>
                    @else
                        <span class="badge" style="background-color:#FFFFFF; color:#111111; border:1px solid #111111; font-size:0.75rem;">
                            &#10003; Terverifikasi
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div>
            <h3 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom: 8px;">Deskripsi</h3>
            <p style="font-size:0.875rem; color:var(--color-text-secondary); line-height:1.6;">
                {{ $product->description ?: 'Tidak ada deskripsi.' }}
            </p>
        </div>
    </div>

</x-app-layout>
