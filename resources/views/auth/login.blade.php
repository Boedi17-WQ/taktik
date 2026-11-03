<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <title>Login — TAKTIK</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased min-h-screen flex items-center justify-center p-3 sm:p-6 lg:p-10 bg-[#F4F5F7] font-['Inter',sans-serif]">

    {{-- Main Container Card with Diagonal Split Screen --}}
    <div class="relative w-full max-w-[1040px] min-h-[640px] bg-white rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.1)] overflow-hidden border border-neutral-200/80 flex flex-col lg:flex-row">

        {{-- Desktop Diagonal Black Background Layer --}}
        <div class="hidden lg:block absolute inset-0 z-0 pointer-events-none"
             style="background-color: #000000; clip-path: polygon(0 0, 52% 0, 32% 100%, 0 100%);">
        </div>

        {{-- Mobile Header: Black Panel (< lg) --}}
        <div class="lg:hidden bg-black text-white p-7 sm:p-9 relative z-10" style="clip-path: polygon(0 0, 100% 0, 100% 93%, 0 100%);">
            <div class="mb-5">
                <x-brand-logo background="dark" class="h-8 sm:h-9 w-auto object-contain" />
            </div>
            <h2 class="text-2xl font-extrabold tracking-tight text-white mb-2">WELCOME BACK!</h2>
            <p class="text-xs text-neutral-300 leading-relaxed max-w-sm">Kelola penjualan, pantau perkembangan bisnis, dan temukan strategi terbaik untuk mengembangkan usaha Anda bersama TAKTIK.</p>
        </div>

        {{-- Desktop Left Panel: Branding Area (lg+) --}}
        <div class="hidden lg:flex relative z-10 w-[45%] flex-col justify-between p-10 xl:p-12 text-white bg-transparent pointer-events-auto">
            {{-- Top: Official TAKTIK Brand Logo --}}
            <div class="pt-2">
                <x-brand-logo background="dark" class="h-9 xl:h-10 w-auto object-contain select-none" />
            </div>

            {{-- Middle: Headline & Description (Strictly bounded inside the black safe zone) --}}
            <div class="my-auto py-8 max-w-[280px] xl:max-w-[300px]">
                <h2 class="text-3xl xl:text-4xl font-extrabold tracking-tight text-white leading-tight mb-4">
                    WELCOME<br>BACK!
                </h2>
                <p class="text-sm xl:text-base text-neutral-300 leading-relaxed font-normal">
                    Kelola penjualan, pantau perkembangan bisnis, dan temukan strategi terbaik untuk mengembangkan usaha Anda bersama TAKTIK.
                </p>
            </div>

            {{-- Bottom: Subtitle / System Tagline --}}
            <div class="max-w-[240px] pt-5 border-t border-neutral-800/80">
                <p class="text-xs text-neutral-400 leading-relaxed">
                    Sistem Analisis Penjualan &amp; Rekomendasi Strategi Bisnis UMKM.
                </p>
            </div>
        </div>

        {{-- Right Panel: Login Form (lg: 55% width, centered form on clean white area) --}}
        <div class="relative z-10 w-full lg:w-[55%] lg:ml-auto flex items-center justify-center p-6 sm:p-10 lg:p-12 xl:p-14 bg-transparent"
             x-data="{ showPassword: false, submitting: false }">

            <div class="w-full max-w-[380px] sm:max-w-[400px]">

                {{-- Header Title with Minimalist Accent Bar --}}
                <div class="mb-7">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-neutral-900">Login</h1>
                    <div class="w-8 h-1 bg-black rounded-full mt-2"></div>
                    <p class="text-xs sm:text-sm text-neutral-500 mt-2.5">Masuk ke akun TAKTIK untuk melanjutkan aktivitas bisnis Anda.</p>
                </div>

                {{-- Alert / Error Notification --}}
                @if(session('error'))
                    <div class="mb-5 p-3.5 rounded-xl bg-neutral-100 border border-neutral-200 text-xs sm:text-sm text-neutral-800 flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-neutral-900 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" @submit="submitting = true" class="space-y-5">
                    @csrf

                    {{-- Email Input --}}
                    <div>
                        <label for="email" class="block text-xs font-semibold text-neutral-800 uppercase tracking-wider mb-1.5">
                            Email
                        </label>
                        <div class="relative">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                autocomplete="username"
                                class="w-full h-[52px] pl-4 pr-11 bg-white rounded-xl border @error('email') border-red-500 bg-red-50/20 @else border-neutral-200 @enderror text-neutral-900 placeholder:text-neutral-400 text-sm focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition-all"
                                placeholder="Masukkan alamat email">
                            <div class="absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none text-neutral-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                            </div>
                        </div>
                        @error('email')
                            <p class="text-xs text-red-600 mt-1.5 flex items-center gap-1 font-medium">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Password Input --}}
                    <div>
                        <label for="password" class="block text-xs font-semibold text-neutral-800 uppercase tracking-wider mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required
                                autocomplete="current-password"
                                class="w-full h-[52px] pl-4 pr-11 bg-white rounded-xl border @error('password') border-red-500 bg-red-50/20 @else border-neutral-200 @enderror text-neutral-900 placeholder:text-neutral-400 text-sm focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition-all"
                                placeholder="Masukkan password">
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-neutral-800 transition-colors p-1 cursor-pointer"
                                :title="showPassword ? 'Sembunyikan password' : 'Tampilkan password'">
                                <svg x-show="!showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg x-show="showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" style="display: none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs text-red-600 mt-1.5 flex items-center gap-1 font-medium">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Remember Me Option --}}
                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="w-4 h-4 rounded border-neutral-300 text-black focus:ring-black accent-black cursor-pointer">
                            <span class="text-xs sm:text-sm text-neutral-600 font-normal">Ingat saya</span>
                        </label>
                    </div>

                    {{-- Submit Button --}}
                    <div class="pt-2">
                        <button type="submit"
                            class="w-full h-[52px] bg-black hover:bg-neutral-800 active:scale-[0.99] text-white font-semibold text-sm sm:text-base rounded-xl transition-all duration-150 flex items-center justify-center shadow-sm disabled:opacity-60 cursor-pointer"
                            :disabled="submitting">
                            <span x-show="!submitting" class="tracking-wide">Masuk ke TAKTIK</span>
                            <span x-show="submitting" class="inline-flex items-center gap-2" style="display: none;">
                                <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span>Memproses...</span>
                            </span>
                        </button>
                    </div>
                </form>

                {{-- Copyright note --}}
                <div class="mt-8 text-center">
                    <p class="text-[11px] text-neutral-400">&copy; {{ date('Y') }} TAKTIK — UMKM Business Decision System</p>
                </div>

            </div>
        </div>

    </div>

</body>

</html>
