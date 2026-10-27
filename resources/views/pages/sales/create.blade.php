<x-app-layout title="Buat Transaksi" :breadcrumbs="[
    ['label' => 'Operasional', 'url' => '#'],
    ['label' => 'Transaksi', 'url' => route('sales.index')],
    ['label' => 'Buat']
]">

    <div x-data="transactionForm()" class="grid grid-cols-1 xl:grid-cols-3 gap-6 blur-fade">
        
        <div class="xl:col-span-2">
            <div class="card card--padded mb-6">
                <h2 style="font-size:1.125rem; font-weight:600; color:var(--color-text-primary); margin-bottom: 16px;">Detail Transaksi</h2>
                
                <form id="saleForm" action="{{ route('sales.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="form-group">
                            <label for="customer_id" class="form-label form-label--required">Pelanggan</label>
                            <select name="customer_id" id="customer_id" class="form-input @error('customer_id') form-input--error @enderror" required>
                                <option value="">Pilih Pelanggan</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                                @endforeach
                            </select>
                            @error('customer_id')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="sale_date" class="form-label form-label--required">Tanggal</label>
                            <input type="date" name="sale_date" id="sale_date" value="{{ old('sale_date', date('Y-m-d')) }}" class="form-input @error('sale_date') form-input--error @enderror" required>
                            @error('sale_date')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div style="border-top: 1px solid var(--color-border); padding-top: 16px; margin-bottom: 16px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                            <h3 style="font-size:1rem; font-weight:600; color:var(--color-text-primary);">Item Produk</h3>
                            <button type="button" @click="addItem()" class="btn btn--secondary btn--sm">Tambah Item</button>
                        </div>

                        <div style="overflow-x:auto;">
                            <table style="width:100%; text-align: left; border-collapse: collapse;">
                                <thead>
                                    <tr style="background-color: var(--color-bg-secondary); color: var(--color-text-dark); font-size: 0.75rem; text-transform: uppercase;">
                                        <th style="padding: 12px; font-weight:600; width:45%;">Produk</th>
                                        <th style="padding: 12px; font-weight:600; width:20%;">Harga</th>
                                        <th style="padding: 12px; font-weight:600; width:15%;">Qty</th>
                                        <th style="padding: 12px; font-weight:600; width:15%;">Subtotal</th>
                                        <th style="padding: 12px; font-weight:600; width:5%;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(item, index) in items" :key="item.id">
                                        <tr style="border-bottom: 1px solid var(--color-border);">
                                            <td style="padding: 12px;">
                                                <select x-model="item.product_id" :name="'items['+index+'][product_id]'" @change="productSelected(index)" class="form-input" style="padding:6px; font-size:0.875rem;" required>
                                                    <option value="">Pilih Produk</option>
                                                    @foreach($products as $product)
                                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">{{ $product->name }} (Stok: {{ $product->stock }})</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td style="padding: 12px; font-size:0.875rem; color:var(--color-text-primary);" x-text="formatRupiah(item.price)"></td>
                                            <td style="padding: 12px;">
                                                <input type="number" x-model="item.quantity" :name="'items['+index+'][quantity]'" min="1" :max="item.max_stock" @input="updateSubtotal(index)" class="form-input" style="padding:6px; font-size:0.875rem;" required>
                                            </td>
                                            <td style="padding: 12px; font-size:0.875rem; font-weight:500; color:var(--color-text-primary);" x-text="formatRupiah(item.subtotal)"></td>
                                            <td style="padding: 12px; text-align:center;">
                                                <button type="button" @click="removeItem(index)" style="color:var(--color-text-secondary); hover:color:var(--color-text-primary);">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <template x-if="items.length === 0">
                            <div style="padding: 24px; text-align: center; color: var(--color-text-secondary); font-size: 0.875rem; background-color: var(--color-bg-secondary); border-radius: 4px; margin-top: 8px;">
                                Belum ada item produk ditambahkan.
                            </div>
                        </template>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group">
                            <label for="payment_status" class="form-label form-label--required">Status Pembayaran</label>
                            <select name="payment_status" id="payment_status" class="form-input" required>
                                <option value="Lunas">Lunas</option>
                                <option value="Pending">Pending</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="discount" class="form-label">Diskon (Rp)</label>
                            <input type="number" name="discount" id="discount" x-model="discount" @input="calculateGrandTotal()" min="0" class="form-input" value="{{ old('discount', 0) }}">
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="xl:col-span-1">
            <div class="card card--padded" style="position: sticky; top: 24px;">
                <h3 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom: 16px;">Ringkasan Order</h3>
                
                <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:0.875rem;">
                    <span style="color:var(--color-text-secondary);">Subtotal</span>
                    <span style="color:var(--color-text-primary); font-weight:500;" x-text="formatRupiah(totalSubtotal)"></span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:16px; font-size:0.875rem;">
                    <span style="color:var(--color-text-secondary);">Diskon</span>
                    <span style="color:var(--color-text-primary); font-weight:500;">- <span x-text="formatRupiah(discount)"></span></span>
                </div>
                <div style="display:flex; justify-content:space-between; padding-top:16px; border-top:1px solid var(--color-border); margin-bottom:24px;">
                    <span style="font-weight:600; color:var(--color-text-primary);">Total Akhir</span>
                    <span style="font-weight:700; font-size:1.25rem; color:var(--color-text-primary);" x-text="formatRupiah(grandTotal)"></span>
                </div>

                <button type="button" @click="submitForm()" class="btn btn--primary" style="width:100%; justify-content:center;" :disabled="items.length === 0">
                    Simpan Transaksi
                </button>

                @if($errors->any())
                    <div style="margin-top:16px; padding:12px; background-color:var(--color-bg-secondary); border-left:3px solid var(--color-text-primary); font-size:0.75rem; color:var(--color-text-primary);">
                        <ul style="list-style-type:disc; padding-left:16px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function transactionForm() {
            return {
                items: [
                    { id: Date.now(), product_id: '', price: 0, quantity: 1, subtotal: 0, max_stock: 0 }
                ],
                discount: 0,
                totalSubtotal: 0,
                grandTotal: 0,

                addItem() {
                    this.items.push({
                        id: Date.now(),
                        product_id: '',
                        price: 0,
                        quantity: 1,
                        subtotal: 0,
                        max_stock: 0
                    });
                },

                removeItem(index) {
                    this.items.splice(index, 1);
                    this.calculateTotal();
                },

                productSelected(index) {
                    const select = document.querySelector(`select[name="items[${index}][product_id]"]`);
                    if(select && select.value) {
                        // Check for duplicates
                        const isDuplicate = this.items.some((item, i) => i !== index && item.product_id === select.value);
                        if(isDuplicate) {
                            alert('Produk ini sudah ditambahkan. Kuantitas akan digabungkan pada item yang ada.');
                            const existingIndex = this.items.findIndex((item, i) => i !== index && item.product_id === select.value);
                            this.items[existingIndex].quantity = parseInt(this.items[existingIndex].quantity) + 1;
                            this.updateSubtotal(existingIndex);
                            this.removeItem(index);
                            return;
                        }

                        const option = select.options[select.selectedIndex];
                        this.items[index].price = parseFloat(option.dataset.price);
                        this.items[index].max_stock = parseInt(option.dataset.stock);
                        this.updateSubtotal(index);
                    } else {
                        this.items[index].price = 0;
                        this.items[index].max_stock = 0;
                        this.updateSubtotal(index);
                    }
                },

                updateSubtotal(index) {
                    let qty = parseInt(this.items[index].quantity);
                    if(isNaN(qty) || qty < 1) {
                        qty = 1;
                        this.items[index].quantity = 1;
                    }
                    if(qty > this.items[index].max_stock && this.items[index].max_stock > 0) {
                        alert(`Stok tidak mencukupi. Sisa stok: ${this.items[index].max_stock}`);
                        qty = this.items[index].max_stock;
                        this.items[index].quantity = qty;
                    }
                    
                    this.items[index].subtotal = this.items[index].price * qty;
                    this.calculateTotal();
                },

                calculateTotal() {
                    this.totalSubtotal = this.items.reduce((sum, item) => sum + item.subtotal, 0);
                    this.calculateGrandTotal();
                },

                calculateGrandTotal() {
                    let disc = parseFloat(this.discount);
                    if(isNaN(disc) || disc < 0) disc = 0;
                    
                    let result = this.totalSubtotal - disc;
                    this.grandTotal = result > 0 ? result : 0;
                },

                formatRupiah(value) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                },

                submitForm() {
                    if(this.items.length === 0) {
                        alert('Tambahkan minimal 1 produk.');
                        return;
                    }
                    
                    for(let i=0; i<this.items.length; i++) {
                        if(!this.items[i].product_id) {
                            alert('Terdapat item produk yang belum dipilih.');
                            return;
                        }
                    }

                    document.getElementById('saleForm').submit();
                }
            }
        }
    </script>
</x-app-layout>
