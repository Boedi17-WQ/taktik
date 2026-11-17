{{--
Sidebar Navigation Component
Design: docs/design-system.md — Sidebar section
Color: Monochrome Override (#000000 background)
--}}

@php
    $nav = [
        'main' => [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
        ],
        'operasional' => [
            ['route' => 'products.index', 'label' => 'Produk', 'icon' => 'box'],
            ['route' => 'categories.index', 'label' => 'Kategori', 'icon' => 'tag'],
            ['route' => 'customers.index', 'label' => 'Pelanggan', 'icon' => 'users'],
            ['route' => 'sales.index', 'label' => 'Transaksi', 'icon' => 'shopping-cart'],
            ['route' => 'debts.index', 'label' => 'Buku Kasbon', 'icon' => 'book-open'],
        ],
        'analitik' => [
            ['route' => 'analytics.index', 'label' => 'Analisis Penjualan', 'icon' => 'chart-bar'],
            ['route' => 'behavior.index', 'label' => 'Analisis Perilaku', 'icon' => 'cpu'],
            ['route' => 'decisions.index', 'label' => 'Pusat Keputusan', 'icon' => 'exclamation-circle'],
            ['route' => 'recommendations.index', 'label' => 'Rekomendasi AI', 'icon' => 'lightbulb'],
            ['route' => 'reports.index', 'label' => 'Laporan', 'icon' => 'document'],
        ],
    ];

    $sectionLabels = [
        'main' => null,
        'operasional' => 'Operasional',
        'analitik' => 'Analitik & AI',
    ];

    if (!function_exists('navIcon')) {
        function navIcon(string $icon): string
        {
            $icons = [
                'grid' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>',
                'box' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>',
                'tag' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>',
                'users' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>',
                'shopping-cart' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>',
                'chart-bar' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>',
                'cpu' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25zm.75-12h9v9h-9v-9z"/>',
                'lightbulb' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18"/>',
                'document' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>',
                'book-open' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>',
                'cog' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
                'question-mark-circle' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/>',
            ];
            return $icons[$icon] ?? '<path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>';
        }
    }

    if (!function_exists('routeExistsAndActive')) {
        function routeExistsAndActive(string $routeName): bool
        {
            try {
                return request()->routeIs($routeName) || request()->routeIs(rtrim($routeName, '.index') . '.*');
            } catch (\Throwable) {
                return false;
            }
        }
    }

    if (!function_exists('routeExistsSafely')) {
        function routeExistsSafely(string $routeName): bool
        {
            try {
                return \Illuminate\Support\Facades\Route::has($routeName);
            } catch (\Throwable) {
                return false;
            }
        }
    }
@endphp

<aside id="app-sidebar" class="sidebar" aria-label="Main navigation">

    {{-- Logo --}}
    <div class="sidebar__logo">
        <style>
            .sidebar-logo {
                width: 100%;
                height: auto;
                object-fit: contain;
                max-width: 90px;
                max-height: 30px;
            }

            @media (min-width: 768px) {
                .sidebar-logo {
                    max-width: 96px;
                    max-height: 32px;
                }
            }
        </style>
        <x-brand-logo background="dark" class="sidebar-logo" />
    </div>

    {{-- Navigation --}}
    <nav class="sidebar__nav" role="navigation">
        @foreach($nav as $section => $items)
            @if(!is_null($sectionLabels[$section]))
                <div class="sidebar__divider"></div>
                <p class="sidebar__section-label">{{ $sectionLabels[$section] }}</p>
            @endif

            @foreach($items as $item)
                @php
                    $isActive = routeExistsAndActive($item['route']);
                    $href = routeExistsSafely($item['route']) ? route($item['route']) : '#';
                @endphp
                <a href="{{ $href }}" class="sidebar__nav-item {{ $isActive ? 'active' : '' }}" @if($isActive)
                aria-current="page" @endif>
                    <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                        aria-hidden="true">
                        {!! navIcon($item['icon']) !!}
                    </svg>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        @endforeach
    </nav>

    {{-- User Info & Logout --}}
    <div class="sidebar__user">
        @auth
            <div class="sidebar__user-info" style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                <div style="display: flex; align-items: center; gap: 8px; min-width: 0; flex: 1;">
                    <div class="sidebar__avatar" style="width: 26px; height: 26px; font-size: 0.75rem;" aria-hidden="true">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="sidebar__user-name" style="font-size: 0.8125rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ auth()->user()->name }}</p>
                        <p class="sidebar__user-role" style="font-size: 0.6875rem;">{{ ucfirst(auth()->user()->role ?? 'admin') }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" id="form-logout" style="margin: 0;">
                    @csrf
                    <button type="button" 
                            class="sidebar__logout" 
                            style="padding: 4px; border-radius: 6px; background: transparent; border: none; font-size: 0.75rem; color: var(--color-sidebar-text); cursor: pointer; display: flex; align-items: center;"
                            onclick="openConfirmationModal('Keluar dari akun?', 'Apakah kamu yakin ingin keluar dari akun TAKTIK? Kamu perlu login kembali untuk mengakses aplikasi.', 'Ya, Logout', 'form-logout', true)" 
                            title="Keluar">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                    </button>
                </form>
            </div>
        @else
            {{-- Guest state: show login link --}}
            <div class="sidebar__user-info">
                <div class="sidebar__avatar" style="width: 26px; height: 26px; font-size: 0.75rem;" aria-hidden="true">?</div>
                <div class="min-w-0">
                    <p class="sidebar__user-name" style="font-size: 0.8125rem;">Tamu</p>
                </div>
            </div>
        @endauth
    </div>

</aside>