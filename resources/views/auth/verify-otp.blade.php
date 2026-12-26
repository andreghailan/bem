<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP &mdash; {{ $setting->nama_bem ?? 'Website BEM' }}</title>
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
            <div class="text-center mb-6">
                <h1 class="font-display text-2xl font-bold text-neutral-900">Verifikasi OTP</h1>
                <p class="text-neutral-600 text-sm mt-1">Masukkan kode OTP yang dikirim ke email Anda.</p>
            </div>

            @if(session('success'))
                <div role="status" class="mb-4 px-4 py-3 bg-success-50 border border-success-100 text-success-700 rounded-control text-sm">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div role="alert" class="mb-4 px-4 py-3 bg-error-50 border border-error-100 text-error-700 rounded-control text-sm">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <div class="mb-4 p-3 rounded-lg bg-amber-50 border border-amber-200 text-sm text-amber-800" x-data="otpCountdown(@js($expiresAt))">
                <p class="font-medium">Masa berlaku OTP: <span x-text="formatted"></span></p>
                <p class="text-xs mt-1 text-amber-700">Sisa percobaan: {{ $attemptsLeft ?? '-' }}</p>
            </div>

            <form method="POST" action="{{ route('register.otp.verify') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="otp-email" class="form-label">Email</label>
                    <input id="otp-email" type="email" name="email" value="{{ old('email', $email) }}" required class="form-input">
                </div>
                <div>
                    <label for="otp-code" class="form-label">Kode OTP</label>
                    <input id="otp-code" type="text" name="otp" value="{{ old('otp') }}" required maxlength="6" class="form-input" placeholder="6 digit kode OTP">
                </div>
                <button type="submit" class="btn-primary min-h-11 w-full">Verifikasi & Buat Akun</button>
            </form>

            <div class="text-center text-sm text-neutral-600 mt-6">
                <p>Belum menerima OTP?</p>
                <form method="POST" action="{{ route('register.otp.resend') }}" class="mt-2">
                    @csrf
                    <input type="hidden" name="email" value="{{ old('email', $email) }}">
                    <button type="submit" class="min-h-11 text-brand-800 font-semibold hover:text-coral-600">Kirim ulang OTP</button>
                </form>
            </div>
        </div>
    </div>
    @vite(['resources/js/app.js'])
    <script>
        function otpCountdown(expiresAt) {
            return {
                expiresAt: expiresAt ? new Date(expiresAt.replace(' ', 'T')) : null,
                formatted: '-',
                init() {
                    this.tick();
                    setInterval(() => this.tick(), 1000);
                },
                tick() {
                    if (!this.expiresAt || Number.isNaN(this.expiresAt.getTime())) {
                        this.formatted = '-';
                        return;
                    }

                    const diffMs = this.expiresAt.getTime() - Date.now();
                    if (diffMs <= 0) {
                        this.formatted = 'Kedaluwarsa';
                        return;
                    }

                    const totalSec = Math.floor(diffMs / 1000);
                    const min = Math.floor(totalSec / 60);
                    const sec = totalSec % 60;
                    this.formatted = String(min).padStart(2, '0') + ':' + String(sec).padStart(2, '0');
                }
            }
        }
    </script>
</body>
</html>
