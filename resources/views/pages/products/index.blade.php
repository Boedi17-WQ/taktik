<x-app-layout title="Produk" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Produk']
]">

    {{-- Verification Notice Banner --}}
    @if(isset($needsVerificationCount) && $needsVerificationCount > 0)
        <div class="card card--padded mb-6 blur-fade" style="background-color:#F9FAFB; border:1px solid #D1D5DB; border-radius:var(--radius-md); padding:14px 18px;">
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
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
            <div>
                <h2 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary);">Daftar Produk Toko</h2>
                <p style="font-size:0.8125rem; color:var(--color-text-secondary); margin-top:2px;">
                    Kelola data katalog sembako, stok, harga, dan status ketersediaan barang.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full sm:w-auto">
                <form action="{{ route('products.index') }}" method="GET" class="flex w-full sm:w-auto">
                    <input type="hidden" name="status" value="{{ $status ?? 'active' }}">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-input flex-1 sm:w-60" placeholder="Cari nama produk..." style="height:36px; border-radius:4px 0 0 4px; font-size:0.8125rem;">
                    <button type="submit" class="btn btn--secondary" style="height:36px; border-radius:0 4px 4px 0; border-left:0; padding:0 14px; font-size:0.8125rem;">Cari</button>
                </form>
                <a href="{{ route('products.create') }}" class="btn btn--primary btn--sm justify-center w-full sm:w-auto" style="height:36px; white-space:nowrap;">
                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Produk
                </a>
            </div>
        </div>

        {{-- Filter Tabs (Aktif vs Diarsipkan) --}}
        <div class="flex items-center gap-2 border-b border-[var(--color-border)] mb-4 pb-2 overflow-x-auto no-scrollbar" style="-webkit-overflow-scrolling: touch; white-space: nowrap;">
            <a href="{{ route('products.index', ['status' => 'active', 'search' => request('search')]) }}" 
               class="px-3.5 py-1.5 text-xs font-semibold rounded shrink-0 transition-colors {{ ($status ?? 'active') === 'active' ? 'bg-[#111111] text-white' : 'text-[var(--color-text-secondary)] hover:text-[var(--color-text-primary)] hover:bg-[var(--color-bg-secondary)]' }}">
                Katalog Aktif ({{ $activeCount ?? 0 }})
            </a>
            <a href="{{ route('products.index', ['status' => 'archived', 'search' => request('search')]) }}" 
               class="px-3.5 py-1.5 text-xs font-semibold rounded shrink-0 transition-colors {{ ($status ?? 'active') === 'archived' ? 'bg-[#111111] text-white' : 'text-[var(--color-text-secondary)] hover:text-[var(--color-text-primary)] hover:bg-[var(--color-bg-secondary)]' }}">
                Diarsipkan / Historis ({{ $archivedCount ?? 0 }})
            </a>
            <a href="{{ route('products.index', ['status' => 'all', 'search' => request('search')]) }}" 
               class="px-3.5 py-1.5 text-xs font-semibold rounded shrink-0 transition-colors {{ ($status ?? 'active') === 'all' ? 'bg-[#111111] text-white' : 'text-[var(--color-text-secondary)] hover:text-[var(--color-text-primary)] hover:bg-[var(--color-bg-secondary)]' }}">
                Semua ({{ ($activeCount ?? 0) + ($archivedCount ?? 0) }})
            </a>
        </div>

        @if($products->count() > 0)
            {{-- Desktop Table View (>= 640px) --}}
            <div class="hidden sm:block">
                <table style="width:100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: #FAFAFA; border-bottom: 1px solid var(--color-border); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary);">
                            <th style="padding: 12px 16px; font-weight:600; width:40%;">Produk & Kategori</th>
                            <th style="padding: 12px 16px; font-weight:600; width:22%;">Harga Jual</th>
                            <th style="padding: 12px 16px; font-weight:600; width:22%;">Stok & Status</th>
                            <th style="padding: 12px 16px; font-weight:600; text-align:right; width:16%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr style="border-bottom: 1px solid #F3F4F6; background-color: #FFFFFF;" class="hover:bg-neutral-50/70 transition-colors">
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="font-weight: 600; color: var(--color-text-primary); font-size: 0.875rem; line-height: 1.35;">
                                        {{ $product->name }}
                                    </div>
                                    <div style="display:flex; align-items:center; gap:6px; margin-top:3px; font-size:0.75rem; color:var(--color-text-secondary); flex-wrap:wrap;">
                                        <span>{{ $product->category ? $product->category->name : 'Tanpa Kategori' }}</span>
                                        @if($product->verification_status === 'PERLU_VERIFIKASI')
                                            <span style="color:#D4D4D8;">&bull;</span>
                                            <span style="display:inline-flex; align-items:center; gap:3px; padding:1px 6px; border-radius:4px; font-size:0.6875rem; font-weight:500; background:#F4F4F5; color:#52525B; border:1px solid #E4E4E7;" title="Harga & stok merupakan estimasi awal sistem">
                                                Perlu Verifikasi
                                            </span>
                                        @endif
                                        @if(!$product->is_active)
                                            <span style="color:#D4D4D8;">&bull;</span>
                                            <span style="display:inline-flex; align-items:center; padding:1px 5px; border-radius:3px; font-size:0.625rem; font-weight:600; background:#111111; color:#FFFFFF;">
                                                Diarsipkan
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; white-space: nowrap;">
                                    <div style="color: var(--color-text-primary); font-weight: 600; font-size: 0.875rem;">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--color-text-secondary); margin-top: 2px;">
                                        Modal: Rp {{ number_format($product->cost_price ?? 0, 0, ',', '.') }}
                                        <span style="color:#D4D4D8; margin:0 2px;">&bull;</span>
                                        Margin {{ $product->profit_margin }}%
                                    </div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; white-space: nowrap;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <span style="font-size: 0.875rem; font-weight: 600; color: var(--color-text-primary);">
                                            {{ $product->stock }} <span style="font-size: 0.75rem; font-weight: 400; color: var(--color-text-secondary);">{{ $product->unit ?? 'Pcs' }}</span>
                                        </span>
                                        @if($product->status === 'LOW STOCK')
                                            <span style="display:inline-flex; align-items:center; gap:3px; padding:2px 7px; border-radius:12px; font-size:0.6875rem; font-weight:600; background:#18181B; color:#FFFFFF;">
                                                Menipis
                                            </span>
                                        @elseif($product->status === 'AVAILABLE')
                                            <span style="display:inline-flex; align-items:center; gap:3px; padding:2px 7px; border-radius:12px; font-size:0.6875rem; font-weight:500; background:#F4F4F5; color:#71717A;">
                                                Tersedia
                                            </span>
                                        @else
                                            <span style="display:inline-flex; align-items:center; gap:3px; padding:2px 7px; border-radius:12px; font-size:0.6875rem; font-weight:500; background:#FAFAFA; color:#A1A1AA; border:1px dashed #D4D4D8;">
                                                Habis
                                            </span>
                                        @endif
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 2px;">
                                        Min: {{ $product->minimum_stock }} {{ $product->unit ?? 'Pcs' }}
                                        @if($product->units->count() > 0)
                                            <span style="color:#D4D4D8; margin:0 2px;">&bull;</span>
                                            <span style="color:var(--color-text-secondary);" title="Konversi Grosir">{{ $product->stock_breakdown }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; text-align: right; white-space: nowrap;">
                                    <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 4px;">
                                        <a href="{{ route('products.show', $product) }}" class="btn btn--ghost btn--sm" style="height: 28px; padding: 0 8px; font-size: 0.75rem; color: var(--color-text-secondary);">Detail</a>
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn--ghost btn--sm" style="height: 28px; padding: 0 8px; font-size: 0.75rem; font-weight: 500; color: var(--color-text-primary);">Edit</a>
                                        <form id="delete-product-{{ $product->id }}" action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline-block; margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="openConfirmationModal('Hapus produk?', 'Apakah kamu yakin ingin menghapus produk {{ addslashes($product->name) }}? Jika memiliki transaksi historis, produk akan diarsipkan secara aman.', 'Ya, Hapus', 'delete-product-{{ $product->id }}', true)" class="btn btn--ghost btn--sm" style="height: 28px; padding: 0 8px; font-size: 0.75rem; color: var(--color-text-muted);" title="Hapus Produk">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card List (< 640px) --}}
            <div class="block sm:hidden divide-y divide-[var(--color-border)]">
                @foreach($products as $product)
                    <div class="py-3 flex flex-col gap-2">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="font-semibold text-sm text-[var(--color-text-primary)]">{{ $product->name }}</div>
                                <div class="flex items-center gap-1.5 text-xs text-[var(--color-text-secondary)] mt-0.5 flex-wrap">
                                    <span>{{ $product->category ? $product->category->name : 'Tanpa Kategori' }}</span>
                                    @if($product->verification_status === 'PERLU_VERIFIKASI')
                                        <span>&bull;</span>
                                        <span style="font-size:0.625rem; font-weight:500; background:#F4F4F5; color:#52525B; padding:1px 5px; border-radius:3px; border:1px solid #E4E4E7;">Perlu Verifikasi</span>
                                    @endif
                                    @if(!$product->is_active)
                                        <span>&bull;</span>
                                        <span class="badge" style="background-color:#111111; color:#FFFFFF; font-size:0.625rem; padding:1px 5px;">Diarsipkan</span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                @if($product->status === 'AVAILABLE')
                                    <span style="display:inline-flex; align-items:center; gap:3px; padding:2px 7px; border-radius:12px; font-size:0.6875rem; font-weight:500; background:#F4F4F5; color:#71717A;">
                                        Tersedia
                                    </span>
                                @elseif($product->status === 'LOW STOCK')
                                    <span style="display:inline-flex; align-items:center; gap:3px; padding:2px 7px; border-radius:12px; font-size:0.6875rem; font-weight:600; background:#18181B; color:#FFFFFF;">
                                        Menipis
                                    </span>
                                @else
                                    <span style="display:inline-flex; align-items:center; gap:3px; padding:2px 7px; border-radius:12px; font-size:0.6875rem; font-weight:500; background:#FAFAFA; color:#A1A1AA; border:1px dashed #D4D4D8;">
                                        Habis
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs py-1.5 px-2.5 rounded bg-[var(--color-bg-secondary)]">
                            <div>
                                <span class="font-semibold text-sm text-[var(--color-text-primary)]">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <div class="text-[var(--color-text-secondary)] text-[11px]">Modal: Rp {{ number_format($product->cost_price ?? 0, 0, ',', '.') }} &bull; Margin {{ $product->profit_margin }}%</div>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold text-sm text-[var(--color-text-primary)]">{{ $product->stock }} <span class="font-normal text-xs text-[var(--color-text-secondary)]">{{ $product->unit ?? 'Pcs' }}</span></div>
                                <div class="text-[10px] text-[var(--color-text-muted)]">Min: {{ $product->minimum_stock }}</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-1 pt-0.5">
                            <a href="{{ route('products.show', $product) }}" class="btn btn--ghost btn--sm" style="height: 28px; padding: 0 8px; font-size: 0.75rem; color: var(--color-text-secondary);">Detail</a>
                            <a href="{{ route('products.edit', $product) }}" class="btn btn--ghost btn--sm" style="height: 28px; padding: 0 8px; font-size: 0.75rem; font-weight: 500; color: var(--color-text-primary);">Edit</a>
                            <form id="delete-product-mobile-{{ $product->id }}" action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline-block; margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="openConfirmationModal('Hapus produk?', 'Apakah kamu yakin ingin menghapus produk {{ addslashes($product->name) }}? Jika memiliki transaksi historis, produk akan diarsipkan secara aman.', 'Ya, Hapus', 'delete-product-mobile-{{ $product->id }}', true)" class="btn btn--ghost btn--sm" style="height: 28px; padding: 0 8px; font-size: 0.75rem; color: var(--color-text-muted);">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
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
