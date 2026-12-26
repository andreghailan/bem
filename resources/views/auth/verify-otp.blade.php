<!DOCTYPE html>
<html lang="id">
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
</head>
<body class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-50 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Verifikasi OTP</h1>
                <p class="text-gray-500 text-sm mt-1">Masukkan kode OTP yang dikirim ke email kamu.</p>
            </div>

            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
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
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $email) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kode OTP</label>
                    <input type="text" name="otp" value="{{ old('otp') }}" required maxlength="6" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none transition text-sm" placeholder="6 digit kode OTP">
                </div>
                <button type="submit" class="w-full py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-xl transition-colors text-sm">Verifikasi & Buat Akun</button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Belum terima OTP?
                <form method="POST" action="{{ route('register.otp.resend') }}" class="mt-2">
                    @csrf
                    <input type="hidden" name="email" value="{{ old('email', $email) }}">
                    <button type="submit" class="text-amber-600 font-medium hover:text-amber-700">Kirim ulang OTP</button>
                </form>
            </p>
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
