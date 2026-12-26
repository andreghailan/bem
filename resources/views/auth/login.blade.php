<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk &mdash; {{ $setting->nama_bem ?? 'Website BEM' }}</title>
    <meta name="theme-color" content="#252756">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page min-h-screen bg-neutral-50 flex items-center justify-center p-4" x-data>
    <div class="w-full max-w-md">
        <!-- Card -->
        <div class="card p-6 sm:p-8 shadow-panel">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="w-14 h-14 bg-brand-800 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-right-to-bracket text-3xl text-white"></i>
                </div>
                <h1 class="font-display text-2xl font-bold text-neutral-900">Selamat Datang</h1>
                <p class="text-neutral-600 text-sm mt-1">Masuk ke akun {{ $setting->nama_bem ?? 'Website BEM' }} Anda</p>
            </div>

            @if($errors->any())
                <div role="alert" class="mb-4 px-4 py-3 bg-error-50 border border-error-100 text-error-700 rounded-control text-sm">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="login-email" class="form-label">Email</label>
                    <input id="login-email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="form-input"
                           placeholder="nama@email.com">
                </div>
                <div>
                    <label for="login-password" class="form-label">Kata sandi</label>
                    <input id="login-password" type="password" name="password" required
                           class="form-input"
                           placeholder="Masukkan kata sandi">
                </div>
                <div class="flex items-center justify-between">
                    <label for="remember-me" class="flex items-center gap-2 text-sm text-neutral-600 cursor-pointer">
                        <input id="remember-me" type="checkbox" name="remember" class="w-4 h-4 rounded border-neutral-300 accent-brand-800">
                        Ingat saya
                    </label>
                </div>
                <button type="submit" class="btn-primary min-h-11 w-full">
                    Masuk
                </button>
            </form>

            <div class="my-5 flex items-center gap-2">
                <div class="h-px bg-gray-200 flex-1"></div>
                <span class="text-xs text-gray-400">atau</span>
                <div class="h-px bg-gray-200 flex-1"></div>
            </div>
            <a href="{{ route('auth.google.redirect') }}" class="btn-secondary min-h-11 w-full">
                <i class="fa-brands fa-google text-xl text-red-500"></i>
                Masuk dengan Google
            </a>

            <p class="text-center text-sm text-neutral-600 mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-brand-800 font-semibold hover:text-coral-600">Daftar sekarang</a>
            </p>
            <p class="text-center text-sm text-neutral-600 mt-2">
                <a href="{{ route('portal.index') }}" class="inline-flex items-center gap-2 text-amber-600 hover:text-amber-700"><i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>Kembali ke Portal Publik</a>
            </p>
        </div>
    </div>
    @vite(['resources/js/app.js'])
</body>
</html>
