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
                <h2 class="text-lg font-bold text-neutral-900 tracking-tight">Daftar Produk Toko</h2>
                <p class="text-xs text-neutral-500 mt-0.5">
                    Kelola data katalog sembako, stok, harga, dan status ketersediaan barang.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full sm:w-auto">
                <form action="{{ route('products.index') }}" method="GET" class="flex w-full sm:w-auto">
                    <input type="hidden" name="status" value="{{ $status ?? 'active' }}">
                    <div class="relative flex-1 sm:w-64">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="w-full h-9 pl-9 pr-3 text-xs bg-white rounded-l-lg border border-neutral-200 text-neutral-900 placeholder:text-neutral-400 focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition-all" 
                               placeholder="Cari nama produk...">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none text-neutral-400">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                        </div>
                    </div>
                    <button type="submit" class="h-9 px-4 text-xs font-medium rounded-r-lg bg-neutral-100 hover:bg-neutral-200 text-neutral-800 border border-l-0 border-neutral-200 transition-colors">
                        Cari
                    </button>
                </form>
                <a href="{{ route('products.create') }}" class="inline-flex items-center justify-center gap-1.5 h-9 px-4 text-xs font-semibold rounded-lg bg-black text-white hover:bg-neutral-800 transition-all shadow-xs w-full sm:w-auto shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Produk
                </a>
            </div>
        </div>

        {{-- Filter Tabs (Aktif vs Diarsipkan vs Semua) --}}
        <div class="flex items-center gap-2 border-b border-neutral-200 mb-5 pb-3 overflow-x-auto no-scrollbar">
            <a href="{{ route('products.index', ['status' => 'active', 'search' => request('search')]) }}" 
               class="px-3.5 py-1.5 text-xs font-medium rounded-lg shrink-0 transition-colors {{ ($status ?? 'active') === 'active' ? 'bg-black text-white font-semibold shadow-xs' : 'text-neutral-600 hover:text-neutral-900 hover:bg-neutral-100' }}">
                Katalog Aktif <span class="ml-1 opacity-75 font-normal">({{ $activeCount ?? 0 }})</span>
            </a>
            <a href="{{ route('products.index', ['status' => 'archived', 'search' => request('search')]) }}" 
               class="px-3.5 py-1.5 text-xs font-medium rounded-lg shrink-0 transition-colors {{ ($status ?? 'active') === 'archived' ? 'bg-black text-white font-semibold shadow-xs' : 'text-neutral-600 hover:text-neutral-900 hover:bg-neutral-100' }}">
                Diarsipkan / Historis <span class="ml-1 opacity-75 font-normal">({{ $archivedCount ?? 0 }})</span>
            </a>
            <a href="{{ route('products.index', ['status' => 'all', 'search' => request('search')]) }}" 
               class="px-3.5 py-1.5 text-xs font-medium rounded-lg shrink-0 transition-colors {{ ($status ?? 'active') === 'all' ? 'bg-black text-white font-semibold shadow-xs' : 'text-neutral-600 hover:text-neutral-900 hover:bg-neutral-100' }}">
                Semua <span class="ml-1 opacity-75 font-normal">({{ ($activeCount ?? 0) + ($archivedCount ?? 0) }})</span>
            </a>
        </div>

        @if($products->count() > 0)
            {{-- Desktop Table View (>= 640px) --}}
            <div class="hidden sm:block overflow-hidden rounded-xl border border-neutral-200">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-neutral-50/90 border-b border-neutral-200 text-[11px] font-semibold uppercase tracking-wider text-neutral-500">
                            <th class="py-3 px-4 w-[34%]">Produk &amp; Kategori</th>
                            <th class="py-3 px-4 w-[20%]">Harga Jual</th>
                            <th class="py-3 px-4 w-[16%]">Stok</th>
                            <th class="py-3 px-4 w-[14%]">Status</th>
                            <th class="py-3 px-4 w-[16%] text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100 bg-white text-sm">
                        @foreach($products as $product)
                            <tr class="hover:bg-neutral-50/70 transition-colors group">
                                {{-- Kolom 1: Produk & Kategori --}}
                                <td class="py-3.5 px-4 align-middle">
                                    <a href="{{ route('products.show', $product) }}" 
                                       class="font-semibold text-neutral-900 hover:text-black hover:underline capitalize text-[13.5px] leading-snug block">
                                        {{ $product->name }}
                                    </a>
                                    <div class="flex items-center gap-1.5 mt-1 text-xs text-neutral-500 flex-wrap">
                                        <span>{{ $product->category ? $product->category->name : 'Tanpa Kategori' }}</span>
                                        @if($product->verification_status === 'PERLU_VERIFIKASI')
                                            <span class="text-neutral-300">&bull;</span>
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-neutral-100 text-neutral-600 border border-neutral-200" title="Harga & stok merupakan estimasi awal sistem">
                                                Perlu Verifikasi
                                            </span>
                                        @endif
                                        @if(!$product->is_active)
                                            <span class="text-neutral-300">&bull;</span>
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-black text-white">
                                                Diarsipkan
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Kolom 2: Harga Jual & Modal --}}
                                <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                    <div class="font-bold text-neutral-900 text-sm tabular-nums">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </div>
                                    <div class="text-xs text-neutral-500 mt-0.5">
                                        Modal: Rp {{ number_format($product->cost_price ?? 0, 0, ',', '.') }}
                                        <span class="text-neutral-300 mx-1">&bull;</span>
                                        <span class="text-neutral-600 font-medium">Margin {{ $product->profit_margin }}%</span>
                                    </div>
                                </td>

                                {{-- Kolom 3: Stok & Minimum --}}
                                <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                    <div class="font-bold text-neutral-900 text-sm tabular-nums">
                                        {{ $product->stock }} <span class="font-normal text-xs text-neutral-500">{{ $product->unit ?? 'Pcs' }}</span>
                                    </div>
                                    <div class="text-xs text-neutral-400 mt-0.5">
                                        Min: {{ $product->minimum_stock }} {{ $product->unit ?? 'Pcs' }}
                                        @if($product->units->count() > 0)
                                            <span class="text-neutral-300 mx-1">&bull;</span>
                                            <span class="text-neutral-500" title="Konversi Satuan Grosir">{{ $product->stock_breakdown }}</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Kolom 4: Status Ketersediaan --}}
                                <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                    @if($product->status === 'LOW STOCK')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-neutral-900 text-white shadow-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                            Menipis
                                        </span>
                                    @elseif($product->status === 'AVAILABLE')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-neutral-100 text-neutral-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-neutral-400"></span>
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-neutral-50 text-neutral-400 border border-dashed border-neutral-300">
                                            <span class="w-1.5 h-1.5 rounded-full bg-neutral-300"></span>
                                            Habis
                                        </span>
                                    @endif
                                </td>

                                {{-- Kolom 5: Aksi --}}
                                <td class="py-3.5 px-4 align-middle text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('products.show', $product) }}" 
                                           class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-lg border border-neutral-200 text-neutral-700 bg-white hover:bg-neutral-50 hover:border-neutral-300 transition-colors shadow-2xs">
                                            Detail
                                        </a>
                                        <a href="{{ route('products.edit', $product) }}" 
                                           class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-lg bg-neutral-900 text-white hover:bg-black transition-colors shadow-2xs">
                                            Edit
                                        </a>
                                        <form id="delete-product-{{ $product->id }}" action="{{ route('products.destroy', $product) }}" method="POST" class="inline-block m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" 
                                                    onclick="openConfirmationModal('Hapus produk?', 'Apakah kamu yakin ingin menghapus produk {{ addslashes($product->name) }}? Jika memiliki transaksi historis, produk akan diarsipkan secara aman.', 'Ya, Hapus', 'delete-product-{{ $product->id }}', true)" 
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-lg text-neutral-400 hover:text-red-600 hover:bg-red-50 transition-colors" 
                                                    title="Hapus Produk">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card List (< 640px) --}}
            <div class="block sm:hidden divide-y divide-neutral-200">
                @foreach($products as $product)
                    <div class="py-3.5 flex flex-col gap-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <a href="{{ route('products.show', $product) }}" class="font-semibold text-sm text-neutral-900 capitalize block leading-snug">
                                    {{ $product->name }}
                                </a>
                                <div class="flex items-center gap-1.5 text-xs text-neutral-500 mt-1 flex-wrap">
                                    <span>{{ $product->category ? $product->category->name : 'Tanpa Kategori' }}</span>
                                    @if($product->verification_status === 'PERLU_VERIFIKASI')
                                        <span class="text-neutral-300">&bull;</span>
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-neutral-100 text-neutral-600 border border-neutral-200">Perlu Verifikasi</span>
                                    @endif
                                    @if(!$product->is_active)
                                        <span class="text-neutral-300">&bull;</span>
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-black text-white">Diarsipkan</span>
                                    @endif
                                </div>
                            </div>
                            <div class="shrink-0">
                                @if($product->status === 'LOW STOCK')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-neutral-900 text-white">
                                        <span class="w-1 h-1 rounded-full bg-white"></span>
                                        Menipis
                                    </span>
                                @elseif($product->status === 'AVAILABLE')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-neutral-100 text-neutral-700">
                                        <span class="w-1 h-1 rounded-full bg-neutral-400"></span>
                                        Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-neutral-50 text-neutral-400 border border-dashed border-neutral-300">
                                        Habis
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs py-2 px-3 rounded-lg bg-neutral-50 border border-neutral-100">
                            <div>
                                <span class="font-bold text-sm text-neutral-900 tabular-nums">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <div class="text-neutral-500 text-[11px] mt-0.5">Modal: Rp {{ number_format($product->cost_price ?? 0, 0, ',', '.') }} &bull; Margin {{ $product->profit_margin }}%</div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-sm text-neutral-900 tabular-nums">{{ $product->stock }} <span class="font-normal text-xs text-neutral-500">{{ $product->unit ?? 'Pcs' }}</span></div>
                                <div class="text-[11px] text-neutral-400 mt-0.5">Min: {{ $product->minimum_stock }}</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-1.5 pt-1">
                            <a href="{{ route('products.show', $product) }}" class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-lg border border-neutral-200 text-neutral-700 bg-white hover:bg-neutral-50 transition-colors">Detail</a>
                            <a href="{{ route('products.edit', $product) }}" class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-lg bg-neutral-900 text-white hover:bg-black transition-colors">Edit</a>
                            <form id="delete-product-mobile-{{ $product->id }}" action="{{ route('products.destroy', $product) }}" method="POST" class="inline-block m-0">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="openConfirmationModal('Hapus produk?', 'Apakah kamu yakin ingin menghapus produk {{ addslashes($product->name) }}? Jika memiliki transaksi historis, produk akan diarsipkan secara aman.', 'Ya, Hapus', 'delete-product-mobile-{{ $product->id }}', true)" class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-lg text-neutral-400 hover:text-red-600 transition-colors">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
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
