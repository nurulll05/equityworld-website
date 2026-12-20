<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\RateLimiter;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Carbon;
use App\Models\JobApplication;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
  
    // 1. PROSES LOGIN
    public function login(Request $request)
    {
        $authContext = $request->input('auth_context') === 'application'
            ? 'application'
            : 'general';

        // Hapus email tersimpan jika Remember Me tidak dicentang.
        if (!$request->boolean('remember')) {
            Cookie::queue(Cookie::forget('remembered_email'));
        }

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email tidak boleh lebih dari 255 karakter.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Format kata sandi tidak valid.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('home')
                ->withErrors($validator)
                ->withInput($request->only('email'))
                ->with('open_auth_modal', 'login')
                ->with('auth_context', $authContext);
        }

        $key = 'login:' . strtolower($request->email)
            . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $minutes = ceil(RateLimiter::availableIn($key) / 60);

            return redirect()->route('home')
                ->withErrors([
                    'email' => "Terlalu banyak percobaan login. Silakan coba kembali dalam {$minutes} menit."
                ])
                ->withInput($request->only('email'))
                ->with('open_auth_modal', 'login')
                ->with('auth_context', $authContext);
        }

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];
    
        if (Auth::validate($credentials)) {

            // Ambil data akun tanpa membuat sesi login baru.
            $user = User::where('email', $request->email)->first();

            // Periksa status akun.
            if (!$user->is_active) {

            $this->logFailedLogin(
                $request,
                'Login ditolak karena akun sedang dinonaktifkan.',
                'Login Ditolak'
            );

            return redirect()->route('home')
                    ->withErrors([
                        'email' => 'Akun kamu sedang dinonaktifkan. Silakan hubungi administrator.'
                    ])
                    ->withInput($request->only('email'))
                    ->with('open_auth_modal', 'login')
                    ->with('auth_context', $authContext);
            }

            // Ambil identitas perangkat dari middleware IdentifyDevice.
            $deviceId = $request->attributes->get('device_id');

            if (!$deviceId) {
                return redirect()->route('home')
                    ->withErrors([
                        'email' => 'Identitas perangkat tidak dapat dikenali. Silakan muat ulang halaman.'
                    ])
                    ->withInput($request->only('email'))
                    ->with('open_auth_modal', 'login')
                    ->with('auth_context', $authContext);
            }

            // Buat hash identitas perangkat.
            $deviceHash = hash('sha256', $deviceId);

            // Periksa apakah akun sedang digunakan perangkat lain.
            $deviceIsActive = $user->active_session_id
                && !hash_equals($user->active_session_id, $deviceHash)
                && $user->active_session_last_activity
                && Carbon::parse($user->active_session_last_activity)
                    ->gt(now()->subMinutes(30));

            if ($deviceIsActive) {

            $this->logFailedLogin(
                $request,
                'Login ditolak karena akun sedang aktif di perangkat lain.',
                'Login Ditolak'
            );
                return redirect()->route('home')
                    ->withErrors([
                        'email' => 'Akun ini sedang aktif di perangkat lain. Silakan logout terlebih dahulu dari perangkat tersebut.'
                    ])
                    ->withInput($request->only('email'))
                    ->with('open_auth_modal', 'login')
                    ->with('auth_context', $authContext);
            }

            // Simpan email jika Remember Me dicentang.
            if ($request->boolean('remember')) {
                Cookie::queue(cookie(
                    'remembered_email',
                    $user->email,
                    60 * 24 * 365,
                    '/',
                    null,
                    $request->isSecure(),
                    true,
                    false,
                    'lax'
                ));
            }

            // Login menggunakan mekanisme Remember Me Laravel.
            Auth::login($user, $request->boolean('remember'));

            RateLimiter::clear($key);

            // Regenerasi sesi cukup satu kali.
            $request->session()->regenerate();

            // Simpan identitas perangkat setelah login.
            $user->active_session_id = $deviceHash;
            $user->active_session_last_activity = now();
            $user->save();

            $user = Auth::user();

            // Catat login hanya untuk role yang dikenali sistem.
            if (in_array($user->role, ['admin', 'hrd', 'pelamar'], true)) {
                AuditLog::create([
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_role' => $user->role,
                    'action' => 'Login',
                    'module' => 'Autentikasi',
                    'description' => 'Berhasil masuk ke dalam sistem.',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);
            }

            if ($user->role === 'pelamar') {

                // Periksa apakah pelamar masih memiliki lamaran aktif.
                $activeApplication = JobApplication::where('user_id', $user->id)
                    ->whereNotIn('status', ['ditolak', 'dibatalkan'])
                    ->latest()
                    ->first();

                // Jika memiliki lamaran aktif, arahkan ke Status Lamaran.
                if ($activeApplication) {
                    $request->session()->forget('url.intended');

                    return redirect()
                        ->route('pelamar.dashboard', ['tab' => 'lamaran'])
                        ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
                }

                // Jika belum memiliki lamaran dan login melalui alur pendaftaran,
                if ($authContext === 'application') {
                    return redirect()->intended(route('careers'))
                        ->with('success', 'Selamat datang, ' . $user->name . '!');
                }

                // Jika login biasa dan belum memiliki lamaran, arahkan ke Beranda.
                $request->session()->forget('url.intended');

                return redirect()->route('home')
                    ->with('success', 'Selamat datang, ' . $user->name . '!');
            }

            if ($user->role === 'hrd') {
                return redirect()->route('hrd.dashboard')
                    ->with('welcome', true);
            }

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang, ' . $user->name . '!');
            }

            $user->active_session_id = null;
            $user->active_session_last_activity = null;
            $user->save();

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home')
                ->withErrors([
                    'email' => 'Role akun belum terdaftar dalam sistem.'
                ])
                ->with('open_auth_modal', 'login')
                ->with('auth_context', $authContext);
        }

        RateLimiter::hit($key, 900);

        // Catat percobaan login yang gagal.
        $this->logFailedLogin(
            $request,
            'Percobaan login gagal karena email atau kata sandi tidak sesuai.'
        );

        if (RateLimiter::tooManyAttempts($key, 3)) {
            return redirect()->route('home')
                ->withErrors([
                    'email' => 'Anda telah salah memasukkan kata sandi sebanyak 3 kali. Login dikunci selama 15 menit.'
                ])
                ->withInput($request->only('email'))
                ->with('open_auth_modal', 'login')
                ->with('auth_context', $authContext);
        }

        return redirect()->route('home')
            ->withErrors([
                'email' => 'Email atau kata sandi tidak sesuai.'
            ])
            ->withInput($request->only('email'))
            ->with('open_auth_modal', 'login')
            ->with('auth_context', $authContext);
    }

    // 2. PROSES REGISTRASI PELAMAR
    public function register(Request $request)
    {
        $authContext = $request->input('auth_context') === 'application'
            ? 'application'
            : 'general';

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'agreement' => 'accepted',
        ]);

        $messages = [
            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Format password tidak valid.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.mixed' => 'Password harus memiliki huruf besar dan kecil.',
            'password.numbers' => 'Password harus memiliki angka.',
            'password.symbols' => 'Password harus memiliki simbol.',
        ];

        $validator->setCustomMessages($messages);

        if ($validator->fails()) {
            return redirect()->route('home')
                ->withErrors($validator)
                ->withInput($request->only('name', 'email', 'phone'))
                ->with('open_auth_modal', 'register')
                ->with('auth_context', $authContext);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'pelamar',
        ]);

        return redirect()->route('home')
            ->with('open_auth_modal', 'login')
            ->with('auth_context', $authContext)
            ->with(
                'success',
                'Registrasi berhasil! Silakan login menggunakan akun yang telah dibuat.'
            );
        }

    // 3. PROSES LOGOUT
    public function logout(Request $request)
    {
        $user = Auth::user();

        // Catat aktivitas logout sebelum sesi dihapus.
        if ($user) {
            AuditLog::create([
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_role' => $user->role,
                'action' => 'Logout',
                'module' => 'Autentikasi',
                'description' => 'Berhasil keluar dari sistem.',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        // Hapus status perangkat aktif jika identitas perangkat cocok.
        $deviceId = $request->attributes->get('device_id');

        if (
            $user &&
            $deviceId &&
            $user->active_session_id &&
            hash_equals(
                $user->active_session_id,
                hash('sha256', $deviceId)
            )
        ) {
            $user->active_session_id = null;
            $user->active_session_last_activity = null;
            $user->save();
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Kamu berhasil logout.');
    }

    // MENCATAT PERCOBAAN LOGIN YANG GAGAL
    private function logFailedLogin(Request $request, string $description, string $action = 'Login Gagal')
    {
        $user = User::where('email', $request->email)->first();

        AuditLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? $request->email,
            'user_role' => $user?->role ?? 'unknown',
            'action' => $action,
            'module' => 'Autentikasi',
            'description' => $description,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }

}