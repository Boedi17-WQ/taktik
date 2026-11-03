<x-app-layout title="Profil Pelanggan" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Pelanggan', 'url' => route('customers.index')],
    ['label' => 'Profil']
]">

    <div class="card card--padded blur-fade" style="max-width: 800px;">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div class="flex items-center gap-4">
                <div style="width:56px; height:56px; border-radius:50%; background-color:var(--color-bg-secondary); border:1px solid var(--color-border); display:flex; align-items:center; justify-content:center; font-size:1.375rem; font-weight:600; color:var(--color-text-secondary); flex-shrink:0;">
                    {{ substr($customer->name, 0, 1) }}
                </div>
                <div>
                    <h2 style="font-size:1.375rem; font-weight:700; color:var(--color-text-primary); margin-bottom: 2px;">{{ $customer->name }}</h2>
                    <div style="font-size:0.8125rem; color:var(--color-text-secondary);">Bergabung sejak: {{ $customer->registered_at->format('d M Y') }}</div>
                </div>
            </div>
            <div class="w-full sm:w-auto">
                <a href="{{ route('customers.edit', $customer) }}" class="btn btn--secondary btn--sm w-full sm:w-auto justify-center">Edit Profil</a>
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

        {{-- Kasbon / Piutang Info --}}
        @php
            $pendingCount = $customer->pendingSales->count();
            $totalDebt = $customer->total_debt;
        @endphp
        <div style="border-top: 1px solid var(--color-border); padding-top: 20px;">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div>
                    <h3 style="font-size: 0.9375rem; font-weight: 600; color: var(--color-text-primary); margin-bottom: 2px;">Status Kasbon Pelanggan</h3>
                    @if($pendingCount > 0)
                        <p style="font-size: 0.8125rem; color: var(--color-text-secondary);">
                            Memiliki <span style="font-weight: 600; color: var(--color-text-primary);">{{ $pendingCount }} nota kasbon</span> yang belum lunas (Total Sisa Hutang: <span style="font-weight: 700; color: var(--color-text-primary);">Rp {{ number_format($totalDebt, 0, ',', '.') }}</span>).
                        </p>
                    @else
                        <p class="inline-flex items-center gap-1.5" style="font-size: 0.8125rem; color: var(--color-text-secondary);">
                            <svg style="width:14px; height:14px; color:#111111; flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>Tidak ada tanggungan kasbon aktif. Pelanggan tidak memiliki hutang berjalan.</span>
                        </p>
                    @endif
                </div>

                @if($pendingCount > 0)
                    <div class="w-full sm:w-auto">
                        <a href="{{ route('debts.index', ['customer_id' => $customer->id]) }}" class="btn btn--outline btn--sm w-full sm:w-auto justify-center">
                            Buka Nota Kasbon &rarr;
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

</x-app-layout>
