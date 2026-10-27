<x-app-layout title="Edit Kategori" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Kategori', 'url' => route('categories.index')],
    ['label' => 'Edit']
]">

    <div class="card card--padded blur-fade" style="max-width: 600px;">
        <h2 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary); margin-bottom: 24px;">Edit Kategori</h2>

        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-6">
                <label for="name" class="form-label form-label--required">Nama Kategori</label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="form-input @error('name') form-input--error @enderror" required>
                @error('name')
                    <span class="form-error">
                        <svg class="w-3 h-3 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div style="display:flex; justify-content:flex-end; gap: 12px;">
                <a href="{{ route('categories.index') }}" class="btn btn--secondary">Batal</a>
                <button type="submit" class="btn btn--primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>

</x-app-layout>
