<x-app-layout title="Pusat Bantuan" :breadcrumbs="[
        ['label' => 'Sistem', 'url' => '#'],
        ['label' => 'Bantuan & Panduan']
    ]">

    <div x-data="{
        searchQuery: '',
        activeCategory: 'Semua',
        openFaq: null,
        faqs: @js($faqs),
        shortcuts: @js($shortcuts),

        get filteredFaqs() {
            return this.faqs.filter(faq => {
                const matchesCategory = this.activeCategory === 'Semua' || faq.category === this.activeCategory;
                const query = this.searchQuery.toLowerCase().trim();
                const matchesQuery = !query || 
                    faq.question.toLowerCase().includes(query) || 
                    faq.answer.toLowerCase().includes(query) ||
                    faq.category.toLowerCase().includes(query);
                return matchesCategory && matchesQuery;
            });
        }
    }" class="blur-fade space-y-6">

        {{-- Hero Header with Search --}}
        <div class="relative overflow-hidden bg-neutral-900 text-white rounded-2xl p-6 sm:p-8 shadow-sm">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-neutral-800 text-neutral-300 border border-neutral-700 mb-3">
                    <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                    </svg>
                    <span>Pusat Bantuan & Panduan TAKTIK</span>
                </span>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-white mb-2">
                    Ada yang bisa kami bantu?
                </h1>
                <p class="text-xs sm:text-sm text-neutral-400 mb-5 leading-relaxed">
                    Pelajari cara penggunaan aplikasi, alur kasir POS, buku kasbon pelanggan, pengaturan struk, dan solusi kendala teknis.
                </p>

                {{-- Live Search Input --}}
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-neutral-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                    <input type="text" x-model="searchQuery"
                        class="w-full pl-10 pr-4 py-2.5 bg-neutral-800 border border-neutral-700 text-white rounded-xl text-xs sm:text-sm placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-white/20 focus:border-white transition-all"
                        placeholder="Ketik kata kunci (misal: kasbon, shortcut, grosir, struk)...">
                </div>
            </div>
        </div>

        {{-- Quick Guide Cards --}}
        <div>
            <h2 class="text-xs font-semibold text-neutral-500 uppercase tracking-wider mb-3">Panduan Cepat Modul Utama</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                
                {{-- Kasir POS --}}
                <div class="bg-white border border-neutral-200/80 rounded-xl p-4.5 shadow-xs hover:border-neutral-300 transition-all">
                    <div class="w-9 h-9 rounded-lg bg-neutral-100 flex items-center justify-center text-neutral-900 mb-3">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xs sm:text-sm font-semibold text-neutral-900 mb-1">Kasir & Transaksi POS</h3>
                    <p class="text-[11px] text-neutral-500 leading-relaxed mb-3">
                        Pilih produk, tentukan satuan eceran/grosir, dan gunakan shortcut keyboard kasir cepat.
                    </p>
                    <a href="{{ route('sales.create') }}" class="text-[11px] font-semibold text-neutral-900 hover:underline inline-flex items-center gap-1">
                        <span>Buka Kasir POS</span>
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                    </a>
                </div>

                {{-- Buku Kasbon --}}
                <div class="bg-white border border-neutral-200/80 rounded-xl p-4.5 shadow-xs hover:border-neutral-300 transition-all">
                    <div class="w-9 h-9 rounded-lg bg-neutral-100 flex items-center justify-center text-neutral-900 mb-3">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <h3 class="text-xs sm:text-sm font-semibold text-neutral-900 mb-1">Buku Kasbon Pelanggan</h3>
                    <p class="text-[11px] text-neutral-500 leading-relaxed mb-3">
                        Pantau saldo piutang nota pelanggan dan catat pelunasan atau cicilan secara bertahap.
                    </p>
                    <a href="{{ route('debts.index') }}" class="text-[11px] font-semibold text-neutral-900 hover:underline inline-flex items-center gap-1">
                        <span>Lihat Buku Kasbon</span>
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                    </a>
                </div>

                {{-- Satuan Grosir --}}
                <div class="bg-white border border-neutral-200/80 rounded-xl p-4.5 shadow-xs hover:border-neutral-300 transition-all">
                    <div class="w-9 h-9 rounded-lg bg-neutral-100 flex items-center justify-center text-neutral-900 mb-3">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                    </div>
                    <h3 class="text-xs sm:text-sm font-semibold text-neutral-900 mb-1">Satuan Multi-Kemasan</h3>
                    <p class="text-[11px] text-neutral-500 leading-relaxed mb-3">
                        Daftarkan satuan dus, karton, atau bal pada produk untuk kemudahan penjualan grosir.
                    </p>
                    <a href="{{ route('products.index') }}" class="text-[11px] font-semibold text-neutral-900 hover:underline inline-flex items-center gap-1">
                        <span>Kelola Produk</span>
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                    </a>
                </div>

                {{-- Struk & Pengaturan --}}
                <div class="bg-white border border-neutral-200/80 rounded-xl p-4.5 shadow-xs hover:border-neutral-300 transition-all">
                    <div class="w-9 h-9 rounded-lg bg-neutral-100 flex items-center justify-center text-neutral-900 mb-3">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24-1.076-.672-2.03-1.272-2.829M12 3v13.5m0 0l-3-3m3 3l3-3m5.28 3.829c.24-1.076.672-2.03 1.272-2.829M3.75 19.5h16.5" />
                        </svg>
                    </div>
                    <h3 class="text-xs sm:text-sm font-semibold text-neutral-900 mb-1">Format Struk & Toko</h3>
                    <p class="text-[11px] text-neutral-500 leading-relaxed mb-3">
                        Atur nama toko sembako, telepon, alamat, dan pesan kaki struk pada printer kasir.
                    </p>
                    <a href="{{ route('settings.index') }}" class="text-[11px] font-semibold text-neutral-900 hover:underline inline-flex items-center gap-1">
                        <span>Buka Pengaturan</span>
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- Keyboard Shortcuts Cheatsheet --}}
        <div class="bg-white border border-neutral-200/90 rounded-2xl p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-neutral-100">
                <div>
                    <h2 class="text-sm sm:text-base font-semibold text-neutral-900">Daftar Pintasan Keyboard (Shortcuts)</h2>
                    <p class="text-xs text-neutral-500">Operasikan kasir toko dengan kecepatan maksimal tanpa perlu sering menggunakan mouse.</p>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-mono bg-neutral-100 text-neutral-700 border border-neutral-200">
                    Kasir Cepat
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <template x-for="sc in shortcuts" :key="sc.key">
                    <div class="flex items-center justify-between p-3 rounded-xl border border-neutral-200/80 bg-neutral-50/50 hover:bg-neutral-50 transition-colors">
                        <div>
                            <div class="text-xs font-semibold text-neutral-900" x-text="sc.action"></div>
                            <div class="text-[10px] text-neutral-500" x-text="sc.scope"></div>
                        </div>
                        <kbd class="px-2.5 py-1 text-xs font-mono font-bold text-neutral-900 bg-white border border-neutral-300 rounded-md shadow-2xs"
                            x-text="sc.key"></kbd>
                    </div>
                </template>
            </div>
        </div>

        {{-- FAQ Accordion Section --}}
        <div class="bg-white border border-neutral-200/90 rounded-2xl p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-5 pb-3 border-b border-neutral-100">
                <div>
                    <h2 class="text-sm sm:text-base font-semibold text-neutral-900">Tanya Jawab & Pertanyaan Umum (FAQ)</h2>
                    <p class="text-xs text-neutral-500">Solusi atas pertanyaan yang paling sering dihadapi pengguna.</p>
                </div>

                {{-- Filter Chips --}}
                <div class="flex flex-wrap gap-1.5">
                    <template x-for="cat in ['Semua', 'Transaksi & Kasir POS', 'Buku Kasbon & Piutang', 'Katalog Produk Sembako', 'Struk Thermal & Printer', 'Analitik Bisnis & AI']" :key="cat">
                        <button type="button" @click="activeCategory = cat"
                            :class="activeCategory === cat ? 'bg-neutral-900 text-white font-semibold' : 'bg-neutral-100 text-neutral-600 hover:text-neutral-900 hover:bg-neutral-200/70'"
                            class="px-2.5 py-1 rounded-lg text-[11px] transition-colors cursor-pointer"
                            x-text="cat"></button>
                    </template>
                </div>
            </div>

            {{-- Accordion List --}}
            <div class="space-y-2.5">
                <template x-for="(faq, idx) in filteredFaqs" :key="idx">
                    <div class="border border-neutral-200/80 rounded-xl overflow-hidden transition-all duration-150"
                        :class="openFaq === idx ? 'border-neutral-900 ring-1 ring-neutral-900/10' : 'hover:border-neutral-300'">
                        <button type="button" @click="openFaq = (openFaq === idx ? null : idx)"
                            class="w-full p-4 text-left flex justify-between items-center gap-3 bg-white cursor-pointer select-none">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-full bg-neutral-100 flex items-center justify-center text-[11px] font-bold text-neutral-700 shrink-0"
                                    x-text="idx + 1"></span>
                                <span class="text-xs sm:text-sm font-semibold text-neutral-900" x-text="faq.question"></span>
                            </div>
                            <svg class="w-4 h-4 text-neutral-400 shrink-0 transition-transform duration-200"
                                :class="openFaq === idx ? 'rotate-180 text-neutral-900' : ''"
                                fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div x-show="openFaq === idx" x-collapse x-cloak class="px-4 pb-4 pt-1 bg-neutral-50/60 border-t border-neutral-100">
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-neutral-200 text-neutral-800 mb-2"
                                x-text="faq.category"></span>
                            <p class="text-xs text-neutral-600 leading-relaxed" x-text="faq.answer"></p>
                        </div>
                    </div>
                </template>

                <div x-show="filteredFaqs.length === 0" class="text-center py-8 text-neutral-500 text-xs">
                    Tidak ada artikel bantuan yang cocok dengan pencarian "<span x-text="searchQuery"></span>".
                </div>
            </div>
        </div>

        {{-- Contact Support Card --}}
        <div class="bg-neutral-100/70 border border-neutral-200/90 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-neutral-900 text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-semibold text-neutral-900">Masih membutuhkan bantuan?</h3>
                    <p class="text-[11px] sm:text-xs text-neutral-500">Tim pengembang dan dukungan teknis TAKTIK siap mendampingi operasional toko Anda.</p>
                </div>
            </div>
            <a href="https://wa.me/6281234567890?text=Halo%20Admin%20TAKTIK,%20saya%20membutuhkan%20bantuan%20terkait%20sistem%20toko"
               target="_blank" rel="noopener noreferrer"
               class="btn btn--primary px-4 py-2 text-xs font-semibold rounded-xl inline-flex items-center gap-2 whitespace-nowrap">
                <span>Hubungi Dukungan WhatsApp</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                </svg>
            </a>
        </div>

    </div>

</x-app-layout>

