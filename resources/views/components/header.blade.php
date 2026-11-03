@props([
    'title'       => '',
    'breadcrumbs' => [],
])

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

    {{-- Right: Actions --}}
    <div class="header__right">
        {{-- Help Center --}}
        <a href="{{ route('help.index') }}" class="header__icon-btn" aria-label="Pusat Bantuan & Panduan" title="Pusat Bantuan & Panduan">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/>
            </svg>
        </a>

        {{-- Notifications (placeholder — Phase 2 will wire to auth) --}}
        <button class="header__icon-btn" aria-label="Notifikasi" title="Notifikasi">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
            </svg>
        </button>

        {{-- User badge --}}
        @auth
            <div class="header__user" role="button" tabindex="0" title="{{ auth()->user()->name }}">
                <div style="width:30px;height:30px;border-radius:50%;background-color:#111111;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:600;color:#fff;flex-shrink:0;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <span class="header__user-name hidden sm:block">{{ auth()->user()->name }}</span>
            </div>
        @endauth
    </div>

</header>
