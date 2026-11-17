@props([
    'title'       => '',
    'breadcrumbs' => [],
])

@inject('notificationService', 'App\Services\NotificationService')

@php
    $notifications = $notificationService->getNotifications();
    $notifCount = $notifications->count();
@endphp

<header class="app-header" role="banner">

    {{-- Left: Hamburger (mobile) + Breadcrumbs --}}
    <div class="header__left">
        {{-- Mobile hamburger --}}
        <button class="header__hamburger"
                @click="toggleSidebar()"
                aria-label="Toggle navigation"
                aria-expanded="false">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
            </svg>
        </button>

        {{-- Breadcrumbs --}}
        <nav class="header__breadcrumb" aria-label="Breadcrumb">
            <span class="header__breadcrumb-item">Home</span>

            @foreach($breadcrumbs as $crumb)
                <svg class="header__breadcrumb-separator w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
                @if(!$loop->last)
                    <a href="{{ $crumb['url'] ?? '#' }}" class="header__breadcrumb-item hover:underline">
                        {{ $crumb['label'] }}
                    </a>
                @else
                    <span class="header__breadcrumb-current">{{ $crumb['label'] }}</span>
                @endif
            @endforeach

            @if($title && empty($breadcrumbs))
                <svg class="header__breadcrumb-separator w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
                <span class="header__breadcrumb-current">{{ $title }}</span>
            @endif
        </nav>
    </div>

    {{-- Right: Actions with Alpine State for Notifications & Profile Dropdowns --}}
    <div class="header__right" x-data="{ notifOpen: false, profileOpen: false }" @keydown.escape.window="notifOpen = false; profileOpen = false">

        {{-- Notification Bell & Popover --}}
        <div class="relative">
            <button @click="notifOpen = !notifOpen; profileOpen = false" 
                    type="button"
                    class="header__icon-btn relative cursor-pointer" 
                    :class="{ 'bg-neutral-100 text-neutral-900': notifOpen }"
                    aria-label="Pusat Notifikasi" 
                    title="Pusat Notifikasi"
                    :aria-expanded="notifOpen">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                </svg>
                @if($notifCount > 0)
                    <span class="absolute top-1 right-1 flex h-4 min-w-[16px] px-1 items-center justify-center rounded-full bg-black text-white text-[10px] font-bold shadow-xs">
                        {{ $notifCount > 9 ? '9+' : $notifCount }}
                    </span>
                @endif
            </button>

            {{-- Notification Dropdown Popover --}}
            <div x-show="notifOpen" 
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                 @click.outside="notifOpen = false"
                 class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white shadow-2xl border border-neutral-200 overflow-hidden z-50"
                 style="display: none;">
                
                {{-- Popover Header --}}
                <div class="px-4 py-3 border-b border-neutral-100 bg-neutral-50/70 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-neutral-900 uppercase tracking-wider">Notifikasi</span>
                        @if($notifCount > 0)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-neutral-900 text-white">
                                {{ $notifCount }} baru
                            </span>
                        @endif
                    </div>
                    <button type="button" @click="notifOpen = false" class="text-neutral-400 hover:text-neutral-700 text-xs">
                        &times;
                    </button>
                </div>

                {{-- Notification Items List --}}
                <div class="max-h-[360px] overflow-y-auto divide-y divide-neutral-100">
                    @forelse($notifications as $item)
                        <a href="{{ $item['url'] }}" 
                           @click="notifOpen = false"
                           class="flex items-start gap-3 p-3.5 hover:bg-neutral-50/80 transition-colors group">
                            {{-- Icon indicator --}}
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 mt-0.5 {{ $item['type'] === 'danger' ? 'bg-neutral-900 text-white' : ($item['type'] === 'warning' ? 'bg-neutral-100 text-neutral-900 border border-neutral-300' : 'bg-neutral-100 text-neutral-600 border border-neutral-200') }}">
                                @if($item['icon'] === 'exclamation-circle')
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                    </svg>
                                @elseif($item['icon'] === 'archive-box')
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3.75h3.75M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                    </svg>
                                @elseif($item['icon'] === 'banknotes')
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                                    </svg>
                                @else
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.09 1.976 1.052 1.976 2.188V8.25M6.75 9h10.5M6.75 12h10.5m-10.5 3h10.5" />
                                    </svg>
                                @endif
                            </div>

                            {{-- Text & Details --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-1">
                                    <h4 class="text-xs font-bold text-neutral-900 group-hover:text-black transition-colors truncate">
                                        {{ $item['title'] }}
                                    </h4>
                                    <span class="text-[10px] font-semibold px-1.5 py-0.2 rounded bg-neutral-100 text-neutral-700 shrink-0">
                                        {{ $item['badge'] }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-neutral-500 leading-snug mt-0.5 line-clamp-2">
                                    {{ $item['message'] }}
                                </p>
                            </div>
                        </a>
                    @empty
                        {{-- Empty state --}}
                        <div class="p-8 text-center">
                            <div class="w-10 h-10 rounded-full bg-neutral-100 flex items-center justify-center mx-auto mb-2.5 text-neutral-600">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </div>
                            <h4 class="text-xs font-bold text-neutral-900 mb-1">Semua Berjalan Lancar</h4>
                            <p class="text-[11px] text-neutral-500 leading-relaxed max-w-xs mx-auto">
                                Tidak ada notifikasi atau peringatan operasional aktif saat ini.
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- Popover Footer --}}
                <div class="px-4 py-2.5 border-t border-neutral-100 bg-neutral-50/50 flex items-center justify-between text-[11px]">
                    <span class="text-neutral-400">Notifikasi otomatis sistem</span>
                    <a href="{{ route('dashboard') }}" class="font-medium text-neutral-800 hover:text-black hover:underline">
                        Lihat Dashboard &rarr;
                    </a>
                </div>
            </div>
        </div>

        {{-- User Profile Dropdown --}}
        @auth
            <div class="relative">
                <button @click="profileOpen = !profileOpen; notifOpen = false" 
                        type="button"
                        class="header__user cursor-pointer group select-none transition-all duration-150"
                        :class="{ 'bg-neutral-100': profileOpen }"
                        title="{{ auth()->user()->name }}"
                        :aria-expanded="profileOpen">
                    <div style="width:30px;height:30px;border-radius:50%;background-color:#111111;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:600;color:#fff;flex-shrink:0;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="header__user-name hidden sm:block">{{ auth()->user()->name }}</span>
                    <svg class="w-3.5 h-3.5 text-neutral-400 group-hover:text-neutral-700 transition-transform duration-150 ml-0.5"
                         :class="{ 'rotate-180': profileOpen }"
                         fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>

                {{-- Profile Dropdown Popover --}}
                <div x-show="profileOpen" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                     @click.outside="profileOpen = false"
                     class="absolute right-0 mt-2 w-64 rounded-2xl bg-white shadow-2xl border border-neutral-200 overflow-hidden z-50 py-1.5"
                     style="display: none;">
                    
                    {{-- Account Header Card --}}
                    <div class="px-4 py-3 border-b border-neutral-100 bg-neutral-50/60">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-full bg-black text-white flex items-center justify-center font-bold text-sm shrink-0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-neutral-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-neutral-500 truncate">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-neutral-100 text-neutral-700 border border-neutral-200">
                                {{ ucfirst(auth()->user()->role ?? 'Administrator') }}
                            </span>
                            <span class="text-[10px] text-neutral-400">TAKTIK POS</span>
                        </div>
                    </div>

                    {{-- Menu Items --}}
                    <div class="py-1">
                        {{-- Pengaturan Sistem --}}
                        <a href="{{ route('settings.index') }}" 
                           @click="profileOpen = false"
                           class="flex items-center gap-3 px-4 py-2.5 text-xs text-neutral-700 hover:bg-neutral-100 hover:text-black transition-colors group">
                            <div class="w-7 h-7 rounded-lg bg-neutral-100 group-hover:bg-neutral-200 flex items-center justify-center text-neutral-600 group-hover:text-black transition-colors shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1 text-left min-w-0">
                                <span class="font-semibold text-neutral-900 block truncate">Pengaturan Sistem</span>
                                <span class="text-[10px] text-neutral-400 block -mt-0.5">Identitas toko &amp; preferensi</span>
                            </div>
                        </a>

                        {{-- Pusat Bantuan --}}
                        <a href="{{ route('help.index') }}" 
                           @click="profileOpen = false"
                           class="flex items-center gap-3 px-4 py-2.5 text-xs text-neutral-700 hover:bg-neutral-100 hover:text-black transition-colors group">
                            <div class="w-7 h-7 rounded-lg bg-neutral-100 group-hover:bg-neutral-200 flex items-center justify-center text-neutral-600 group-hover:text-black transition-colors shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/>
                                </svg>
                            </div>
                            <div class="flex-1 text-left min-w-0">
                                <span class="font-semibold text-neutral-900 block truncate">Pusat Bantuan</span>
                                <span class="text-[10px] text-neutral-400 block -mt-0.5">Panduan &amp; dokumentasi</span>
                            </div>
                        </a>
                    </div>

                    {{-- Divider --}}
                    <div class="border-t border-neutral-100 my-1"></div>

                    {{-- Logout Action --}}
                    <div class="px-1.5 py-0.5">
                        <button type="button" 
                                onclick="openConfirmationModal('Keluar dari akun?', 'Apakah kamu yakin ingin keluar dari akun TAKTIK? Kamu perlu login kembali untuk mengakses aplikasi.', 'Ya, Logout', 'form-logout-header', true)"
                                class="w-full flex items-center gap-3 px-3 py-2 text-xs text-neutral-600 hover:text-red-600 hover:bg-red-50/80 rounded-xl transition-colors cursor-pointer text-left group">
                            <div class="w-7 h-7 rounded-lg bg-neutral-50 group-hover:bg-red-100/50 flex items-center justify-center text-neutral-400 group-hover:text-red-600 transition-colors shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                </svg>
                            </div>
                            <span class="font-semibold text-neutral-700 group-hover:text-red-600 transition-colors">Keluar dari Akun</span>
                        </button>
                        <form method="POST" action="{{ route('logout') }}" id="form-logout-header" style="display: none;">
                            @csrf
                        </form>
                    </div>

                </div>
            </div>
        @endauth
    </div>

</header>
