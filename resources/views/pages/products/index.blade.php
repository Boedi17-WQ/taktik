<x-app-layout title="Produk" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Produk']
]">

    {{-- Verification Notice Banner --}}
    @if(isset($needsVerificationCount) && $needsVerificationCount > 0)
        <div class="card card--padded mb-6 blur-fade" style="background-color:#F9FAFB; border:1px solid #D1D5DB; border-left:4px solid #111111; padding:14px 18px;">
            <div style="display:flex; align-items:flex-start; gap:12px;">
                <svg style="width:20px; height:20px; color:#111111; flex-shrink:0; margin-top:2px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <div style="flex:1;">
                    <div style="font-weight:700; font-size:0.875rem; color:#111111; margin-bottom:2px;">
                        Peringatan: {{ $needsVerificationCount }} Produk Memerlukan Verifikasi Data
                    </div>
                    <div style="font-size:0.8125rem; color:#4B5563; line-height:1.5;">
                        Katalog produk di bawah menggunakan <strong>harga jual estimasi</strong> dan <strong>stok awal estimasi</strong> (bukan hasil stock opname fisik). Harap lakukan verifikasi stok fisik dan penyesuaian harga pasar toko Anda melalui tombol <strong>Edit</strong> sebelum operasional toko berjalan.
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card card--padded blur-fade">
        {{-- Header & Search --}}
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 16px; flex-wrap:wrap; gap:16px;">
            <div>
                <h2 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary);">Daftar Produk Toko</h2>
                <p style="font-size:0.8125rem; color:var(--color-text-secondary); margin-top:2px;">
                    Kelola data katalog sembako, stok, harga, dan status ketersediaan barang.
                </p>
            </div>
            <div style="display:flex; gap:12px;">
                <form action="{{ route('products.index') }}" method="GET" style="display:flex;">
                    <input type="hidden" name="status" value="{{ $status ?? 'active' }}">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="Cari nama produk..." style="width:220px; height:32px; border-radius:4px 0 0 4px; font-size:0.8125rem;">
                    <button type="submit" class="btn btn--secondary" style="height:32px; border-radius:0 4px 4px 0; border-left:0; padding:0 12px; font-size:0.8125rem;">Cari</button>
                </form>
                <a href="{{ route('products.create') }}" class="btn btn--primary btn--sm" style="height:32px;">
                    + Tambah Produk
                </a>
            </div>
        </div>

        {{-- Filter Tabs (Aktif vs Diarsipkan) --}}
        <div style="display:flex; gap:8px; border-bottom:1px solid var(--color-border); margin-bottom:16px; padding-bottom:8px;">
            <a href="{{ route('products.index', ['status' => 'active', 'search' => request('search')]) }}" 
               style="padding:6px 14px; font-size:0.8125rem; font-weight:600; text-decoration:none; border-radius:4px; {{ ($status ?? 'active') === 'active' ? 'background-color:#111111; color:#FFFFFF;' : 'background-color:transparent; color:var(--color-text-secondary);' }}">
                Katalog Aktif ({{ $activeCount ?? 0 }})
            </a>
            <a href="{{ route('products.index', ['status' => 'archived', 'search' => request('search')]) }}" 
               style="padding:6px 14px; font-size:0.8125rem; font-weight:600; text-decoration:none; border-radius:4px; {{ ($status ?? 'active') === 'archived' ? 'background-color:#111111; color:#FFFFFF;' : 'background-color:transparent; color:var(--color-text-secondary);' }}">
                Diarsipkan / Historis ({{ $archivedCount ?? 0 }})
            </a>
            <a href="{{ route('products.index', ['status' => 'all', 'search' => request('search')]) }}" 
               style="padding:6px 14px; font-size:0.8125rem; font-weight:600; text-decoration:none; border-radius:4px; {{ ($status ?? 'active') === 'all' ? 'background-color:#111111; color:#FFFFFF;' : 'background-color:transparent; color:var(--color-text-secondary);' }}">
                Semua ({{ ($activeCount ?? 0) + ($archivedCount ?? 0) }})
            </a>
        </div>

        @if($products->count() > 0)
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: var(--color-bg-secondary); color: var(--color-text-dark); font-size: 0.75rem; text-transform: uppercase;">
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Produk</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Kategori</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Harga Jual</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Stok</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Status Stok</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Verifikasi</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600; text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr style="border-bottom: 1px solid var(--color-border); background-color: var(--color-white);" class="hover:bg-[var(--color-bg-primary)]">
                                <td style="padding: 12px 16px;">
                                    <div style="font-weight: 600; color: var(--color-text-primary); font-size: 0.875rem;">{{ $product->name }}</div>
                                    <div style="display:flex; align-items:center; gap:6px; margin-top:2px;">
                                        <span style="color: var(--color-text-muted); font-size: 0.75rem;">ID: {{ $product->id }}</span>
                                        @if(!$product->is_active)
                                            <span class="badge" style="background-color:#111111; color:#FFFFFF; font-size:0.625rem; padding:1px 5px;">
                                                Diarsipkan
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td style="padding: 12px 16px; color: var(--color-text-secondary); font-size: 0.875rem;">
                                    {{ $product->category ? $product->category->name : 'Tanpa Kategori' }}
                                </td>
                                <td style="padding: 12px 16px; color: var(--color-text-primary); font-size: 0.875rem; font-weight:500;">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>
                                <td style="padding: 12px 16px; color: var(--color-text-secondary); font-size: 0.875rem;">
                                    <strong>{{ $product->stock }}</strong>
                                    <span style="font-size:0.75rem; color:var(--color-text-muted);"> (Min: {{ $product->minimum_stock }})</span>
                                </td>
                                <td style="padding: 12px 16px;">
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
                                </td>
                                <td style="padding: 12px 16px;">
                                    @if($product->verification_status === 'PERLU_VERIFIKASI')
                                        <span class="badge" title="Harga & stok merupakan estimasi awal sistem" style="background-color:#F3F4F6; color:#111111; border:1px dashed #6B7280; font-size:0.6875rem;">
                                            Perlu Verifikasi
                                        </span>
                                    @else
                                        <span class="badge" style="background-color:#FFFFFF; color:#111111; border:1px solid #111111; font-size:0.6875rem;">
                                            Terverifikasi
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 12px 16px; text-align: right; white-space:nowrap;">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn--ghost btn--sm" style="padding: 4px 8px; font-size:0.75rem;">Detail</a>
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn--ghost btn--sm" style="padding: 4px 8px; font-size:0.75rem;">Edit</a>
                                    <form id="delete-product-{{ $product->id }}" action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="openConfirmationModal('Hapus produk?', 'Apakah kamu yakin ingin menghapus produk {{ addslashes($product->name) }}? Jika memiliki transaksi historis, produk akan diarsipkan secara aman.', 'Ya, Hapus', 'delete-product-{{ $product->id }}', true)" class="btn btn--ghost btn--sm" style="padding: 4px 8px; font-size:0.75rem; color: #111111;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 16px;">
                {{ $products->links() }}
            </div>
        @else
            <div class="empty-state" style="padding:56px 24px; text-align:center;">
                <svg class="empty-state__icon mx-auto" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:64px;height:64px; color:var(--color-disabled);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                </svg>
                <h2 class="empty-state__title" style="font-size:1.125rem; font-weight:600; margin-top:16px;">Belum ada produk</h2>
                <p class="empty-state__desc" style="color:var(--color-text-secondary); margin-top:8px;">Tambahkan produk pertama untuk mulai mengelola katalog.</p>
                <a href="{{ route('products.create') }}" class="btn btn--primary mt-4 inline-flex">
                    Tambah Produk
                </a>
            </div>
        @endif
    </div>


</x-app-layout>
