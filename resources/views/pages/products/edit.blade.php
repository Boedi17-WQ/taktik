<x-app-layout title="Edit Produk" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Produk', 'url' => route('products.index')],
    ['label' => 'Edit']
]">

    <div x-data="productEditForm()" class="card card--padded blur-fade" style="max-width: 960px;">
        <h2 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary); margin-bottom: 24px;">Edit Produk</h2>

        <x-form-error-summary />

        <form action="{{ route('products.update', $product) }}" method="POST" @submit="submitting = true">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="form-group md:col-span-2">
                    <div class="flex justify-between items-center mb-1">
                        <label for="name" class="form-label form-label--required mb-0">Nama Produk</label>
                        <span class="text-[11px] text-neutral-400 font-mono" x-text="(productName ? productName.length : 0) + '/100'"></span>
                    </div>
                    <input type="text" name="name" id="name" x-model="productName"
                        x-on:input="productName = $event.target.value.replace(/[^\p{L}\p{N}\s.,()\/\-&+]/gu, '')"
                        maxlength="100" class="form-input @error('name') form-input--error @enderror"
                        placeholder="Contoh: Indomie Goreng Spesial 85g" required autofocus>
                    <p class="text-[11px] text-neutral-500 mt-1">Maksimal 100 karakter. Gunakan huruf, angka, dan karakter yang diperbolehkan (. , - / ( ) & +).</p>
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

            {{-- Satuan Dasar & Batas Minimum --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="form-group">
                    <label for="unit" class="form-label form-label--required">Satuan Dasar (Eceran)</label>
                    <input list="common-units" type="text" name="unit" id="unit" x-model="baseUnit" class="form-input @error('unit') form-input--error @enderror" placeholder="Pcs, Bungkus, Kg..." required>
                    <datalist id="common-units">
                        <option value="Bungkus">
                        <option value="Pcs">
                        <option value="Kg">
                        <option value="Liter">
                        <option value="Sachet">
                        <option value="Botol">
                        <option value="Kaleng">
                        <option value="Butir">
                        <option value="Gram">
                    </datalist>
                    <span style="font-size:0.75rem; color:var(--color-text-secondary); margin-top:4px; display:block;">Satuan terkecil untuk eceran & acuan stok.</span>
                    @error('unit')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="minimum_stock" class="form-label">Batas Minimum Stok</label>
                    <input type="number" name="minimum_stock" id="minimum_stock" value="{{ old('minimum_stock', $product->minimum_stock ?? 5) }}" min="0" class="form-input @error('minimum_stock') form-input--error @enderror" onfocus="this.select()" onclick="this.select()">
                    <span style="font-size:0.75rem; color:var(--color-text-secondary); margin-top:4px; display:block;">Peringatan jika sisa stok mencapai nilai ini.</span>
                    @error('minimum_stock')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- Harga & Stok --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="form-group">
                    <label for="cost_price" class="form-label">Harga Modal (HPP Rp / <span x-text="baseUnit || 'satuan'"></span>)</label>
                    <input type="number" name="cost_price" id="cost_price" x-model.number="baseCost" min="0" class="form-input @error('cost_price') form-input--error @enderror" onfocus="this.select()" onclick="this.select()" placeholder="Harga modal/beli">
                    <span style="font-size:0.75rem; color:var(--color-text-secondary); margin-top:4px; display:block;">Modal per satuan eceran.</span>
                    @error('cost_price')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="price" class="form-label form-label--required">Harga Jual (Rp / <span x-text="baseUnit || 'satuan'"></span>)</label>
                    <input type="number" name="price" id="price" x-model.number="basePrice" min="0" class="form-input @error('price') form-input--error @enderror" onfocus="this.select()" onclick="this.select()" required>
                    <span style="font-size:0.75rem; color:#059669; font-weight:500; margin-top:4px; display:block;" x-show="basePrice > 0">
                        Margin: <span x-text="calculateMargin(basePrice, baseCost)"></span>%
                    </span>
                    @error('price')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="stock" class="form-label form-label--required">Stok Saat Ini (dalam <span x-text="baseUnit || 'satuan dasar'"></span>)</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" min="0" class="form-input @error('stock') form-input--error @enderror" onfocus="this.select()" onclick="this.select()" required>
                    <span style="font-size:0.75rem; color:var(--color-text-secondary); margin-top:4px; display:block;">Jumlah total stok fisik dalam satuan terkecil.</span>
                    @error('stock')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-group mb-6">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" id="description" rows="2" class="form-input @error('description') form-input--error @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            {{-- Multi-Satuan Grosir / Kemasan Bertingkat --}}
            <div style="border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 16px; margin-bottom: 24px; background: var(--color-bg-secondary);">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-2">
                    <h3 class="inline-flex items-center gap-2" style="font-size:0.9375rem; font-weight:600; color:var(--color-text-primary);">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                        <span>Satuan Grosir / Multi-Kemasan (Opsional)</span>
                    </h3>
                    <button type="button" @click="addUnit()" class="btn btn--secondary btn--sm w-full sm:w-auto shrink-0 justify-center">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah Kemasan Grosir
                    </button>
                </div>
                <p style="font-size:0.8125rem; color:var(--color-text-secondary); margin-bottom:14px; line-height:1.5;">
                    Atur kemasan dus, karton, bal, atau renceng dengan harga grosir dan konversi otomatis dari satuan dasar.
                </p>

                <template x-if="units.length === 0">
                    <div style="padding: 16px; text-align: center; font-size: 0.8125rem; color: var(--color-text-secondary); border: 1px dashed var(--color-border); border-radius: var(--radius-sm); background: #FFFFFF;">
                        Belum ada kemasan grosir. Klik tombol <strong>+ Tambah Kemasan Grosir</strong> jika produk ini juga dijual per Dus, Bal, Karton, atau Renceng.
                    </div>
                </template>

                <div x-show="units.length > 0" class="table-responsive">
                    <table style="width:100%; min-width:540px; border-collapse: collapse; text-align: left; font-size:0.875rem;">
                        <thead>
                            <tr style="background:#FFFFFF; border-bottom:1px solid var(--color-border); font-size:0.75rem; text-transform:uppercase; color:var(--color-text-secondary);">
                                <th style="padding:8px 10px; font-weight:600; width:28%;">Nama Kemasan</th>
                                <th style="padding:8px 10px; font-weight:600; width:22%;">Isi (<span x-text="baseUnit || 'Satuan'"></span>)</th>
                                <th style="padding:8px 10px; font-weight:600; width:22%;">HPP Modal (Rp)</th>
                                <th style="padding:8px 10px; font-weight:600; width:24%;">Harga Jual Grosir (Rp)</th>
                                <th style="padding:8px 10px; width:4%; text-align:center;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(unit, index) in units" :key="index">
                                <tr style="border-bottom: 1px solid var(--color-border); background: #FFFFFF;">
                                    <td style="padding: 8px 10px;">
                                        <input type="hidden" :name="'units['+index+'][id]'" :value="unit.id">
                                        <input list="package-names" type="text" :name="'units['+index+'][unit_name]'" x-model="unit.unit_name" class="form-input" style="padding:6px; font-size:0.8125rem;" placeholder="Misal: Dus, Renceng" required>
                                    </td>
                                    <td style="padding: 8px 10px;">
                                        <div style="display:flex; align-items:center; gap:6px;">
                                            <input type="number" :name="'units['+index+'][conversion_factor]'" x-model.number="unit.conversion_factor" @input="updateUnitCostSuggestion(index)" min="2" class="form-input" style="padding:6px; font-size:0.8125rem; width:70px;" required>
                                            <span style="font-size:0.75rem; color:var(--color-text-secondary); white-space:nowrap;" x-text="baseUnit || 'satuan'"></span>
                                        </div>
                                    </td>
                                    <td style="padding: 8px 10px;">
                                        <input type="number" :name="'units['+index+'][cost_price]'" x-model.number="unit.cost_price" min="0" class="form-input" style="padding:6px; font-size:0.8125rem;" placeholder="Modal grosir">
                                    </td>
                                    <td style="padding: 8px 10px;">
                                        <input type="number" :name="'units['+index+'][price]'" x-model.number="unit.price" min="0" class="form-input" style="padding:6px; font-size:0.8125rem;" placeholder="Harga grosir" required>
                                        <template x-if="unit.price > 0 && basePrice > 0 && unit.conversion_factor > 1">
                                            <div style="font-size:0.6875rem; color:#059669; margin-top:2px;">
                                                Hemat: <span x-text="formatRupiah((basePrice * unit.conversion_factor) - unit.price)"></span>
                                            </div>
                                        </template>
                                    </td>
                                    <td style="padding: 8px 10px; text-align:center;">
                                        <button type="button" @click="removeUnit(index)" style="color:var(--color-text-secondary); cursor:pointer;" title="Hapus kemasan">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <datalist id="package-names">
                        <option value="Dus">
                        <option value="Karton">
                        <option value="Renceng">
                        <option value="Bal">
                        <option value="Pack">
                        <option value="Lusin">
                        <option value="Kodi">
                        <option value="Karung">
                    </datalist>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                <a href="{{ route('products.index') }}" class="btn btn--secondary justify-center">Batal</a>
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

    @php
        $initialUnits = old('units', $product->units->map(function ($u) {
            return [
                'id' => $u->id,
                'unit_name' => $u->unit_name,
                'conversion_factor' => (int) $u->conversion_factor,
                'cost_price' => (float) ($u->cost_price ?? 0),
                'price' => (float) $u->price,
            ];
        })->values()->toArray());
    @endphp

    <script>
        function productEditForm() {
            return {
                submitting: false,
                productName: @js(old('name', $product->name)),
                baseUnit: '{{ old('unit', $product->unit ?? 'Pcs') }}',
                basePrice: {{ (float) old('price', $product->price) }},
                baseCost: {{ (float) old('cost_price', $product->cost_price ?? 0) }},
                units: @js($initialUnits),

                addUnit() {
                    const factor = 12;
                    const defaultCost = this.baseCost > 0 ? (this.baseCost * factor) : 0;
                    const defaultPrice = this.basePrice > 0 ? Math.round(this.basePrice * factor * 0.95) : 0;
                    this.units.push({
                        id: null,
                        unit_name: '',
                        conversion_factor: factor,
                        cost_price: defaultCost,
                        price: defaultPrice
                    });
                },

                removeUnit(index) {
                    this.units.splice(index, 1);
                },

                updateUnitCostSuggestion(index) {
                    if (this.units[index] && this.baseCost > 0 && (!this.units[index].cost_price || this.units[index].cost_price === 0)) {
                        this.units[index].cost_price = this.baseCost * (this.units[index].conversion_factor || 1);
                    }
                },

                calculateMargin(price, cost) {
                    if (!price || price <= 0) return 0;
                    const c = cost || 0;
                    return (((price - c) / price) * 100).toFixed(1);
                },

                formatRupiah(value) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value || 0);
                }
            };
        }
    </script>
</x-app-layout>