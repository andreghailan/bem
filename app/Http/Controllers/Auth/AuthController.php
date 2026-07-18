<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    private const OTP_EXPIRE_MINUTES = 10;
    private const OTP_MAX_ATTEMPTS = 5;
    private const OTP_RESEND_COOLDOWN_SECONDS = 60;

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user->hasAnyRole(['super_admin', 'admin', 'kementerian', 'departemen'])) {
                return redirect()->intended(route('dashboard.index'));
            }
            // Public user
            $intended = $request->session()->pull('url.intended', route('portal.index'));
            return redirect($intended);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'angkatan' => ['required', 'string', 'max:20'],
            'prodi' => ['required', 'string', 'max:120'],
            'nim' => ['required', 'string', 'max:50', 'unique:users,nim'],
            'alamat' => ['required', 'string', 'max:1000'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $otp = (string) random_int(100000, 999999);
        $expiresAt = Carbon::now()->addMinutes(self::OTP_EXPIRE_MINUTES);

        DB::table('registration_otps')->updateOrInsert(
            ['email' => $request->email],
            [
                'name' => $request->name,
                'nim' => $request->nim,
                'prodi' => $request->prodi,
                'angkatan' => $request->angkatan,
                'alamat' => $request->alamat,
                'password' => Hash::make($request->password),
                'otp_code' => $otp,
                'attempts_left' => self::OTP_MAX_ATTEMPTS,
                'last_sent_at' => now(),
                'expires_at' => $expiresAt,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        if (!$this->sendOtpEmail($request->email, $otp, $expiresAt)) {
            return back()->withErrors([
                'email' => 'Gagal mengirim OTP ke email. Cek konfigurasi mail server.',
            ])->withInput();
        }

        return redirect()->route('register.otp.form', ['email' => $request->email])
            ->with('success', 'Kode OTP sudah dikirim ke email kamu.');
    }

    public function showVerifyOtp(Request $request)
    {
        $pending = null;
        $email = (string) $request->query('email', '');
        if ($email !== '') {
            $pending = DB::table('registration_otps')->where('email', $email)->first();
        }

        return view('auth.verify-otp', [
            'email' => $email,
            'expiresAt' => $pending?->expires_at,
            'attemptsLeft' => $pending?->attempts_left,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);

        $pending = DB::table('registration_otps')->where('email', $request->email)->first();
        if (!$pending) {
            return back()->withErrors(['otp' => 'Data registrasi tidak ditemukan. Silakan daftar ulang.'])->withInput();
        }

        if ((int) $pending->attempts_left <= 0) {
            return back()->withErrors(['otp' => 'Percobaan OTP sudah habis. Silakan kirim ulang OTP.'])->withInput();
        }

        if (Carbon::parse($pending->expires_at)->isPast()) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang OTP.'])->withInput();
        }

        if ((string) $pending->otp_code !== (string) $request->otp) {
            $remaining = max(0, ((int) $pending->attempts_left) - 1);
            DB::table('registration_otps')->where('email', $request->email)->update([
                'attempts_left' => $remaining,
                'updated_at' => now(),
            ]);

            return back()->withErrors([
                'otp' => $remaining > 0
                    ? "Kode OTP salah. Sisa percobaan: {$remaining}."
                    : 'Kode OTP salah dan percobaan habis. Silakan kirim ulang OTP.',
            ])->withInput();
        }

        $user = User::create([
            'name' => $pending->name,
            'email' => $pending->email,
            'nim' => $pending->nim,
            'prodi' => $pending->prodi,
            'angkatan' => $pending->angkatan,
            'alamat' => $pending->alamat,
            'password' => $pending->password,
            'email_verified_at' => now(),
            'is_public' => true,
        ]);

        $user->assignRole('public');
        DB::table('registration_otps')->where('email', $request->email)->delete();

        Auth::login($user);

        return redirect()->route('portal.index')->with('success', 'Registrasi berhasil, akun kamu sudah aktif.');
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $pending = DB::table('registration_otps')->where('email', $request->email)->first();
        if (!$pending) {
            return back()->withErrors(['email' => 'Data registrasi tidak ditemukan. Silakan daftar ulang.'])->withInput();
        }

        if ($pending->last_sent_at) {
            $cooldownEnds = Carbon::parse($pending->last_sent_at)->addSeconds(self::OTP_RESEND_COOLDOWN_SECONDS);
            if ($cooldownEnds->isFuture()) {
                $wait = now()->diffInSeconds($cooldownEnds);
                return back()->withErrors(['email' => "Tunggu {$wait} detik sebelum kirim ulang OTP."])->withInput();
            }
        }

        $otp = (string) random_int(100000, 999999);
        $expiresAt = Carbon::now()->addMinutes(self::OTP_EXPIRE_MINUTES);

        DB::table('registration_otps')->where('email', $request->email)->update([
            'otp_code' => $otp,
            'attempts_left' => self::OTP_MAX_ATTEMPTS,
            'expires_at' => $expiresAt,
            'last_sent_at' => now(),
            'updated_at' => now(),
        ]);

        if (!$this->sendOtpEmail($request->email, $otp, $expiresAt)) {
            return back()->withErrors(['email' => 'Gagal mengirim OTP ulang. Cek konfigurasi mail server.'])->withInput();
        }

        return redirect()->route('register.otp.form', ['email' => $request->email])
            ->with('success', 'OTP baru sudah dikirim ke email kamu.');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Gagal login via Google. Coba lagi.',
            ]);
        }

        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            $user = User::create([
                'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: 'User Google',
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'email_verified_at' => now(),
                'password' => Hash::make(uniqid('google_', true)),
                'is_public' => true,
            ]);

            $user->assignRole('public');
        } else {
            if (!$user->google_id) {
                $user->google_id = $googleUser->getId();
            }
            if (!$user->email_verified_at) {
                $user->email_verified_at = now();
            }
            $user->save();
        }

        Auth::login($user);

        return redirect()->route('portal.index')->with('success', 'Login Google berhasil.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('portal.index');
    }

    private function sendOtpEmail(string $email, string $otp, Carbon $expiresAt): bool
    {
        try {
            Mail::raw("Kode OTP registrasi kamu: {$otp}. Berlaku sampai {$expiresAt->format('H:i')}.", function ($message) use ($email) {
                $message->to($email)
                    ->subject('Kode OTP Registrasi BEM');
            });

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
