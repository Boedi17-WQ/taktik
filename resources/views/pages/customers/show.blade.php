<x-app-layout title="Profil Pelanggan" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Pelanggan', 'url' => route('customers.index')],
    ['label' => 'Profil']
]">

    <div class="card card--padded blur-fade" style="max-width: 800px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom: 24px;">
            <div style="display:flex; align-items:center; gap:16px;">
                <div style="width:64px; height:64px; border-radius:50%; background-color:var(--color-bg-secondary); border:1px solid var(--color-border); display:flex; align-items:center; justify-content:center; font-size:1.5rem; font-weight:600; color:var(--color-text-secondary);">
                    {{ substr($customer->name, 0, 1) }}
                </div>
                <div>
                    <h2 style="font-size:1.5rem; font-weight:700; color:var(--color-text-primary); margin-bottom: 4px;">{{ $customer->name }}</h2>
                    <div style="font-size:0.875rem; color:var(--color-text-secondary);">Bergabung sejak: {{ $customer->registered_at->format('d M Y') }}</div>
                </div>
            </div>
            <div>
                <a href="{{ route('customers.edit', $customer) }}" class="btn btn--secondary btn--sm">Edit Profil</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div>
                <div style="font-size:0.75rem; color:var(--color-text-secondary); margin-bottom:4px; text-transform:uppercase;">Nomor Telepon</div>
                <div style="font-size:1rem; color:var(--color-text-primary);">{{ $customer->phone ?: 'Tidak ada nomor telepon' }}</div>
            </div>
            <div>
                <div style="font-size:0.75rem; color:var(--color-text-secondary); margin-bottom:4px; text-transform:uppercase;">Email</div>
                <div style="font-size:1rem; color:var(--color-text-primary);">{{ $customer->email ?: 'Tidak ada email' }}</div>
            </div>
            <div class="md:col-span-2">
                <div style="font-size:0.75rem; color:var(--color-text-secondary); margin-bottom:4px; text-transform:uppercase;">Alamat</div>
                <div style="font-size:1rem; color:var(--color-text-primary); line-height:1.5;">{{ $customer->address ?: 'Tidak ada alamat' }}</div>
            </div>
        </div>
    </div>

</x-app-layout>
