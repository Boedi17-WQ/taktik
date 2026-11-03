<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <title>{{ $title ?? config('app.name', 'TAKTIK') }} — TAKTIK</title>
    <meta name="description" content="Sistem Analisis Penjualan dan Rekomendasi Strategi Bisnis UMKM Berbasis AI">

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    {{-- Vite: compiled CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Page-specific head content --}}
    {{ $head ?? '' }}
</head>
<body>

{{-- App Shell --}}
<div class="app-shell" x-data="appShell()">

    {{-- Mobile Overlay --}}
    <div id="sidebar-overlay"
         class="sidebar-overlay"
         @click="closeSidebar()">
    </div>

    {{-- Sidebar --}}
    <x-sidebar />

    {{-- Main Wrapper --}}
    <div class="main-wrapper">

        {{-- Header --}}
        <x-header :title="$title ?? ''" :breadcrumbs="$breadcrumbs ?? []" />

        {{-- Content Area --}}
        <main class="content-area">

            {{-- Session Flash Messages --}}
            @if(session('success'))
                <div class="alert alert--success mb-4" role="alert">
                    <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert--error mb-4" role="alert">
                    <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert mb-4 bg-neutral-100 border border-neutral-300 text-neutral-800" role="alert">
                    <svg class="w-4 h-4 flex-shrink-0 mt-0.5 text-neutral-700" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                    </svg>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @if(session('info'))
                <div class="alert mb-4 bg-neutral-100 border border-neutral-300 text-neutral-800" role="alert">
                    <svg class="w-4 h-4 flex-shrink-0 mt-0.5 text-neutral-700" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                    </svg>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>

<x-confirmation-modal />

{{-- Page-specific scripts --}}
{{ $scripts ?? '' }}

</body>
</html>
