<x-app-layout title="Buat Transaksi" :breadcrumbs="[
        ['label' => 'Operasional', 'url' => '#'],
        ['label' => 'Transaksi', 'url' => route('sales.index')],
        ['label' => 'Buat']
    ]">

    <form id="saleForm" action="{{ route('sales.store') }}" method="POST" x-data="transactionForm()" class="blur-fade">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            {{-- Kolom Kiri: Detail Item Transaksi --}}
            <div class="lg:col-span-7">
                <div class="card card--padded" style="padding: 16px 20px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 14px; flex-wrap:wrap; gap:8px;">
                        <div>
                            <h2 style="font-size:1.0625rem; font-weight:600; color:var(--color-text-primary);">Transaksi Kasir</h2>
                            <p style="font-size:0.75rem; color:var(--color-text-secondary); margin-top:1px;">Pilih pelanggan dan tentukan item belanja.</p>
                        </div>
                        <div style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
                            <span class="badge" style="background:var(--color-bg-secondary); border:1px solid var(--color-border); font-size:0.6875rem;">F3: + Item</span>
                            <span class="badge" style="background:var(--color-bg-secondary); border:1px solid var(--color-border); font-size:0.6875rem;">F4: Pas</span>
                            <span class="badge" style="background:var(--color-bg-secondary); border:1px solid var(--color-border); font-size:0.6875rem;">F8: Bayar</span>
                        </div>
                    </div>

                    {{-- Data Pelanggan & Tanggal --}}
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 mb-4">
                        <div class="sm:col-span-8 form-group mb-0">
                            <label for="customer_id" class="form-label" style="font-size:0.75rem; margin-bottom:4px;">
                                Pelanggan <span style="font-weight:normal; color:var(--color-text-secondary);">(Opsional)</span>
                            </label>
                            <select name="customer_id" id="customer_id"
                                class="form-input @error('customer_id') form-input--error @enderror"
                                style="padding:6px 10px; font-size:0.8125rem;">
                                <option value="" {{ old('customer_id') ? '' : 'selected' }}>Pelanggan Umum (Walk-in / Non-Member)</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="sm:col-span-4 form-group mb-0">
                            <label for="sale_date" class="form-label form-label--required" style="font-size:0.75rem; margin-bottom:4px;">
                                Tanggal
                            </label>
                            <input type="date" name="sale_date" id="sale_date"
                                value="{{ old('sale_date', date('Y-m-d')) }}"
                                class="form-input @error('sale_date') form-input--error @enderror"
                                style="padding:6px 10px; font-size:0.8125rem;" required>
                            @error('sale_date')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    {{-- Header Daftar Item & Tombol Tambah --}}
                    <div style="border-top: 1px solid var(--color-border); padding-top: 12px; margin-bottom: 10px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                            <span style="font-size:0.875rem; font-weight:600; color:var(--color-text-primary);">Daftar Produk Transaksi</span>
                            <button type="button" @click="addItem()" class="btn btn--secondary btn--sm" style="font-size:0.75rem; padding:4px 10px;">
                                + Tambah Item [F3]
                            </button>
                        </div>

                        {{-- Table Wrapper with internal scroll if many items --}}
                        <div style="max-height: 290px; overflow-y: auto; overflow-x: auto; border: 1px solid var(--color-border); border-radius: 6px;">
                            <table style="width:100%; min-width:540px; text-align: left; border-collapse: collapse;">
                                <thead>
                                    <tr style="background-color: var(--color-bg-secondary); color: var(--color-text-dark); font-size: 0.6875rem; text-transform: uppercase; position: sticky; top: 0; z-index: 1;">
                                        <th style="padding: 8px 10px; font-weight:600; width:38%;">Produk</th>
                                        <th style="padding: 8px 10px; font-weight:600; width:22%;">Satuan Jual</th>
                                        <th style="padding: 8px 10px; font-weight:600; width:15%;">Harga</th>
                                        <th style="padding: 8px 10px; font-weight:600; width:10%;">Qty</th>
                                        <th style="padding: 8px 10px; font-weight:600; width:12%; text-align:right;">Subtotal</th>
                                        <th style="padding: 8px 6px; font-weight:600; width:3%; text-align:center;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(item, index) in items" :key="item.id">
                                        <tr style="border-bottom: 1px solid var(--color-border);">
                                            <td style="padding: 6px 8px;">
                                                <select x-model="item.product_id" :name="'items['+index+'][product_id]'"
                                                    @change="productSelected(index)" class="form-input"
                                                    style="padding:4px 6px; font-size:0.8125rem; width:100%;" required>
                                                    <option value="">-- Pilih Produk --</option>
                                                    @foreach($products as $product)
                                                        <option value="{{ $product->id }}">
                                                            {{ $product->name }} (Stok: {{ $product->stock }} {{ $product->unit ?? 'Pcs' }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td style="padding: 6px 8px;">
                                                <input type="hidden" :name="'items['+index+'][product_unit_id]'"
                                                    :value="item.product_unit_id || ''">
                                                <select x-model="item.selected_unit_key" @change="unitChanged(index)"
                                                    class="form-input" style="padding:4px 6px; font-size:0.75rem; width:100%;"
                                                    :disabled="!item.product_id">
                                                    <template x-for="u in item.available_units" :key="u.key">
                                                        <option :value="u.key" x-text="u.label"></option>
                                                    </template>
                                                </select>
                                                <div style="font-size:0.6875rem; color:var(--color-text-secondary); margin-top:2px;"
                                                    x-show="item.conversion_factor > 1">
                                                    1 <span x-text="item.unit_name"></span> = <span
                                                        x-text="item.conversion_factor"></span> <span
                                                        x-text="item.base_unit"></span>
                                                </div>
                                            </td>
                                            <td style="padding: 6px 8px; font-size:0.8125rem; color:var(--color-text-primary); white-space:nowrap;"
                                                x-text="formatRupiah(item.price)"></td>
                                            <td style="padding: 6px 8px;">
                                                <input type="number" x-model.number="item.quantity"
                                                    :name="'items['+index+'][quantity]'" min="1" :max="item.max_stock"
                                                    @input="updateSubtotal(index)" class="form-input"
                                                    style="padding:4px 6px; font-size:0.8125rem; width:54px;" required>
                                                <div style="font-size:0.6875rem; color:var(--color-text-secondary); margin-top:2px;"
                                                    x-show="item.max_stock > 0">
                                                    Maks: <span x-text="item.max_stock"></span>
                                                </div>
                                            </td>
                                            <td style="padding: 6px 8px; font-size:0.8125rem; font-weight:600; color:var(--color-text-primary); text-align:right; white-space:nowrap;"
                                                x-text="formatRupiah(item.subtotal)"></td>
                                            <td style="padding: 6px 6px; text-align:center;">
                                                <button type="button" @click="removeItem(index)"
                                                    style="color:var(--color-text-secondary); cursor:pointer; display:inline-flex; align-items:center;"
                                                    title="Hapus baris">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <template x-if="items.length === 0">
                            <div style="padding: 20px 14px; text-align: center; color: var(--color-text-secondary); font-size: 0.8125rem; background-color: var(--color-bg-secondary); border: 1px dashed var(--color-border); border-radius: 6px; margin-top: 8px;">
                                Belum ada item produk ditambahkan. Klik tombol <strong>+ Tambah Item [F3]</strong> untuk menambahkan transaksi.
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Ringkasan & Pembayaran Kasir --}}
            <div class="lg:col-span-5">
                <div class="card card--padded" style="padding: 16px 20px;">
                    <h3 style="font-size:1rem; font-weight:600; color:var(--color-text-primary); margin-bottom: 12px;">
                        Ringkasan & Pembayaran
                    </h3>

                    {{-- Rincian Tagihan --}}
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; font-size:0.8125rem;">
                        <span style="color:var(--color-text-secondary);">Subtotal</span>
                        <span style="color:var(--color-text-primary); font-weight:500;"
                            x-text="formatRupiah(totalSubtotal)"></span>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; font-size:0.8125rem;">
                        <span style="color:var(--color-text-secondary);">Diskon (Rp)</span>
                        <input type="number" name="discount" id="discount" x-model.number="discount"
                            @input="calculateGrandTotal()" min="0" class="form-input"
                            style="width: 120px; padding: 4px 8px; font-size: 0.8125rem; text-align: right;"
                            value="{{ old('discount', 0) }}">
                    </div>

                    {{-- Total Akhir Banner --}}
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 14px; background:var(--color-bg-secondary); border:1px solid var(--color-border); border-radius:6px; margin-bottom:14px;">
                        <span style="font-weight:600; font-size:0.875rem; color:var(--color-text-primary);">Total Akhir</span>
                        <span style="font-weight:700; font-size:1.25rem; color:var(--color-text-primary);"
                            x-text="formatRupiah(grandTotal)"></span>
                    </div>

                    {{-- Status & Metode Pembayaran --}}
                    <div class="grid grid-cols-2 gap-3 mb-3">
                        <div class="form-group mb-0">
                            <label for="payment_status" class="form-label form-label--required" style="font-size:0.6875rem; margin-bottom:3px;">
                                Status Pembayaran
                            </label>
                            <select name="payment_status" id="payment_status" x-model="payment_status"
                                @change="if (payment_status === 'Pending') { paid_amount = 0; calculateChange(); }"
                                class="form-input" style="padding:5px 8px; font-size:0.8125rem;" required>
                                <option value="Lunas">Lunas</option>
                                <option value="Pending">Pending / Kasbon</option>
                            </select>
                        </div>
                        <div class="form-group mb-0">
                            <label for="payment_method" class="form-label" style="font-size:0.6875rem; margin-bottom:3px;">
                                Metode
                            </label>
                            <select name="payment_method" id="payment_method" x-model="payment_method"
                                class="form-input" style="padding:5px 8px; font-size:0.8125rem;"
                                :disabled="payment_status === 'Pending'">
                                <option value="Tunai">Tunai (Cash)</option>
                                <option value="Transfer">Transfer Bank</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                        </div>
                    </div>

                    {{-- Kalkulator Pembayaran Kasir Tunai --}}
                    <div x-show="payment_status === 'Lunas' && payment_method === 'Tunai'"
                        style="background: var(--color-bg-secondary); border: 1px solid var(--color-border); border-radius: 6px; padding: 12px; margin-bottom: 14px;">
                        <div style="font-size: 0.75rem; font-weight: 600; color: var(--color-text-primary); margin-bottom: 6px; display: flex; justify-content: space-between; align-items: center;">
                            <span>Uang Diterima (Rp)</span>
                            <span style="font-size: 0.6875rem; font-weight: normal; color: var(--color-text-secondary);">Shortcut: [F4] Uang Pas</span>
                        </div>
                        <input type="number" name="paid_amount" id="paid_amount" x-model.number="paid_amount"
                            @input="calculateChange()" min="0" step="1" class="form-input"
                            style="font-size: 1rem; font-weight: 600; padding: 5px 8px; margin-bottom: 6px;" placeholder="0">

                        {{-- Quick Cash Buttons --}}
                        <div style="display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 8px;">
                            <button type="button" @click="setCash('pas')" class="btn btn--outline btn--sm" style="font-size: 0.6875rem; padding: 2px 7px;">Pas [F4]</button>
                            <button type="button" @click="setCash(10000)" class="btn btn--outline btn--sm" style="font-size: 0.6875rem; padding: 2px 7px;">10rb</button>
                            <button type="button" @click="setCash(20000)" class="btn btn--outline btn--sm" style="font-size: 0.6875rem; padding: 2px 7px;">20rb</button>
                            <button type="button" @click="setCash(50000)" class="btn btn--outline btn--sm" style="font-size: 0.6875rem; padding: 2px 7px;">50rb</button>
                            <button type="button" @click="setCash(100000)" class="btn btn--outline btn--sm" style="font-size: 0.6875rem; padding: 2px 7px;">100rb</button>
                        </div>

                        {{-- Kembalian Kasir --}}
                        <div style="padding: 6px 10px; background: #FFFFFF; border: 1px solid var(--color-border); border-radius: 4px; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 0.6875rem; color: var(--color-text-secondary); text-transform: uppercase;">Kembalian</span>
                            <span style="font-size: 1.125rem; font-weight: 700;"
                                :style="change_amount >= 0 ? 'color: #10B981;' : 'color: #EF4444;'"
                                x-text="formatRupiah(change_amount >= 0 ? change_amount : 0)"></span>
                        </div>
                        <template x-if="change_amount < 0 && paid_amount > 0">
                            <div style="font-size: 0.6875rem; color: #EF4444; margin-top: 4px;">
                                * Uang diterima kurang <span x-text="formatRupiah(Math.abs(change_amount))"></span>
                            </div>
                        </template>
                    </div>

                    {{-- Informasi Non-Tunai / Kasbon --}}
                    <div x-show="payment_status === 'Lunas' && payment_method !== 'Tunai'"
                        style="padding: 8px 10px; background: var(--color-bg-secondary); border: 1px solid var(--color-border); border-radius: 6px; margin-bottom: 14px; font-size: 0.75rem; color: var(--color-text-secondary);">
                        Pembayaran non-tunai (<span x-text="payment_method"></span>) otomatis tercatat lunas penuh sesuai total tagihan.
                    </div>

                    <div x-show="payment_status === 'Pending'"
                        style="padding: 8px 10px; background: var(--color-bg-secondary); border: 1px solid var(--color-border); border-radius: 6px; margin-bottom: 14px; font-size: 0.75rem; color: var(--color-text-secondary);">
                        Transaksi berstatus kasbon akan otomatis dicatat ke dalam Buku Kasbon pelanggan yang dipilih.
                    </div>

                    {{-- Tombol Simpan Transaksi --}}
                    <button type="button" @click="submitForm()" class="btn btn--primary"
                        style="width: 100%; justify-content: center; padding: 10px 16px; font-weight: 600; font-size: 0.875rem;"
                        :disabled="items.length === 0 || submitting">
                        <span x-show="!submitting">Simpan Transaksi [F8]</span>
                        <span x-show="submitting" class="inline-flex items-center gap-1.5" style="display: none;">
                            <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                            Memproses Transaksi...
                        </span>
                    </button>

                    @if($errors->any())
                        <div style="margin-top:12px; padding:10px; background-color:var(--color-bg-secondary); border:1px solid var(--color-border); border-radius:var(--radius-sm); font-size:0.75rem; color:var(--color-text-primary);">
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
    </form>

    <script>
        function transactionForm() {
            return {
                submitting: false,
                catalog: @json($products),
                items: [
                    {
                        id: Date.now(),
                        product_id: '',
                        product_unit_id: null,
                        selected_unit_key: 'base',
                        unit_name: 'Pcs',
                        base_unit: 'Pcs',
                        base_stock: 0,
                        available_units: [],
                        price: 0,
                        quantity: 1,
                        subtotal: 0,
                        max_stock: 0,
                        conversion_factor: 1
                    }
                ],
                discount: {{ old('discount', 0) }},
                totalSubtotal: 0,
                grandTotal: 0,
                payment_status: '{{ old('payment_status', 'Lunas') }}',
                payment_method: '{{ old('payment_method', \App\Models\Setting::get('default_payment_method', 'Tunai')) }}',
                paid_amount: {{ old('paid_amount', 0) }},
                change_amount: 0,

                init() {
                    // Restore previous items if validation redirected back
                    const oldItems = @json(old('items', []));
                    if (Array.isArray(oldItems) && oldItems.length > 0) {
                        this.items = [];
                        oldItems.forEach((oldItem, idx) => {
                            this.addItem();
                            if (oldItem.product_id) {
                                this.items[idx].product_id = parseInt(oldItem.product_id);
                                this.productSelected(idx);
                                if (oldItem.product_unit_id) {
                                    this.items[idx].selected_unit_key = 'unit_' + oldItem.product_unit_id;
                                    this.unitChanged(idx);
                                }
                                if (oldItem.quantity) {
                                    this.items[idx].quantity = parseInt(oldItem.quantity) || 1;
                                    this.updateSubtotal(idx);
                                }
                            }
                        });
                        this.calculateTotal();
                    }

                    // Global Keyboard Shortcuts
                    window.addEventListener('keydown', (e) => {
                        // F3: Tambah Item Manual
                        if (e.key === 'F3') {
                            e.preventDefault();
                            this.addItem();
                        }
                        // F4: Set Uang Pas
                        else if (e.key === 'F4') {
                            e.preventDefault();
                            this.setCash('pas');
                        }
                        // F8: Simpan Transaksi (Bayar)
                        else if (e.key === 'F8') {
                            e.preventDefault();
                            this.submitForm();
                        }
                    });
                },

                addItem() {
                    this.items.push({
                        id: Date.now() + Math.random(),
                        product_id: '',
                        product_unit_id: null,
                        selected_unit_key: 'base',
                        unit_name: 'Pcs',
                        base_unit: 'Pcs',
                        base_stock: 0,
                        available_units: [],
                        price: 0,
                        quantity: 1,
                        subtotal: 0,
                        max_stock: 0,
                        conversion_factor: 1
                    });
                },

                removeItem(index) {
                    this.items.splice(index, 1);
                    this.calculateTotal();
                },

                productSelected(index) {
                    const pId = parseInt(this.items[index].product_id);
                    const prod = this.catalog.find(p => p.id === pId);

                    if (!prod) {
                        this.items[index].price = 0;
                        this.items[index].max_stock = 0;
                        this.items[index].available_units = [];
                        this.items[index].product_unit_id = null;
                        this.items[index].conversion_factor = 1;
                        this.updateSubtotal(index);
                        return;
                    }

                    // Check duplicate for base unit
                    const isDuplicate = this.items.some((item, i) => i !== index && parseInt(item.product_id) === pId && item.product_unit_id === null);
                    if (isDuplicate) {
                        alert('Produk ini sudah ditambahkan dalam satuan dasar. Kuantitas akan digabungkan.');
                        const existingIndex = this.items.findIndex((item, i) => i !== index && parseInt(item.product_id) === pId && item.product_unit_id === null);
                        this.items[existingIndex].quantity = parseInt(this.items[existingIndex].quantity) + 1;
                        this.updateSubtotal(existingIndex);
                        this.removeItem(index);
                        return;
                    }

                    const baseUnitName = prod.unit || 'Pcs';
                    const baseUnit = {
                        key: 'base',
                        id: null,
                        label: baseUnitName + ' (Eceran)',
                        unit_name: baseUnitName,
                        conversion_factor: 1,
                        price: parseFloat(prod.price)
                    };

                    const wholesaleUnits = (prod.units || []).map(u => ({
                        key: 'unit_' + u.id,
                        id: u.id,
                        label: u.unit_name + ' (Isi ' + u.conversion_factor + ' ' + baseUnitName + ')',
                        unit_name: u.unit_name,
                        conversion_factor: parseInt(u.conversion_factor),
                        price: parseFloat(u.price)
                    }));

                    this.items[index].base_stock = parseInt(prod.stock);
                    this.items[index].base_unit = baseUnitName;
                    this.items[index].available_units = [baseUnit, ...wholesaleUnits];
                    this.items[index].selected_unit_key = 'base';
                    this.items[index].unit_name = baseUnitName;
                    this.items[index].product_unit_id = null;
                    this.items[index].conversion_factor = 1;
                    this.items[index].price = baseUnit.price;
                    this.items[index].max_stock = prod.stock;
                    this.items[index].quantity = 1;
                    this.updateSubtotal(index);
                },

                unitChanged(index) {
                    const item = this.items[index];
                    const unit = item.available_units.find(u => u.key === item.selected_unit_key);
                    if (!unit) return;

                    const newMaxStock = Math.floor(item.base_stock / unit.conversion_factor);
                    if (newMaxStock < 1) {
                        alert(`Stok fisik tidak mencukupi untuk kemasan ${unit.unit_name}. Sisa stok fisik hanya ${item.base_stock} ${item.base_unit}, sedangkan 1 ${unit.unit_name} membutuhkan ${unit.conversion_factor} ${item.base_unit}.`);
                        item.selected_unit_key = 'base';
                        this.unitChanged(index);
                        return;
                    }

                    item.product_unit_id = unit.id;
                    item.unit_name = unit.unit_name;
                    item.conversion_factor = unit.conversion_factor;
                    item.price = unit.price;
                    item.max_stock = newMaxStock;

                    if (item.quantity > item.max_stock && item.max_stock > 0) {
                        item.quantity = item.max_stock;
                    }

                    this.updateSubtotal(index);
                },

                updateSubtotal(index) {
                    let qty = parseInt(this.items[index].quantity);
                    if (isNaN(qty) || qty < 1) {
                        qty = 1;
                        this.items[index].quantity = 1;
                    }
                    if (qty > this.items[index].max_stock && this.items[index].max_stock > 0) {
                        alert(`Stok tidak mencukupi. Sisa stok kemasan ini: ${this.items[index].max_stock}`);
                        qty = this.items[index].max_stock;
                        this.items[index].quantity = qty;
                    }

                    this.items[index].subtotal = this.items[index].price * qty;
                    this.calculateTotal();
                },

                calculateTotal() {
                    this.totalSubtotal = this.items.reduce((sum, item) => sum + (item.subtotal || 0), 0);
                    this.calculateGrandTotal();
                },

                calculateGrandTotal() {
                    let disc = parseFloat(this.discount);
                    if (isNaN(disc) || disc < 0) disc = 0;

                    let result = this.totalSubtotal - disc;
                    this.grandTotal = result > 0 ? result : 0;
                    this.calculateChange();
                },

                setCash(val) {
                    if (val === 'pas') {
                        this.paid_amount = this.grandTotal;
                    } else {
                        this.paid_amount = val;
                    }
                    this.calculateChange();
                },

                calculateChange() {
                    let paid = parseFloat(this.paid_amount) || 0;
                    this.change_amount = paid - this.grandTotal;
                },

                formatRupiah(value) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value || 0);
                },

                submitForm() {
                    if (this.items.length === 0) {
                        alert('Tambahkan minimal 1 produk.');
                        return;
                    }

                    for (let i = 0; i < this.items.length; i++) {
                        if (!this.items[i].product_id) {
                            alert('Terdapat item produk yang belum dipilih.');
                            return;
                        }
                    }

                    if (this.payment_status === 'Pending') {
                        this.paid_amount = 0;
                    } else if (this.payment_status === 'Lunas' && this.payment_method !== 'Tunai') {
                        this.paid_amount = this.grandTotal;
                    }

                    if (this.payment_status === 'Lunas' && this.payment_method === 'Tunai' && this.paid_amount > 0 && this.paid_amount < this.grandTotal) {
                        if (!confirm(`Uang tunai diterima (Rp ${new Intl.NumberFormat('id-ID').format(this.paid_amount)}) kurang dari total belanja (${this.formatRupiah(this.grandTotal)}). Lanjutkan transaksi?`)) {
                            return;
                        }
                    }

                    this.submitting = true;
                    document.getElementById('saleForm').submit();
                }
            };
        }
    </script>
</x-app-layout>
