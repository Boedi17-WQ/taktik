<x-app-layout title="Pengaturan" :breadcrumbs="[
        ['label' => 'Sistem', 'url' => '#'],
        ['label' => 'Pengaturan']
    ]">

    <div x-data="{
        activeTab: '{{ session('tab', 'store') }}',
        storeName: @js(old('store_name', $settings['store_name'] ?? 'TAKTIK TOKO SEMBAKO')),
        storePhone: @js(old('store_phone', $settings['store_phone'] ?? '0812-3456-7890')),
        storeAddress: @js(old('store_address', $settings['store_address'] ?? 'Jl. Raya Pasar Sembako No. 17')),
        receiptFooter: @js(old('receipt_footer', $settings['receipt_footer'] ?? "Terima Kasih Atas Kunjungan Anda!\nBarang yang sudah dibeli tidak dapat ditukar/dikembalikan.")),
        defaultPayment: @js(old('default_payment_method', $settings['default_payment_method'] ?? 'Tunai')),
        showCurrentPw: false,
        showNewPw: false,
        showConfirmPw: false,
    }" class="blur-fade">

        {{-- Page Header --}}
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-4 border-b border-neutral-200">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-neutral-900 text-white">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                    <h1 class="text-xl font-bold tracking-tight text-neutral-900">Pengaturan Sistem</h1>
                </div>
                <p class="text-xs text-neutral-500">Kelola identitas toko, format struk, preferensi kasir POS, dan keamanan akun.</p>
            </div>
            
            <form action="{{ route('settings.clear-cache') }}" method="POST" onsubmit="return confirm('Bersihkan seluruh cache aplikasi dan konfigurasi sistem?')">
                @csrf
                <button type="submit" class="btn btn--outline btn--sm inline-flex items-center gap-1.5 shadow-2xs hover:bg-neutral-100 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span class="text-xs font-medium">Bersihkan Cache</span>
                </button>
            </form>
        </div>

        {{-- Modern Segmented Control / Pill Tabs --}}
        <div class="mb-6">
            <div class="inline-flex p-1 bg-neutral-100 rounded-xl border border-neutral-200/80 gap-1 w-full sm:w-auto overflow-x-auto scrollbar-none">
                <button type="button" @click="activeTab = 'store'"
                    :class="activeTab === 'store' ? 'bg-white text-neutral-900 shadow-xs font-semibold' : 'text-neutral-500 hover:text-neutral-900 font-medium'"
                    class="inline-flex items-center gap-2 px-4 py-2 text-xs sm:text-sm rounded-lg transition-all duration-150 whitespace-nowrap cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.25A2.25 2.25 0 010 18.75V10.5m18 10.5h3.75a2.25 2.25 0 002.25-2.25V10.5M3 10.5l9-7.5 9 7.5M3 10.5V6a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 6v4.5" />
                    </svg>
                    <span>Profil Toko & Struk</span>
                </button>

                <button type="button" @click="activeTab = 'preferences'"
                    :class="activeTab === 'preferences' ? 'bg-white text-neutral-900 shadow-xs font-semibold' : 'text-neutral-500 hover:text-neutral-900 font-medium'"
                    class="inline-flex items-center gap-2 px-4 py-2 text-xs sm:text-sm rounded-lg transition-all duration-150 whitespace-nowrap cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                    </svg>
                    <span>Preferensi Kasir</span>
                </button>

                <button type="button" @click="activeTab = 'security'"
                    :class="activeTab === 'security' ? 'bg-white text-neutral-900 shadow-xs font-semibold' : 'text-neutral-500 hover:text-neutral-900 font-medium'"
                    class="inline-flex items-center gap-2 px-4 py-2 text-xs sm:text-sm rounded-lg transition-all duration-150 whitespace-nowrap cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                    <span>Akun & Keamanan</span>
                </button>

                <button type="button" @click="activeTab = 'system'"
                    :class="activeTab === 'system' ? 'bg-white text-neutral-900 shadow-xs font-semibold' : 'text-neutral-500 hover:text-neutral-900 font-medium'"
                    class="inline-flex items-center gap-2 px-4 py-2 text-xs sm:text-sm rounded-lg transition-all duration-150 whitespace-nowrap cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0H3" />
                    </svg>
                    <span>Informasi Sistem</span>
                </button>
            </div>
        </div>

        {{-- TAB 1: Profil Toko & Struk --}}
        <div x-show="activeTab === 'store'" x-cloak class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            {{-- Form Profil Toko --}}
            <div class="lg:col-span-7">
                <div class="bg-white border border-neutral-200/90 rounded-2xl shadow-xs overflow-hidden" x-data="{ submittingStore: false }">
                    <div class="p-5 sm:p-6 border-b border-neutral-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-sm sm:text-base font-semibold text-neutral-900">Identitas Toko & Format Struk</h2>
                            <p class="text-xs text-neutral-500 mt-0.5">Informasi ini dicetak pada struk belanja thermal dan kop laporan resmi toko.</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-medium bg-neutral-100 text-neutral-700 border border-neutral-200">
                            Live Preview Aktif
                        </span>
                    </div>

                    <form action="{{ route('settings.store.update') }}" method="POST" class="p-5 sm:p-6 space-y-4" @submit="submittingStore = true">
                        @csrf
                        @method('PUT')

                        <x-form-error-summary />

                        <div>
                            <label for="store_name" class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1.5">
                                Nama Toko Sembako <span class="text-neutral-400">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-neutral-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.25A2.25 2.25 0 010 18.75V10.5m18 10.5h3.75a2.25 2.25 0 002.25-2.25V10.5M3 10.5l9-7.5 9 7.5M3 10.5V6a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 6v4.5" />
                                    </svg>
                                </div>
                                <input type="text" name="store_name" id="store_name" x-model="storeName"
                                    class="form-input w-full pl-9 text-sm font-medium rounded-xl border-neutral-200 focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all @error('store_name') border-red-500 @enderror"
                                    placeholder="Contoh: Toko Sembako Berkah" required>
                            </div>
                            @error('store_name')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
                        </div>

                        <div>
                            <label for="store_phone" class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1.5">
                                Nomor Telepon / WhatsApp
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-neutral-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                    </svg>
                                </div>
                                <input type="text" name="store_phone" id="store_phone" x-model="storePhone"
                                    class="form-input w-full pl-9 text-sm font-medium rounded-xl border-neutral-200 focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all @error('store_phone') border-red-500 @enderror"
                                    placeholder="Contoh: 0812-3456-7890">
                            </div>
                            @error('store_phone')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
                        </div>

                        <div>
                            <label for="store_address" class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1.5">
                                Alamat Toko
                            </label>
                            <div class="relative">
                                <div class="absolute top-2.5 left-3 pointer-events-none text-neutral-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                    </svg>
                                </div>
                                <textarea name="store_address" id="store_address" rows="2" x-model="storeAddress"
                                    class="form-input w-full pl-9 text-sm rounded-xl border-neutral-200 focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all @error('store_address') border-red-500 @enderror"
                                    placeholder="Alamat lengkap toko / pasar..."></textarea>
                            </div>
                            @error('store_address')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
                        </div>

                        <div>
                            <label for="receipt_footer" class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1.5">
                                Pesan Kaki / Footer Struk Kasir
                            </label>
                            <div class="relative">
                                <div class="absolute top-2.5 left-3 pointer-events-none text-neutral-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                    </svg>
                                </div>
                                <textarea name="receipt_footer" id="receipt_footer" rows="2" x-model="receiptFooter"
                                    class="form-input w-full pl-9 text-sm rounded-xl border-neutral-200 focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all @error('receipt_footer') border-red-500 @enderror"
                                    placeholder="Ucapan terima kasih atau ketentuan pengembalian barang..."></textarea>
                            </div>
                            <span class="text-[11px] text-neutral-500 mt-1 block">Teks penutup yang otomatis dicetak di bagian paling bawah setiap struk kasir.</span>
                            @error('receipt_footer')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
                        </div>

                        <div class="pt-3 flex justify-end">
                            <button type="submit" class="btn btn--primary px-5 py-2.5 rounded-xl font-medium text-xs sm:text-sm inline-flex items-center gap-2 shadow-xs cursor-pointer" :disabled="submittingStore">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span x-show="!submittingStore">Simpan Profil Toko</span>
                                <span x-show="submittingStore" class="inline-flex items-center gap-1.5" style="display: none;">
                                    <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                    Menyimpan...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Realistic Thermal Receipt Preview with Live Data Binding --}}
            <div class="lg:col-span-5">
                <div class="bg-neutral-100/80 border border-neutral-200/90 rounded-2xl p-5 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-neutral-700">Simulasi Struk Kasir</span>
                        </div>
                        <span class="text-[11px] font-mono bg-white border border-neutral-200 px-2 py-0.5 rounded text-neutral-600">
                            Printer 58mm / 80mm
                        </span>
                    </div>

                    {{-- Thermal Paper Simulation Effect --}}
                    <div class="max-w-[320px] mx-auto">
                        {{-- Printer Feeder Slot --}}
                        <div class="bg-neutral-800 h-2.5 rounded-t-lg mx-6 shadow-inner"></div>

                        {{-- Receipt Paper Container --}}
                        <div class="bg-white rounded-b-xl shadow-md border border-neutral-200/80 p-5 font-mono text-[11px] text-neutral-900 leading-snug select-none relative">
                            
                            {{-- Store Header (Reactive to Alpine.js input) --}}
                            <div class="text-center pb-3 border-b border-dashed border-neutral-400">
                                <div class="font-bold text-sm tracking-wide uppercase" x-text="storeName || 'TAKTIK TOKO SEMBAKO'"></div>
                                <div class="text-[10px] text-neutral-600 mt-0.5" x-text="storeAddress || 'Alamat Toko'"></div>
                                <div class="text-[10px] text-neutral-600" x-text="'Telp: ' + (storePhone || '-')"></div>
                            </div>

                            {{-- Invoice & Cashier Meta --}}
                            <div class="py-2.5 border-b border-dashed border-neutral-400 text-[10px] text-neutral-600 space-y-0.5">
                                <div class="flex justify-between">
                                    <span>No: INV-{{ date('Ymd') }}-7F89</span>
                                    <span>{{ date('d/m/Y H:i') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Kasir: {{ $user->name }}</span>
                                    <span>Umum</span>
                                </div>
                            </div>

                            {{-- Sample Receipt Items --}}
                            <div class="py-2.5 border-b border-dashed border-neutral-400 space-y-1.5">
                                <div>
                                    <div class="flex justify-between font-bold">
                                        <span>Beras Premium 5kg</span>
                                        <span>Rp 78.000</span>
                                    </div>
                                    <div class="text-[10px] text-neutral-500">1 Karung x 78.000</div>
                                </div>
                                <div>
                                    <div class="flex justify-between font-bold">
                                        <span>Minyak Goreng 2L</span>
                                        <span>Rp 34.000</span>
                                    </div>
                                    <div class="text-[10px] text-neutral-500">1 Pouch x 34.000</div>
                                </div>
                            </div>

                            {{-- Calculation Summary --}}
                            <div class="py-2.5 border-b border-dashed border-neutral-400 space-y-1">
                                <div class="flex justify-between text-neutral-600">
                                    <span>Subtotal:</span>
                                    <span>Rp 112.000</span>
                                </div>
                                <div class="flex justify-between font-bold text-xs pt-0.5 text-neutral-950">
                                    <span>TOTAL:</span>
                                    <span>Rp 112.000</span>
                                </div>
                                <div class="flex justify-between text-neutral-600 pt-0.5">
                                    <span x-text="'Bayar (' + defaultPayment + '):'"></span>
                                    <span>Rp 150.000</span>
                                </div>
                                <div class="flex justify-between font-bold text-neutral-900">
                                    <span>Kembalian:</span>
                                    <span>Rp 38.000</span>
                                </div>
                            </div>

                            {{-- Footer / Custom Message (Reactive to Alpine.js input) --}}
                            <div class="pt-3 text-center text-[10px] text-neutral-600 whitespace-pre-line leading-relaxed"
                                x-text="receiptFooter || 'Terima kasih atas kunjungan Anda!'">
                            </div>
                        </div>
                    </div>

                    <p class="text-[11px] text-center text-neutral-500 mt-4">
                        Ketikkan perubahan di formulir sebelah kiri untuk melihat simulasi struk secara real-time.
                    </p>
                </div>
            </div>
        </div>

        {{-- TAB 2: Preferensi Kasir & Operasional --}}
        <div x-show="activeTab === 'preferences'" x-cloak class="max-w-2xl" x-data="{ submittingPrefs: false }">
            <div class="bg-white border border-neutral-200/90 rounded-2xl shadow-xs overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-neutral-100">
                    <h2 class="text-sm sm:text-base font-semibold text-neutral-900">Preferensi Operasional & Kasir</h2>
                    <p class="text-xs text-neutral-500 mt-0.5">Sesuaikan perilaku default kasir POS, peringatan stok sembako, dan kebijakan kasbon.</p>
                </div>

                <form action="{{ route('settings.preferences.update') }}" method="POST" class="p-5 sm:p-6 space-y-5" @submit="submittingPrefs = true">
                    @csrf
                    @method('PUT')

                    <x-form-error-summary />

                    {{-- Visual Card Selector for Default Payment Method --}}
                    <div>
                        <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-2">
                            Metode Pembayaran Default POS <span class="text-neutral-400">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="default_payment_method" value="Tunai" x-model="defaultPayment" class="sr-only">
                                <div :class="defaultPayment === 'Tunai' ? 'border-neutral-900 bg-neutral-900 text-white shadow-xs' : 'border-neutral-200 hover:border-neutral-300 bg-white text-neutral-800'"
                                    class="p-4 rounded-xl border text-center transition-all duration-150">
                                    <div class="flex justify-center mb-1.5">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                                        </svg>
                                    </div>
                                    <div class="text-xs font-semibold">Tunai (Cash)</div>
                                    <div :class="defaultPayment === 'Tunai' ? 'text-neutral-300' : 'text-neutral-500'" class="text-[10px] mt-0.5">Uang fisik kasir</div>
                                </div>
                            </label>

                            <label class="relative cursor-pointer">
                                <input type="radio" name="default_payment_method" value="Transfer" x-model="defaultPayment" class="sr-only">
                                <div :class="defaultPayment === 'Transfer' ? 'border-neutral-900 bg-neutral-900 text-white shadow-xs' : 'border-neutral-200 hover:border-neutral-300 bg-white text-neutral-800'"
                                    class="p-4 rounded-xl border text-center transition-all duration-150">
                                    <div class="flex justify-center mb-1.5">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.5M4.5 21V10.5m15 0H4.5" />
                                        </svg>
                                    </div>
                                    <div class="text-xs font-semibold">Transfer Bank</div>
                                    <div :class="defaultPayment === 'Transfer' ? 'text-neutral-300' : 'text-neutral-500'" class="text-[10px] mt-0.5">BCA / Mandiri / BRI</div>
                                </div>
                            </label>

                            <label class="relative cursor-pointer">
                                <input type="radio" name="default_payment_method" value="QRIS" x-model="defaultPayment" class="sr-only">
                                <div :class="defaultPayment === 'QRIS' ? 'border-neutral-900 bg-neutral-900 text-white shadow-xs' : 'border-neutral-200 hover:border-neutral-300 bg-white text-neutral-800'"
                                    class="p-4 rounded-xl border text-center transition-all duration-150">
                                    <div class="flex justify-center mb-1.5">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM14.625 3.75c-.621 0-1.125.504-1.125 1.125v4.5c0 .621.504 1.125 1.125 1.125h4.5c.621 0 1.125-.504 1.125-1.125v-4.5c0-.621-.504-1.125-1.125-1.125h-4.5zM15 15h.008v.008H15V15zm0 3h.008v.008H15V18zm3-3h.008v.008H18V15zm0 3h.008v.008H18V18zm-6-3h.008v.008H12V15zm0 3h.008v.008H12V18zm6 3h.008v.008H18V21zm-3 0h.008v.008H15V21zm-3 0h.008v.008H12V21z" />
                                        </svg>
                                    </div>
                                    <div class="text-xs font-semibold">QRIS</div>
                                    <div :class="defaultPayment === 'QRIS' ? 'text-neutral-300' : 'text-neutral-500'" class="text-[10px] mt-0.5">Scan QR / e-wallet</div>
                                </div>
                            </label>
                        </div>
                        @error('default_payment_method')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
                    </div>

                    {{-- Stepped Inputs for Thresholds --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl border border-neutral-200 bg-neutral-50/50">
                            <label for="default_min_stock" class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                                Peringatan Stok Menipis <span class="text-neutral-400">*</span>
                            </label>
                            <p class="text-[11px] text-neutral-500 mb-2.5">Batas sisa stok untuk menampilkan label status stok menipis pada katalog produk.</p>
                            <div class="flex items-center gap-2">
                                <input type="number" name="default_min_stock" id="default_min_stock"
                                    value="{{ old('default_min_stock', $settings['default_min_stock'] ?? '5') }}"
                                    min="1" max="1000" class="form-input text-sm font-semibold rounded-lg border-neutral-200 bg-white w-24 text-center" required>
                                <span class="text-xs font-medium text-neutral-600">Unit / Pcs</span>
                            </div>
                            @error('default_min_stock')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
                        </div>

                        <div class="p-4 rounded-xl border border-neutral-200 bg-neutral-50/50">
                            <label for="debt_due_days" class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                                Jatuh Tempo Kasbon <span class="text-neutral-400">*</span>
                            </label>
                            <p class="text-[11px] text-neutral-500 mb-2.5">Standar batas hari pelunasan sebelum kasbon pelanggan dinyatakan lewat jatuh tempo.</p>
                            <div class="flex items-center gap-2">
                                <input type="number" name="debt_due_days" id="debt_due_days"
                                    value="{{ old('debt_due_days', $settings['debt_due_days'] ?? '14') }}"
                                    min="1" max="365" class="form-input text-sm font-semibold rounded-lg border-neutral-200 bg-white w-24 text-center" required>
                                <span class="text-xs font-medium text-neutral-600">Hari Kalender</span>
                            </div>
                            @error('debt_due_days')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    {{-- Currency Info Card --}}
                    <div class="flex items-center justify-between p-4 rounded-xl border border-neutral-200/80 bg-neutral-50">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-neutral-200 flex items-center justify-center font-bold text-xs text-neutral-800">
                                Rp
                            </div>
                            <div>
                                <div class="text-xs font-semibold text-neutral-900">Format Mata Uang & Angka</div>
                                <div class="text-[11px] text-neutral-500">Rupiah Indonesia (IDR) dengan tanda pemisah ribuan titik.</div>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-white border border-neutral-200 text-neutral-800">
                            IDR Standar
                        </span>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="btn btn--primary px-5 py-2.5 rounded-xl font-medium text-xs sm:text-sm inline-flex items-center gap-2 shadow-xs cursor-pointer" :disabled="submittingPrefs">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span x-show="!submittingPrefs">Simpan Preferensi</span>
                            <span x-show="submittingPrefs" class="inline-flex items-center gap-1.5" style="display: none;">
                                <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                Menyimpan...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- TAB 3: Akun & Keamanan --}}
        <div x-show="activeTab === 'security'" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
            
            {{-- Profil Akun --}}
            <div class="bg-white border border-neutral-200/90 rounded-2xl shadow-xs overflow-hidden" x-data="{ submittingProfile: false }">
                <div class="p-5 sm:p-6 border-b border-neutral-100 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-full bg-neutral-900 text-white font-bold text-sm flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div>
                        <h2 class="text-sm sm:text-base font-semibold text-neutral-900">Profil Pengguna</h2>
                        <p class="text-xs text-neutral-500">Informasi identitas akun yang sedang masuk.</p>
                    </div>
                </div>

                <form action="{{ route('settings.profile.update') }}" method="POST" class="p-5 sm:p-6 space-y-4" @submit="submittingProfile = true">
                    @csrf
                    @method('PUT')

                    <x-form-error-summary />

                    <div>
                        <label for="name" class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1.5">
                            Nama Lengkap <span class="text-neutral-400">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                            class="form-input w-full text-sm font-medium rounded-xl border-neutral-200 focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all @error('name') border-red-500 @enderror" required>
                        @error('name')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1.5">
                            Alamat Email Login <span class="text-neutral-400">*</span>
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                            class="form-input w-full text-sm font-medium rounded-xl border-neutral-200 focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all @error('email') border-red-500 @enderror" required>
                        @error('email')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1.5">
                            Hak Akses Sistem
                        </label>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-neutral-50 border border-neutral-200/80">
                            <span class="text-xs text-neutral-600">Peran Akun:</span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-neutral-900 text-white">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                <span>{{ ucfirst($user->role ?? 'Admin') }}</span>
                            </span>
                        </div>
                    </div>

                    <div class="pt-3 flex justify-end">
                        <button type="submit" class="btn btn--primary px-5 py-2.5 rounded-xl font-medium text-xs sm:text-sm inline-flex items-center gap-2 shadow-xs cursor-pointer" :disabled="submittingProfile">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span x-show="!submittingProfile">Simpan Profil Akun</span>
                            <span x-show="submittingProfile" class="inline-flex items-center gap-1.5" style="display: none;">
                                <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                Menyimpan...
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Ganti Password --}}
            <div class="bg-white border border-neutral-200/90 rounded-2xl shadow-xs overflow-hidden" x-data="{ submittingPassword: false }">
                <div class="p-5 sm:p-6 border-b border-neutral-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm sm:text-base font-semibold text-neutral-900">Ubah Kata Sandi</h2>
                        <p class="text-xs text-neutral-500 mt-0.5">Perbarui password akun untuk menjaga keamanan data usaha.</p>
                    </div>
                    <span class="w-8 h-8 rounded-lg bg-neutral-100 flex items-center justify-center text-neutral-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </span>
                </div>

                <form action="{{ route('settings.password.update') }}" method="POST" class="p-5 sm:p-6 space-y-4" @submit="submittingPassword = true">
                    @csrf
                    @method('PUT')

                    <x-form-error-summary />

                    <div>
                        <label for="current_password" class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1.5">
                            Kata Sandi Saat Ini <span class="text-neutral-400">*</span>
                        </label>
                        <div class="relative">
                            <input :type="showCurrentPw ? 'text' : 'password'" name="current_password" id="current_password"
                                class="form-input w-full pr-10 text-sm font-medium rounded-xl border-neutral-200 focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all @error('current_password') border-red-500 @enderror"
                                placeholder="Masukkan sandi saat ini" required>
                            <button type="button" @click="showCurrentPw = !showCurrentPw" class="absolute inset-y-0 right-0 pr-3 flex items-center text-neutral-400 hover:text-neutral-700">
                                <svg x-show="!showCurrentPw" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg x-show="showCurrentPw" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        @error('current_password')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1.5">
                            Kata Sandi Baru <span class="text-neutral-400">*</span>
                        </label>
                        <div class="relative">
                            <input :type="showNewPw ? 'text' : 'password'" name="password" id="password"
                                class="form-input w-full pr-10 text-sm font-medium rounded-xl border-neutral-200 focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all @error('password') border-red-500 @enderror"
                                placeholder="Minimal 8 karakter" required>
                            <button type="button" @click="showNewPw = !showNewPw" class="absolute inset-y-0 right-0 pr-3 flex items-center text-neutral-400 hover:text-neutral-700">
                                <svg x-show="!showNewPw" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg x-show="showNewPw" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        @error('password')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-neutral-700 uppercase tracking-wider mb-1.5">
                            Konfirmasi Kata Sandi Baru <span class="text-neutral-400">*</span>
                        </label>
                        <div class="relative">
                            <input :type="showConfirmPw ? 'text' : 'password'" name="password_confirmation" id="password_confirmation"
                                class="form-input w-full pr-10 text-sm font-medium rounded-xl border-neutral-200 focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all"
                                placeholder="Ketik ulang kata sandi baru" required>
                            <button type="button" @click="showConfirmPw = !showConfirmPw" class="absolute inset-y-0 right-0 pr-3 flex items-center text-neutral-400 hover:text-neutral-700">
                                <svg x-show="!showConfirmPw" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg x-show="showConfirmPw" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="pt-3 flex justify-end">
                        <button type="submit" class="btn btn--primary px-5 py-2.5 rounded-xl font-medium text-xs sm:text-sm inline-flex items-center gap-2 shadow-xs cursor-pointer" :disabled="submittingPassword">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                            <span x-show="!submittingPassword">Perbarui Kata Sandi</span>
                            <span x-show="submittingPassword" class="inline-flex items-center gap-1.5" style="display: none;">
                                <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                Memperbarui...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- TAB 4: Informasi Sistem & Diagnostik --}}
        <div x-show="activeTab === 'system'" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
            
            {{-- Stack Teknis --}}
            <div class="bg-white border border-neutral-200/90 rounded-2xl shadow-xs overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-neutral-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm sm:text-base font-semibold text-neutral-900">Arsitektur & Platform</h2>
                        <p class="text-xs text-neutral-500 mt-0.5">Spesifikasi teknologi yang menjalankan sistem TAKTIK.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Aktif & Optimal</span>
                    </span>
                </div>

                <div class="p-5 sm:p-6 space-y-3">
                    <div class="flex items-center justify-between py-2 border-b border-neutral-100 text-xs sm:text-sm">
                        <span class="text-neutral-500">Nama Aplikasi</span>
                        <span class="font-semibold text-neutral-900">TAKTIK — Sistem Sembako UMKM</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-neutral-100 text-xs sm:text-sm">
                        <span class="text-neutral-500">Laravel Framework</span>
                        <span class="font-mono font-semibold text-neutral-900 bg-neutral-100 px-2 py-0.5 rounded text-xs">v{{ $systemInfo['laravel_version'] }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-neutral-100 text-xs sm:text-sm">
                        <span class="text-neutral-500">PHP Runtime</span>
                        <span class="font-mono font-semibold text-neutral-900 bg-neutral-100 px-2 py-0.5 rounded text-xs">v{{ $systemInfo['php_version'] }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-neutral-100 text-xs sm:text-sm">
                        <span class="text-neutral-500">Database Driver</span>
                        <span class="font-mono font-semibold text-neutral-900 uppercase">{{ $systemInfo['database_driver'] }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-1 text-xs sm:text-sm">
                        <span class="text-neutral-500">Lingkungan Sistem</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-neutral-100 text-neutral-800 border border-neutral-200 uppercase">
                            {{ $systemInfo['environment'] }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Volume Data Bisnis --}}
            <div class="bg-white border border-neutral-200/90 rounded-2xl shadow-xs overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-neutral-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm sm:text-base font-semibold text-neutral-900">Volume Database Toko</h2>
                        <p class="text-xs text-neutral-500 mt-0.5">Statistik jumlah entitas aktif yang tersimpan di sistem.</p>
                    </div>
                    <span class="w-8 h-8 rounded-lg bg-neutral-100 flex items-center justify-center text-neutral-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                        </svg>
                    </span>
                </div>

                <div class="p-5 sm:p-6 space-y-3">
                    <div class="flex items-center justify-between py-2 border-b border-neutral-100 text-xs sm:text-sm">
                        <span class="text-neutral-500">Katalog Produk Sembako</span>
                        <span class="font-bold text-neutral-900">{{ number_format($systemInfo['total_products']) }} Produk</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-neutral-100 text-xs sm:text-sm">
                        <span class="text-neutral-500">Riwayat Transaksi Kasir</span>
                        <span class="font-bold text-neutral-900">{{ number_format($systemInfo['total_sales']) }} Transaksi</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-neutral-100 text-xs sm:text-sm">
                        <span class="text-neutral-500">Pelanggan Terdaftar</span>
                        <span class="font-bold text-neutral-900">{{ number_format($systemInfo['total_customers']) }} Pelanggan</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-neutral-100 text-xs sm:text-sm">
                        <span class="text-neutral-500">Nota Kasbon Belum Lunas</span>
                        <span class="font-bold text-red-600 bg-red-50 border border-red-200 px-2 py-0.5 rounded text-xs">
                            {{ number_format($systemInfo['total_active_debts']) }} Nota Kasbon
                        </span>
                    </div>
                    <div class="flex items-center justify-between pt-1 text-xs sm:text-sm">
                        <span class="text-neutral-500">Enjin Rekomendasi AI</span>
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>Terintegrasi</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>

</x-app-layout>
