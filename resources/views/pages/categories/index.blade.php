<x-app-layout title="Kategori" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Kategori']
]">

    <div class="card card--padded blur-fade">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
            <h2 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary);">Daftar Kategori</h2>
            <a href="{{ route('categories.create') }}" class="btn btn--primary btn--sm w-full sm:w-auto justify-center">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Kategori
            </a>
        </div>

        @if($categories->count() > 0)
            <div class="table-responsive">
                <table style="width:100%; min-width:560px; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: var(--color-bg-secondary); color: var(--color-text-dark); font-size: 0.75rem; text-transform: uppercase;">
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">ID</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Kategori</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600;">Jumlah Produk</th>
                            <th style="padding: 12px 16px; border-bottom: 1px solid var(--color-border); font-weight:600; text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr style="border-bottom: 1px solid var(--color-border); background-color: var(--color-white);" class="hover:bg-[var(--color-bg-primary)]">
                                <td style="padding: 12px 16px; color: var(--color-text-secondary); font-size: 0.875rem;">#{{ $category->id }}</td>
                                <td style="padding: 12px 16px; font-weight: 500; color: var(--color-text-primary); font-size: 0.875rem;">{{ $category->name }}</td>
                                <td style="padding: 12px 16px; color: var(--color-text-secondary); font-size: 0.875rem;">{{ $category->products_count }} Produk</td>
                                <td style="padding: 12px 16px; text-align: right;">
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn--ghost btn--sm" style="padding: 4px 8px; font-size:0.75rem;">Edit</a>
                                    <form id="delete-category-{{ $category->id }}" action="{{ route('categories.destroy', $category) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="openConfirmationModal('Hapus kategori?', 'Apakah kamu yakin ingin menghapus kategori {{ addslashes($category->name) }}? Tindakan ini mungkin tidak dapat dibatalkan.', 'Ya, Hapus', 'delete-category-{{ $category->id }}', true)" class="btn btn--ghost btn--sm" style="padding: 4px 8px; font-size:0.75rem; color: #111111;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 16px;">
                {{ $categories->links() }}
            </div>
        @else
            <div class="empty-state" style="padding:56px 24px; text-align:center;">
                <svg class="empty-state__icon mx-auto" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:64px;height:64px; color:var(--color-disabled);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                </svg>
                <h2 class="empty-state__title" style="font-size:1.125rem; font-weight:600; margin-top:16px;">Belum ada kategori</h2>
                <p class="empty-state__desc" style="color:var(--color-text-secondary); margin-top:8px;">Tambahkan kategori pertama untuk mulai mengelola produk.</p>
                <a href="{{ route('categories.create') }}" class="btn btn--primary mt-4 inline-flex">
                    Tambah Kategori
                </a>
            </div>
        @endif
    </div>


</x-app-layout>
