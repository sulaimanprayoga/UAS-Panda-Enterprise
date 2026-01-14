<?php

namespace App\Http\Controllers;

use App\Mail\ForgotPasswordMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        // The UI example shows "forgot password" as a panel that slides up from
        // the bottom (not a separate page). We keep /forgot-password for
        // compatibility, but render the same login view and toggle the panel.
        $forgotOpen = (bool) $request->boolean('forgot') || (bool) session('open_forgot', false);
        $prefillEmail = (string) (session('prefill_email') ?? $request->query('email', ''));

        return view('auth.login', compact('forgotOpen', 'prefillEmail'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function showForgot(Request $request)
    {
        $prefillEmail = (string) (session('prefill_email') ?? $request->query('email', ''));
        return redirect()->route('login', ['forgot' => 1, 'email' => $prefillEmail])
            ->with('open_forgot', true);
    }

    public function login(Request $request)
    {
        $username = (string) $request->input('username', '');
        $password = (string) $request->input('password', '');

        // 1. Validasi input kosong
        if (trim($username) === '' || trim($password) === '') {
            return back()->withInput()->withErrors(['general' => 'Email dan password wajib diisi']);
        }

        // 2. Validasi format email
        if (! $this->isValidUsername($username)) {
            return back()->withInput()->withErrors(['general' => 'Email tidak valid atau domain tidak diperbolehkan']);
        }

        // 3. Validasi panjang password
        if (mb_strlen($password) < 8) {
            return back()->withInput()->withErrors(['general' => 'Password minimal 8 karakter']);
        }

        // 4. Cari user
        $user = User::where('email', $username)->first();

        if (! $user) {
            // Email tidak ditemukan → tetap di login, tanpa open_forgot
            return back()->withInput()->withErrors(['general' => 'Email tidak ditemukan']);
        }

        // 5. Cek password
        try {
            $plain = Crypt::decryptString($user->hashed_password);
        } catch (\Throwable $e) {
            // Jika dekripsi gagal → tampilkan error dan buka forgot password
            return back()
                ->withInput()
                ->withErrors(['general' => 'Terjadi kesalahan pada password. Silakan reset password.'])
                ->with('open_forgot', true);
        }

        if (! hash_equals($plain, $password)) {
            // Password salah → buka forgot password otomatis
            return back()
                ->withInput()
                ->withErrors(['general' => 'Password salah'])
                ->with('open_forgot', true);
        }

        // 6. Login berhasil
        Auth::login($user);

        return redirect()->route('admin.dashboard');
    }

    public function register(Request $request)
    {
        $username = (string) $request->input('username', '');
        $password = (string) $request->input('password', '');

        // 1. Validasi input kosong
        if (trim($username) === '' || trim($password) === '') {
            return back()->withInput()->withErrors(['general' => 'Email dan password wajib diisi']);
        }

        // 2. Validasi format username/email
        if (! $this->isValidUsername($username)) {
            return back()->withInput()->withErrors(['general' => 'Email tidak valid']);
        }

        // 3. Validasi panjang password
        if (mb_strlen($password) < 8) {
            return back()->withInput()->withErrors(['general' => 'Password minimal 8 karakter']);
        }

        // 4. Validasi unik email
        if (User::where('email', $username)->exists()) {
            return back()->withInput()->withErrors(['general' => 'Email sudah terdaftar']);
        }

        // 5. Simpan user
        $user = User::create([
            'email' => $username,
            'hashed_password' => Crypt::encryptString($password),
            'created_at' => now(),
            'reset_token' => null,
        ]);

        return redirect()->route('login')
        ->with('success', 'Registrasi berhasil. Silakan login.')
        ->with('prefill_email', $username); // Kirim email untuk prefill

    }


    public function forgot(Request $request)
    {
        $email = (string) $request->input('email', '');

        if (trim($email) === '') {
            return redirect()->route('login', ['forgot' => 1])->withInput()->withErrors(['email' => 'email tidak boleh kosong'])->with('open_forgot', true);
        }

        // Validate email format (and block ganteng.com)
        if (! $this->isValidUsername($email)) {
            return redirect()->route('login', ['forgot' => 1, 'email' => $email])->withInput()->withErrors(['email' => 'Email Anda Salah'])->with('open_forgot', true);
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            return redirect()->route('login', ['forgot' => 1, 'email' => $email])->withInput()->withErrors(['email' => 'Email Anda Salah'])->with('open_forgot', true);
        }

        $otp = (string) random_int(100000, 999999);
        $user->reset_token = $otp;
        $user->save();

        $plainPassword = '[Tidak dapat didecrypt]';
        try {
            $plainPassword = Crypt::decryptString($user->hashed_password);
        } catch (\Throwable $e) {
            // keep fallback text
        }

        // Requirement: SMTP that sends password and OTP from developer email.
        // NOTE: If MAIL_MAILER=log, the email will be written to storage/logs/laravel.log.
        try {
            Mail::to($email)->send(new ForgotPasswordMail($plainPassword, $otp));
        } catch (\Throwable $e) {
            return redirect()->route('login', ['forgot' => 1, 'email' => $email])->withInput()->withErrors([
                'general' => 'Gagal mengirim email. Periksa konfigurasi SMTP Anda (MAIL_*) lalu jalankan: php artisan optimize:clear',
            ])->with('open_forgot', true);
        }

        $mailer = (string) config('mail.default');
        $suffix = $mailer === 'log' ? ' (cek storage/logs/laravel.log)' : ' (cek inbox / spam)';

        return redirect()->route('login', ['forgot' => 1, 'email' => $email])
            ->with('open_forgot', true)
            ->with('success', 'OTP & password telah dikirim ke email Anda' . $suffix . '.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

 private function isValidUsername(string $username): bool
{
    // Bersihkan spasi
    $username = trim($username);

    // Validasi format email
    if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    // Ambil domain email
    $domain = strtolower((string) substr(strrchr($username, '@') ?: '', 1));

    // Validasi domain berdasarkan allowlist
    if (!$this->isAllowedEmailDomain($domain)) {
        return false;
    }

    return true;
}

    private function isAllowedEmailDomain(string $domain): bool
{
    // Daftar domain email yang diperbolehkan
    $allowed = [
        // Google
        'gmail.com', 'googlemail.com',

        // Apple
        'icloud.com', 'me.com', 'mac.com',

        // Microsoft
        'outlook.com', 'hotmail.com', 'live.com', 'msn.com',

        // Yahoo
        'yahoo.com', 'yahoo.co.id', 'yahoo.co.uk', 'ymail.com', 'rocketmail.com',

        // Proton
        'proton.me', 'protonmail.com',

        // Zoho Mail
        'zoho.com', 'zohomail.com',

        // Fastmail
        'fastmail.com', 'fastmail.fm',

        // Tuta (Tutanota)
        'tuta.com', 'tutanota.com', 'tutanota.de',

        // GMX
        'gmx.com', 'gmx.net', 'gmx.de',

        // AOL
        'aol.com',

        // Mail.com
        'mail.com',

        // Yandex
        'yandex.com', 'yandex.ru',
    ];

    // Cek apakah domain ada di allowlist
    return in_array($domain, $allowed, true);

}
}
