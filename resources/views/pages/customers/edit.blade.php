<x-app-layout title="Edit Pelanggan" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Pelanggan', 'url' => route('customers.index')],
    ['label' => 'Edit']
]">

    <div class="card card--padded blur-fade" style="max-width: 600px;">
        <h2 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary); margin-bottom: 24px;">Edit Pelanggan</h2>

        <form action="{{ route('customers.update', $customer) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-6">
                <label for="name" class="form-label form-label--required">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name', $customer->name) }}" class="form-input @error('name') form-input--error @enderror" required>
                @error('name')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="form-group">
                    <label for="phone" class="form-label">Nomor Telepon</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $customer->phone) }}" class="form-input @error('phone') form-input--error @enderror">
                    @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $customer->email) }}" class="form-input @error('email') form-input--error @enderror">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-group mb-6">
                <label for="address" class="form-label">Alamat Lengkap</label>
                <textarea name="address" id="address" rows="3" class="form-input @error('address') form-input--error @enderror">{{ old('address', $customer->address) }}</textarea>
                @error('address')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div style="display:flex; justify-content:flex-end; gap: 12px;">
                <a href="{{ route('customers.index') }}" class="btn btn--secondary">Batal</a>
                <button type="submit" class="btn btn--primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>

</x-app-layout>
