<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar &mdash; {{ $setting->nama_bem ?? 'Website BEM' }}</title>
    <meta name="theme-color" content="#252756">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page min-h-screen bg-neutral-50 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="card p-6 sm:p-8 shadow-panel">
            <div class="text-center mb-8">
                <div class="w-14 h-14 bg-brand-800 rounded-xl flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-user-plus text-3xl text-white"></i>
                </div>
                <h1 class="font-display text-2xl font-bold text-neutral-900">Bergabung Sekarang</h1>
                <p class="text-neutral-600 text-sm mt-1">Buat akun untuk kirim aspirasi dengan nama</p>
            </div>

            @if($errors->any())
                <div role="alert" class="mb-4 px-4 py-3 bg-error-50 border border-error-100 text-error-700 rounded-control text-sm">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="register-name" class="form-label">Nama Lengkap</label>
                    <input id="register-name" type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="form-input"
                           placeholder="Masukkan nama Anda">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="register-angkatan" class="form-label">Angkatan</label>
                        <input id="register-angkatan" type="text" name="angkatan" value="{{ old('angkatan') }}" required
                               class="form-input"
                               placeholder="2024">
                    </div>
                    <div>
                        <label for="register-nim" class="form-label">NIM</label>
                        <input id="register-nim" type="text" name="nim" value="{{ old('nim') }}" required
                               class="form-input"
                               placeholder="2310101010">
                    </div>
                </div>
                <div>
                    <label for="register-prodi" class="form-label">Prodi</label>
                    <input id="register-prodi" type="text" name="prodi" value="{{ old('prodi') }}" required
                           class="form-input"
                           placeholder="Teknik Informatika">
                </div>
                <div>
                    <label for="register-alamat" class="form-label">Alamat</label>
                    <textarea id="register-alamat" name="alamat" rows="3" required
                              class="form-input"
                              placeholder="Alamat domisili">{{ old('alamat') }}</textarea>
                </div>
                <div>
                    <label for="register-email" class="form-label">Email</label>
                    <input id="register-email" type="email" name="email" value="{{ old('email') }}" required
                           class="form-input"
                           placeholder="nama@email.com">
                </div>
                <div>
                    <label for="register-password" class="form-label">Kata sandi</label>
                    <input id="register-password" type="password" name="password" required
                           class="form-input"
                           placeholder="Minimal 8 karakter">
                </div>
                <div>
                    <label for="register-password-confirmation" class="form-label">Konfirmasi kata sandi</label>
                    <input id="register-password-confirmation" type="password" name="password_confirmation" required
                           class="form-input"
                           placeholder="Ulangi kata sandi">
                </div>
                <button type="submit" class="btn-primary min-h-11 w-full mt-2">
                    Daftar & Kirim OTP
                </button>
            </form>

            <div class="my-5 flex items-center gap-2">
                <div class="h-px bg-gray-200 flex-1"></div>
                <span class="text-xs text-gray-400">atau</span>
                <div class="h-px bg-gray-200 flex-1"></div>
            </div>
            <a href="{{ route('auth.google.redirect') }}" class="w-full inline-flex items-center justify-center gap-2 py-2.5 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50">
                <i class="fa-brands fa-google text-xl text-red-500"></i>
                Lanjutkan dengan Google
            </a>

            <p class="text-center text-sm text-neutral-600 mt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-amber-600 font-medium hover:text-amber-700">Masuk di sini</a>
            </p>
            <p class="text-center text-sm text-neutral-600 mt-2">
                <a href="{{ route('portal.index') }}" class="inline-flex items-center gap-2 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>Kembali ke Portal</a>
            </p>
        </div>
    </div>
    @vite(['resources/js/app.js'])
</body>
</html>
