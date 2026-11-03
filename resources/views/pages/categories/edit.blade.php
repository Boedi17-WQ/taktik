<x-app-layout title="Edit Kategori" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Kategori', 'url' => route('categories.index')],
    ['label' => 'Edit']
]">

    <div class="card card--padded blur-fade" style="max-width: 600px;" x-data="{
        submitting: false,
        name: @js(old('name', $category->name))
    }">
        <div class="border-b border-neutral-100 pb-4 mb-5">
            <h2 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary);">Edit Kategori</h2>
            <p style="font-size:0.75rem; color:var(--color-text-secondary); margin-top:2px;">Perbarui nama kategori untuk penyesuaian katalog barang sembako.</p>
        </div>

        <x-form-error-summary />

        <form action="{{ route('categories.update', $category) }}" method="POST" @submit="submitting = true">
            @csrf
            @method('PUT')

            <div class="form-group mb-6">
                <div class="flex justify-between items-center mb-1">
                    <label for="name" class="form-label form-label--required mb-0">Nama Kategori</label>
                    <span class="text-[11px] text-neutral-400 font-mono" x-text="(name ? name.length : 0) + '/30'"></span>
                </div>
                <input type="text" name="name" id="name" x-model="name"
                    x-on:input="name = $event.target.value.replace(/[^\p{L}\s]/gu, '')"
                    maxlength="30" class="form-input @error('name') form-input--error @enderror"
                    placeholder="Contoh: Makanan, Minuman, Bahan Pokok" required autofocus>
                <p class="text-[11px] text-neutral-500 mt-1">Hanya huruf dan spasi, maksimal 30 karakter.</p>
                @error('name')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-neutral-100">
                <a href="{{ route('categories.index') }}" class="btn btn--secondary justify-center">Batal</a>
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
