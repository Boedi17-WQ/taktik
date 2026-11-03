<x-app-layout title="Edit Pelanggan" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Pelanggan', 'url' => route('customers.index')],
    ['label' => 'Edit']
]">

    <div class="card card--padded blur-fade" style="max-width: 640px;" x-data="{
        submitting: false,
        name: @js(old('name', $customer->name)),
        phone: @js(old('phone', $customer->phone ?? '')),
        email: @js(old('email', $customer->email ?? '')),
        address: @js(old('address', $customer->address ?? ''))
    }">
        <div class="border-b border-neutral-100 pb-4 mb-5">
            <h2 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary);">Edit Pelanggan</h2>
            <p style="font-size:0.75rem; color:var(--color-text-secondary); margin-top:2px;">Perbarui data identitas dan kontak pelanggan untuk keakuratan transaksi kasir dan kasbon.</p>
        </div>

        <x-form-error-summary />

        <form action="{{ route('customers.update', $customer) }}" method="POST" @submit="submitting = true">
            @csrf
            @method('PUT')

            {{-- Field Nama Lengkap --}}
            <div class="form-group mb-5">
                <div class="flex justify-between items-center mb-1">
                    <label for="name" class="form-label form-label--required mb-0">Nama Lengkap</label>
                    <span class="text-[11px] text-neutral-400 font-mono" x-text="(name ? name.length : 0) + '/30'"></span>
                </div>
                <input type="text" name="name" id="name" x-model="name"
                    x-on:input="name = $event.target.value.replace(/[^\p{L}\s]/gu, '')"
                    maxlength="30" class="form-input @error('name') form-input--error @enderror"
                    placeholder="Contoh: Budi Santoso" required autofocus>
                <p class="text-[11px] text-neutral-500 mt-1">Hanya huruf dan spasi. Maksimal 30 karakter.</p>
                @error('name')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            {{-- 2 Kolom Responsif: Telepon & Email --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                <div class="form-group mb-0">
                    <div class="flex justify-between items-center mb-1">
                        <label for="phone" class="form-label mb-0">
                            Nomor Telepon / WhatsApp <span class="text-neutral-400 font-normal text-xs">(Opsional)</span>
                        </label>
                        <span class="text-[11px] text-neutral-400 font-mono" x-text="(phone ? phone.length : 0) + '/15'"></span>
                    </div>
                    <input type="text" name="phone" id="phone" x-model="phone"
                        x-on:input="phone = $event.target.value.replace(/[^0-9]/g, '')"
                        inputmode="numeric" autocomplete="tel" maxlength="15" pattern="[0-9]{10,15}"
                        class="form-input @error('phone') form-input--error @enderror"
                        placeholder="Contoh: 081234567890">
                    <p class="text-[11px] text-neutral-500 mt-1">Masukkan angka saja, contoh: 081234567890.</p>
                    @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group mb-0">
                    <label for="email" class="form-label mb-1">
                        Email <span class="text-neutral-400 font-normal text-xs">(Opsional)</span>
                    </label>
                    <input type="email" name="email" id="email" x-model="email" maxlength="255" class="form-input @error('email') form-input--error @enderror" placeholder="pelanggan@email.com">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- Field Alamat Lengkap --}}
            <div class="form-group mb-5">
                <div class="flex justify-between items-center mb-1">
                    <label for="address" class="form-label mb-0">
                        Alamat Lengkap <span class="text-neutral-400 font-normal text-xs">(Opsional)</span>
                    </label>
                    <span class="text-[11px] text-neutral-400 font-mono" x-text="(address ? address.length : 0) + '/1000'"></span>
                </div>
                <textarea name="address" id="address" x-model="address" maxlength="1000" rows="3" class="form-input w-full break-words @error('address') form-input--error @enderror" placeholder="Alamat rumah, patokan, RT/RW..."></textarea>
                @error('address')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-neutral-100">
                <a href="{{ route('customers.index') }}" class="btn btn--secondary justify-center">Batal</a>
                <button type="submit" class="btn btn--primary justify-center" :disabled="submitting">
                    <span x-show="!submitting">Simpan Perubahan</span>
                    <span x-show="submitting" class="inline-flex items-center gap-1.5" style="display: none;">
                        <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        Menyimpan...
                    </span>
                </button>
            </div>
        </form>
    </div>

</x-app-layout>
