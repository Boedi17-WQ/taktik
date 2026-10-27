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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased"
    style="background-color: var(--color-page-bg); display: flex; align-items: center; justify-content: center; min-height: 100vh;">

    <div class="anim-fade-up" style="width: 100%; max-width: 400px; padding: 24px;">

        {{-- Logo & Header --}}
        <div style="text-align: center; margin-bottom: 32px;">
            <div style="display: flex; justify-content: center; margin-bottom: 24px;">
                <style>
                    .login-logo {
                        width: 100%;
                        height: auto;
                        object-fit: contain;
                        max-width: 150px;
                        max-height: 60px;
                    }

                    @media (min-width: 768px) {
                        .login-logo {
                            max-width: 150px;
                            max-height: 80px;
                        }
                    }
                </style>
                <x-brand-logo background="light" class="login-logo" />
            </div>
            <h1 style="font-size: 1.5rem; font-weight: 600; color: #111111; margin-bottom: 4px;">Selamat Datang</h1>
            <p style="font-size: 0.875rem; color: #737373;">Silakan masuk ke akun Anda</p>
        </div>

        {{-- Login Card --}}
        <div class="card" style="padding: 32px;">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email Input --}}
                <div class="form-group">
                    <label for="email" class="form-label form-label--required">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        autocomplete="username" class="form-input @error('email') form-input--error @enderror"
                        placeholder="admin@umkm.ai">
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Password Input --}}
                <div class="form-group" style="margin-top: 16px;">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label for="password" class="form-label form-label--required"
                            style="margin-bottom:0;">Password</label>
                        {{-- Optional: Forgot Password Link --}}
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="form-input @error('password') form-input--error @enderror" placeholder="••••••••">
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div style="display: flex; align-items: center; margin-top: 16px; margin-bottom: 24px;">
                    <input id="remember_me" type="checkbox" name="remember"
                        style="width: 16px; height: 16px; border-radius: 4px; border: 1px solid #E5E5E5; accent-color: #111111; cursor: pointer;">
                    <label for="remember_me"
                        style="margin-left: 8px; font-size: 0.875rem; color: #737373; cursor: pointer;">
                        Ingat saya
                    </label>
                </div>

                {{-- Submit Button --}}
                <button type="submit" class="btn btn--primary" style="width: 100%; height: 44px; font-size: 0.9375rem;">
                    Masuk
                </button>
            </form>
        </div>

        {{-- Footer text --}}
        <div style="text-align: center; margin-top: 24px; font-size: 0.75rem; color: #A3A3A3;">
            &copy; {{ date('Y') }} Sistem Analisis Penjualan UMKM
        </div>
    </div>

</body>

</html>