<x-app-layout title="Edit Produk" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Produk', 'url' => route('products.index')],
    ['label' => 'Edit']
]">

    <div class="card card--padded blur-fade" style="max-width: 800px;">
        <h2 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary); margin-bottom: 24px;">Edit Produk</h2>

        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="form-group">
                    <label for="name" class="form-label form-label--required">Nama Produk</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="form-input @error('name') form-input--error @enderror" required>
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="category_id" class="form-label form-label--required">Kategori</label>
                    <select name="category_id" id="category_id" class="form-input @error('category_id') form-input--error @enderror" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="form-group">
                    <label for="price" class="form-label form-label--required">Harga (Rp)</label>
                    <input type="number" name="price" id="price" value="{{ old('price', round($product->price)) }}" min="0" class="form-input @error('price') form-input--error @enderror" onfocus="this.select()" onclick="this.select()" required>
                    @error('price')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="stock" class="form-label form-label--required">Stok Saat Ini</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" min="0" class="form-input @error('stock') form-input--error @enderror" onfocus="this.select()" onclick="this.select()" required>
                    @error('stock')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="minimum_stock" class="form-label form-label--required">Batas Stok Minimum</label>
                    <input type="number" name="minimum_stock" id="minimum_stock" value="{{ old('minimum_stock', $product->minimum_stock) }}" min="0" class="form-input @error('minimum_stock') form-input--error @enderror" onfocus="this.select()" onclick="this.select()" required>
                    <span style="font-size:0.75rem; color:var(--color-text-secondary); margin-top:4px; display:block;">Peringatan restock jika stok di bawah angka ini</span>
                    @error('minimum_stock')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-group mb-6">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" id="description" rows="3" class="form-input @error('description') form-input--error @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div style="display:flex; justify-content:flex-end; gap: 12px;">
                <a href="{{ route('products.index') }}" class="btn btn--secondary">Batal</a>
                <button type="submit" class="btn btn--primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>

</x-app-layout>
