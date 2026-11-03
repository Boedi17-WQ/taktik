<x-app-layout title="Rincian Kasbon" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Buku Kasbon', 'url' => route('debts.index')],
    ['label' => $sale->invoice_number]
]">

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="card card--padded mb-4" style="background: var(--color-bg-secondary); border: 1px solid var(--color-border); padding: 10px 16px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <svg class="w-5 h-5 text-[var(--color-text-primary)] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span style="font-size: 0.875rem; color: var(--color-text-primary); font-weight: 500;">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="card card--padded mb-4" style="background: var(--color-bg-secondary); border: 1px solid var(--color-border); padding: 10px 16px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <svg class="w-5 h-5 text-[var(--color-surface-dark)] shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <span style="font-size: 0.875rem; color: var(--color-surface-dark); font-weight: 500;">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- TOP CONSOLIDATED HEADER & FINANCIAL SUMMARY CARD --}}
    <div class="card card--padded mb-4 blur-fade">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 pb-3 border-b border-[var(--color-border)]">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <h2 style="font-size: 1.25rem; font-weight: 700; color: var(--color-text-primary);">{{ $sale->invoice_number }}</h2>
                    @if($sale->payment_status === 'Pending')
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-[var(--color-bg-secondary)] text-[var(--color-text-secondary)] border border-[var(--color-border)]">
                            Kasbon Belum Lunas
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-semibold bg-[#111111] text-white">
                            ✓ Lunas
                        </span>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs text-[var(--color-text-secondary)]">
                    <span>{{ $sale->sale_date->format('d M Y, H:i') }} ({{ $sale->sale_date->diffForHumans() }})</span>
                    <span>&bull;</span>
                    <span>Pelanggan: <strong class="text-[var(--color-text-primary)] font-semibold">{{ $sale->customer->name ?? 'Walk-in' }}</strong></span>
                    @if($sale->customer && $sale->customer->phone && $sale->customer->phone !== '-')
                        <span>&bull;</span>
                        <span>{{ $sale->customer->phone }}</span>
                    @endif
                    @if($sale->customer && $sale->customer->address && $sale->customer->address !== '-')
                        <span>&bull;</span>
                        <span class="truncate max-w-xs" title="{{ $sale->customer->address }}">{{ $sale->customer->address }}</span>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2 w-full md:w-auto shrink-0">
                <a href="{{ route('sales.show', $sale) }}" class="btn btn--outline btn--sm text-xs justify-center flex-1 md:flex-initial">
                    Lihat Struk Kasir &rarr;
                </a>
                <a href="{{ route('debts.index') }}" class="btn btn--secondary btn--sm text-xs justify-center flex-1 md:flex-initial">
                    &larr; Kembali
                </a>
            </div>
        </div>

        {{-- 3-Column Financial Summary --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3">
            <div class="p-2.5 rounded-lg bg-[var(--color-bg-secondary)] border border-[var(--color-border)] flex items-center justify-between">
                <div>
                    <div style="font-size: 0.6875rem; text-transform: uppercase; font-weight: 600; color: var(--color-text-secondary);">Total Belanja</div>
                    <div style="font-size: 1rem; font-weight: 700; color: var(--color-text-primary);">Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="p-2.5 rounded-lg bg-[var(--color-bg-secondary)] border border-[var(--color-border)] flex items-center justify-between">
                <div>
                    <div style="font-size: 0.6875rem; text-transform: uppercase; font-weight: 600; color: var(--color-text-secondary);">Sudah Dibayar</div>
                    <div style="font-size: 1rem; font-weight: 700; color: var(--color-text-secondary);">Rp {{ number_format((float) $sale->paid_amount, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="p-2.5 rounded-lg bg-[#111111] text-white flex items-center justify-between">
                <div>
                    <div style="font-size: 0.6875rem; text-transform: uppercase; font-weight: 600; color: #D4D4D4;">Sisa Hutang Kasbon</div>
                    <div style="font-size: 1.125rem; font-weight: 800; color: #FFFFFF;">Rp {{ number_format((float) $sale->remaining_debt, 0, ',', '.') }}</div>
                </div>
                @if($sale->payment_status === 'Pending')
                    <span class="text-xs px-2 py-0.5 rounded bg-white/10 text-white font-medium">Aktif</span>
                @else
                    <span class="text-xs px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-medium">Lunas</span>
                @endif
            </div>
        </div>
    </div>

    {{-- MAIN 2-COLUMN SECTION: DETAIL & PAYMENT FORM --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 blur-fade">
        
        {{-- LEFT COLUMN (Detail Item & Riwayat) --}}
        <div class="lg:col-span-7 flex flex-col gap-4">
            
            {{-- Item Produk Table Card --}}
            <div class="card card--padded">
                <div class="flex items-center justify-between mb-2.5">
                    <h3 style="font-size: 0.875rem; font-weight: 600; color: var(--color-text-primary); text-transform: uppercase; letter-spacing: 0.04em;">Barang Sembako yang Dikasbon</h3>
                    <span class="text-xs text-[var(--color-text-secondary)]">{{ $sale->saleDetails->count() }} item</span>
                </div>
                <div class="table-responsive -mx-3.5 sm:mx-0 max-h-44 overflow-y-auto">
                    <table style="width: 100%; min-width: 420px; border-collapse: collapse; text-align: left;">
                        <thead>
                            <tr style="background-color: var(--color-bg-secondary); color: var(--color-text-dark); font-size: 0.6875rem; text-transform: uppercase;">
                                <th style="padding: 7px 10px; border-bottom: 1px solid var(--color-border); font-weight: 600;">Produk</th>
                                <th style="padding: 7px 10px; border-bottom: 1px solid var(--color-border); font-weight: 600; text-align: right;">Harga</th>
                                <th style="padding: 7px 10px; border-bottom: 1px solid var(--color-border); font-weight: 600; text-align: center;">Qty</th>
                                <th style="padding: 7px 10px; border-bottom: 1px solid var(--color-border); font-weight: 600; text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->saleDetails as $detail)
                                <tr style="border-bottom: 1px solid var(--color-border);" class="hover:bg-neutral-50/50">
                                    <td style="padding: 8px 10px; font-size: 0.8125rem; font-weight: 500; color: var(--color-text-primary);">
                                        {{ $detail->product->name }}
                                    </td>
                                    <td style="padding: 8px 10px; font-size: 0.8125rem; text-align: right; color: var(--color-text-secondary); white-space: nowrap;">
                                        Rp {{ number_format((float) $detail->price, 0, ',', '.') }}
                                    </td>
                                    <td style="padding: 8px 10px; font-size: 0.8125rem; text-align: center; color: var(--color-text-primary); font-weight: 600;">
                                        {{ $detail->quantity }}
                                    </td>
                                    <td style="padding: 8px 10px; font-size: 0.8125rem; font-weight: 600; text-align: right; color: var(--color-text-primary); white-space: nowrap;">
                                        Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Riwayat Pembayaran / Cicilan Table Card --}}
            <div class="card card--padded">
                <div class="flex items-center justify-between mb-2.5">
                    <h3 style="font-size: 0.875rem; font-weight: 600; color: var(--color-text-primary); text-transform: uppercase; letter-spacing: 0.04em;">Riwayat Cicilan & Pelunasan</h3>
                    <span class="text-xs text-[var(--color-text-secondary)]">{{ $sale->debtPayments->count() }} transaksi</span>
                </div>

                @if($sale->debtPayments->count() > 0)
                    <div class="table-responsive -mx-3.5 sm:mx-0 max-h-48 overflow-y-auto">
                        <table style="width: 100%; min-width: 440px; border-collapse: collapse; text-align: left;">
                            <thead>
                                <tr style="background-color: var(--color-bg-secondary); color: var(--color-text-dark); font-size: 0.6875rem; text-transform: uppercase;">
                                    <th style="padding: 7px 10px; border-bottom: 1px solid var(--color-border); font-weight: 600;">Tanggal</th>
                                    <th style="padding: 7px 10px; border-bottom: 1px solid var(--color-border); font-weight: 600;">Metode</th>
                                    <th style="padding: 7px 10px; border-bottom: 1px solid var(--color-border); font-weight: 600;">Kasir</th>
                                    <th style="padding: 7px 10px; border-bottom: 1px solid var(--color-border); font-weight: 600; text-align: right;">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sale->debtPayments as $payment)
                                    <tr style="border-bottom: 1px solid var(--color-border);" class="hover:bg-neutral-50/50">
                                        <td style="padding: 8px 10px; font-size: 0.8125rem; color: var(--color-text-primary); font-weight: 500; white-space: nowrap;">
                                            {{ $payment->payment_date->format('d M Y, H:i') }}
                                            @if($payment->notes)
                                                <div style="font-size: 0.6875rem; color: var(--color-text-secondary);">{{ $payment->notes }}</div>
                                            @endif
                                        </td>
                                        <td style="padding: 8px 10px; font-size: 0.75rem; color: var(--color-text-secondary);">
                                            {{ $payment->payment_method }}
                                        </td>
                                        <td style="padding: 8px 10px; font-size: 0.75rem; color: var(--color-text-secondary);">
                                            {{ $payment->user->name ?? 'Kasir' }}
                                        </td>
                                        <td style="padding: 8px 10px; font-size: 0.8125rem; font-weight: 700; text-align: right; color: var(--color-text-primary); white-space: nowrap;">
                                            Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div style="padding: 16px; text-align: center; background-color: var(--color-bg-secondary); border-radius: 6px; font-size: 0.8125rem; color: var(--color-text-secondary);">
                        Belum ada riwayat cicilan yang tercatat untuk nota kasbon ini.
                    </div>
                @endif
            </div>

        </div>

        {{-- RIGHT COLUMN (Form Pembayaran Kasbon) --}}
        <div class="lg:col-span-5">
            @if($sale->payment_status === 'Pending')
                <div class="card card--padded" x-data="{ amount: {{ (int)$sale->remaining_debt }}, maxDebt: {{ (int)$sale->remaining_debt }}, submitting: false }">
                    <div class="flex items-center justify-between mb-3 pb-2.5 border-b border-[var(--color-border)]">
                        <h3 style="font-size: 0.9375rem; font-weight: 700; color: var(--color-text-primary);">Form Penerimaan Pembayaran</h3>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded bg-neutral-100 text-neutral-700">Cicil / Lunas</span>
                    </div>

                    <x-form-error-summary />

                    <form action="{{ route('debts.payments.store', $sale) }}" method="POST" @submit="submitting = true">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="amount" class="form-label form-label--required" style="font-size: 0.75rem; margin-bottom: 4px;">Nominal Pembayaran (Rp)</label>
                            <input type="number" id="amount" name="amount" x-model.number="amount" min="1" step="1" class="form-input @error('amount') form-input--error @enderror" style="font-size: 1.125rem; font-weight: 700; height: 38px;" required>
                            
                            {{-- Kembalian Calculator if Tendered Cash > Debt --}}
                            <div x-show="amount > maxDebt" class="mt-2 p-2.5 rounded-lg border border-neutral-300 bg-neutral-50 text-xs text-neutral-800" style="display:none;">
                                <div class="flex justify-between items-center">
                                    <span class="text-neutral-600">Pelunasan Kasbon:</span>
                                    <span class="font-semibold text-neutral-900" x-text="'Rp ' + maxDebt.toLocaleString('id-ID')"></span>
                                </div>
                                <div class="flex justify-between items-center font-bold text-xs sm:text-sm mt-1 pt-1.5 border-t border-neutral-200">
                                    <span>Kembalian Kasir:</span>
                                    <span class="text-neutral-950 font-extrabold" x-text="'Rp ' + (amount - maxDebt).toLocaleString('id-ID')"></span>
                                </div>
                            </div>

                            {{-- Quick Pay Presets --}}
                            <div style="display: flex; flex-wrap: wrap; gap: 5px; margin-top: 6px;">
                                <button type="button" @click="amount = maxDebt" class="btn btn--outline btn--sm inline-flex items-center gap-1" style="font-size: 0.6875rem; padding: 2px 7px; height: 24px;">
                                    <svg class="w-3 h-3 text-[var(--color-text-primary)]" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    <span>Lunasi Sisa (Rp {{ number_format((float) $sale->remaining_debt, 0, ',', '.') }})</span>
                                </button>
                                <button type="button" @click="amount = 10000" class="btn btn--outline btn--sm" style="font-size: 0.6875rem; padding: 2px 7px; height: 24px;">10rb</button>
                                <button type="button" @click="amount = 20000" class="btn btn--outline btn--sm" style="font-size: 0.6875rem; padding: 2px 7px; height: 24px;">20rb</button>
                                <button type="button" @click="amount = 50000" class="btn btn--outline btn--sm" style="font-size: 0.6875rem; padding: 2px 7px; height: 24px;">50rb</button>
                                <button type="button" @click="amount = 100000" class="btn btn--outline btn--sm" style="font-size: 0.6875rem; padding: 2px 7px; height: 24px;">100rb</button>
                            </div>
                            @error('amount') <span class="form-error">{{ $message }}</span> @enderror
                        </div>

                        {{-- Tanggal & Metode (Side by Side) --}}
                        <div class="grid grid-cols-2 gap-3 mb-3">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="payment_date" class="form-label form-label--required" style="font-size: 0.75rem; margin-bottom: 4px;">Tanggal</label>
                                <input type="date" id="payment_date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" class="form-input @error('payment_date') form-input--error @enderror" style="height: 34px; font-size: 0.8125rem;" required>
                                @error('payment_date') <span class="form-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="payment_method" class="form-label form-label--required" style="font-size: 0.75rem; margin-bottom: 4px;">Metode</label>
                                <select id="payment_method" name="payment_method" class="form-input @error('payment_method') form-input--error @enderror" style="height: 34px; font-size: 0.8125rem;" required>
                                    <option value="Tunai" {{ old('payment_method') === 'Tunai' ? 'selected' : '' }}>Tunai</option>
                                    <option value="Transfer" {{ old('payment_method') === 'Transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                    <option value="QRIS" {{ old('payment_method') === 'QRIS' ? 'selected' : '' }}>QRIS</option>
                                </select>
                                @error('payment_method') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label for="notes" class="form-label" style="font-size: 0.75rem; margin-bottom: 4px;">Catatan (Opsional)</label>
                            <input type="text" id="notes" name="notes" value="{{ old('notes') }}" placeholder="Misal: Cicilan ke-1, dititipkan tetangga" class="form-input @error('notes') form-input--error @enderror" style="height: 34px; font-size: 0.8125rem;">
                            @error('notes') <span class="form-error">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="btn btn--primary" style="width: 100%; justify-content: center; height: 38px; font-size: 0.875rem;" :disabled="amount <= 0 || submitting">
                            <span x-show="!submitting">Simpan Pembayaran Kasbon</span>
                            <span x-show="submitting" class="inline-flex items-center gap-1.5" style="display: none;">
                                <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                Menyimpan Pembayaran...
                            </span>
                        </button>
                    </form>
                </div>
            @else
                {{-- Lunas State Card --}}
                <div class="card card--padded text-center py-8">
                    <div class="w-12 h-12 rounded-full bg-neutral-100 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-[#111111]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-[var(--color-text-primary)] mb-1">Nota Kasbon Telah Lunas</h3>
                    <p class="text-xs text-[var(--color-text-secondary)] mb-4">Seluruh tagihan sebesar Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }} telah diselesaikan.</p>
                    <a href="{{ route('debts.index') }}" class="btn btn--outline btn--sm">
                        &larr; Kembali ke Buku Kasbon
                    </a>
                </div>
            @endif
        </div>

    </div>

</x-app-layout>
