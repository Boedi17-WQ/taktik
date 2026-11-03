<x-app-layout title="Pelanggan" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Pelanggan']
]">

    <div class="card card--padded blur-fade">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <h2 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary);">Daftar Pelanggan</h2>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full sm:w-auto">
                <form action="{{ route('customers.index') }}" method="GET" class="flex w-full sm:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-input flex-1 sm:w-60" placeholder="Cari nama, telp, email..." style="height:36px; border-radius:4px 0 0 4px; font-size:0.8125rem;">
                    <button type="submit" class="btn btn--secondary" style="height:36px; border-radius:0 4px 4px 0; border-left:0; padding:0 14px; font-size:0.8125rem;">Cari</button>
                </form>
                <a href="{{ route('customers.create') }}" class="btn btn--primary btn--sm justify-center w-full sm:w-auto" style="height:36px; white-space:nowrap;">
                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Pelanggan
                </a>
            </div>
        </div>

        @if($customers->count() > 0)
            <div class="table-responsive">
                <table style="width:100%; min-width:680px; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: #F9FAFB; border-bottom: 1px solid var(--color-border); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #4B5563;">
                            <th style="padding: 12px 16px; font-weight:600;">Pelanggan</th>
                            <th style="padding: 12px 16px; font-weight:600;">No. Telepon</th>
                            <th style="padding: 12px 16px; font-weight:600;">Email</th>
                            <th style="padding: 12px 16px; font-weight:600;">Tanggal Terdaftar</th>
                            <th style="padding: 12px 16px; font-weight:600; text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                            <tr style="border-bottom: 1px solid #F3F4F6; background-color: #FFFFFF;" class="hover:bg-neutral-50/70 transition-colors">
                                <td style="padding: 14px 16px; vertical-align: middle;">
                                    <div style="font-weight: 600; color: var(--color-text-primary); font-size: 0.875rem;">{{ $customer->name }}</div>
                                    <div style="color: var(--color-text-muted); font-size: 0.75rem; margin-top: 1px;">ID: #{{ $customer->id }}</div>
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; color: var(--color-text-secondary); font-size: 0.875rem; font-family: monospace;">
                                    {{ $customer->phone ?: '—' }}
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; color: var(--color-text-secondary); font-size: 0.8125rem;">
                                    {{ $customer->email ?: '—' }}
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; color: var(--color-text-secondary); font-size: 0.8125rem;">
                                    {{ $customer->registered_at->format('d M Y') }}
                                </td>
                                <td style="padding: 14px 16px; vertical-align: middle; text-align: right; white-space: nowrap;">
                                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                                        <a href="{{ route('customers.show', $customer) }}" class="btn btn--secondary btn--sm" style="height: 28px; padding: 0 10px; font-size: 0.75rem; border-radius: 4px;">Profil</a>
                                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn--secondary btn--sm" style="height: 28px; padding: 0 10px; font-size: 0.75rem; border-radius: 4px;">Edit</a>
                                        <form id="delete-customer-{{ $customer->id }}" action="{{ route('customers.destroy', $customer) }}" method="POST" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="openConfirmationModal('Hapus pelanggan?', 'Apakah kamu yakin ingin menghapus pelanggan {{ addslashes($customer->name) }}? Tindakan ini mungkin tidak dapat dibatalkan.', 'Ya, Hapus', 'delete-customer-{{ $customer->id }}', true)" class="btn btn--outline btn--sm" style="height: 28px; padding: 0 8px; font-size: 0.75rem; border-radius: 4px; color: #737373;">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 16px;">
                {{ $customers->links() }}
            </div>
        @else
            <div class="empty-state" style="padding:56px 24px; text-align:center;">
                <svg class="empty-state__icon mx-auto" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:64px;height:64px; color:var(--color-disabled);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                </svg>
                <h2 class="empty-state__title" style="font-size:1.125rem; font-weight:600; margin-top:16px;">Belum ada pelanggan</h2>
                <p class="empty-state__desc" style="color:var(--color-text-secondary); margin-top:8px;">Tambahkan data pelanggan pertama.</p>
                <a href="{{ route('customers.create') }}" class="btn btn--primary mt-4 inline-flex">
                    Tambah Pelanggan
                </a>
            </div>
        @endif
    </div>


</x-app-layout>
