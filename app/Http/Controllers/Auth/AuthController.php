<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use App\Models\AuditLog;
use App\Models\JobApplication;

class AuthController extends Controller
{
    // =====================================================
    // 1. PROSES LOGIN
    // =====================================================

    public function login(Request $request)
    {
        $authContext = $request->input('auth_context') === 'application'
            ? 'application'
            : 'general';

        // VALIDASI INPUT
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

        // RATE LIMITER
        $key = 'login:' . strtolower($request->email)
            . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {

            $minutes = ceil(
                RateLimiter::availableIn($key) / 60
            );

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

        // =================================================
        // PEMERIKSAAN KREDENSIAL
        // =================================================

        if (Auth::validate($credentials)) {

            $user = User::where('email', $request->email)
                ->first();

            if (!$user) {

                RateLimiter::hit($key, 900);

                return redirect()->route('home')
                    ->withErrors([
                        'email' => 'Akun tidak ditemukan.'
                    ])
                    ->with('open_auth_modal', 'login')
                    ->with('auth_context', $authContext);
            }

            // ---------------------------------------------
            // PERIKSA STATUS AKUN
            // ---------------------------------------------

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

            // ---------------------------------------------
            // IDENTIFIKASI PERANGKAT
            // ---------------------------------------------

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
            $deviceHash = hash('sha256', (string) $deviceId);

            // ---------------------------------------------
            // PERIKSA SINGLE DEVICE LOGIN
            // ---------------------------------------------

            $deviceIsActive = $user->active_session_id
                && !hash_equals(
                    (string) $user->active_session_id,
                    $deviceHash
                )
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

            // ---------------------------------------------
            // PROSES LOGIN
            // ---------------------------------------------

            Auth::login(
                $user,
                $request->boolean('remember')
            );

            RateLimiter::clear($key);

            // Regenerasi session untuk keamanan.
            $request->session()->regenerate();

            // Simpan hash identitas perangkat setelah login.
            $user->active_session_id = $deviceHash;

            $user->active_session_last_activity = now();

            $user->save();

            $user = Auth::user();

            // ---------------------------------------------
            // CATAT AKTIVITAS LOGIN
            // ---------------------------------------------

            if (in_array($user->role, [
                'admin',
                'hrd',
                'pelamar'
            ], true)) {

                $this->writeAuditLog([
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

            // =================================================
            // REDIRECT BERDASARKAN ROLE
            // =================================================

            // ROLE PELAMAR
            if ($user->role === 'pelamar') {

                $activeApplication = JobApplication::where(
                    'user_id',
                    $user->id
                )
                    ->whereNotIn('status', [
                        'ditolak',
                        'dibatalkan'
                    ])
                    ->latest()
                    ->first();

                if ($activeApplication) {

                    $request->session()->forget('url.intended');

                    return redirect()
                        ->route('pelamar.dashboard', [
                            'tab' => 'lamaran'
                        ])
                        ->with(
                            'success',
                            'Selamat datang kembali, ' . $user->name . '!'
                        );
                }

                if ($authContext === 'application') {

                    return redirect()->intended(
                        route('careers')
                    )->with(
                        'success',
                        'Selamat datang, ' . $user->name . '!'
                    );
                }

                $request->session()->forget('url.intended');

                return redirect()->route('home')
                    ->with(
                        'success',
                        'Selamat datang, ' . $user->name . '!'
                    );
            }

            // ROLE HRD
            if ($user->role === 'hrd') {

                return redirect()->route('hrd.dashboard')
                    ->with(
                        'success',
                        'Selamat datang, ' . $user->name . '!'
                    );
            }

            // ROLE ADMIN
            if ($user->role === 'admin') {

                return redirect()->route('admin.dashboard')
                    ->with(
                        'success',
                        'Selamat datang, ' . $user->name . '!'
                    );
            }

            // ROLE TIDAK DIKENALI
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

        // =================================================
        // LOGIN GAGAL
        // =================================================

        RateLimiter::hit($key, 900);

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


    // =====================================================
    // 2. PROSES REGISTRASI PELAMAR
    // =====================================================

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
                ->withInput(
                    $request->only('name', 'email', 'phone')
                )
                ->with('open_auth_modal', 'register')
                ->with('auth_context', $authContext);
        }

        User::create([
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


    // =====================================================
    // 3. PROSES LOGOUT
    // =====================================================

    public function logout(Request $request)
    {
        $user = Auth::user();

        // Simpan ID session sebelum session dihapus.
        $currentSessionId = (string) $request->session()->getId();

        // Ambil identitas perangkat dari middleware.
        $deviceId = $request->attributes->get('device_id');

        $deviceHash = $deviceId
            ? hash('sha256', (string) $deviceId)
            : null;

        // -------------------------------------------------
        // A. CATAT AKTIVITAS LOGOUT
        // -------------------------------------------------

        if ($user) {

            $this->writeAuditLog([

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

        // -------------------------------------------------
        // B. HAPUS SINGLE DEVICE SESSION
        // -------------------------------------------------

        if ($user) {

            try {

                // Ambil data terbaru dari database.
                $user->refresh();

                $activeSessionId = (string) (
                    $user->active_session_id ?? ''
                );

                // Periksa apakah identitas perangkat cocok.
                $matchesDevice = $deviceHash !== null
                    && $activeSessionId !== ''
                    && hash_equals(
                        $activeSessionId,
                        $deviceHash
                    );

                // Kompatibilitas dengan session lama
                // yang sebelumnya menyimpan ID session.
                $matchesLegacySession = $activeSessionId !== ''
                    && $currentSessionId !== ''
                    && hash_equals(
                        $activeSessionId,
                        $currentSessionId
                    );

                if ($matchesDevice || $matchesLegacySession) {

                    $user->active_session_id = null;

                    $user->active_session_last_activity = null;

                    $user->save();
                }

            } catch (\Throwable $e) {

                // Kegagalan penghapusan penanda session
                // tidak boleh menghentikan proses logout.
                report($e);
            }
        }

        // -------------------------------------------------
        // C. LOGOUT AUTHENTICATION
        // -------------------------------------------------

        Auth::logout();

        // -------------------------------------------------
        // D. HAPUS SESSION LAMA
        // -------------------------------------------------

        try {

            $request->session()->invalidate();

            $request->session()->regenerateToken();

        } catch (\Throwable $e) {

            report($e);
        }

        // -------------------------------------------------
        // E. KEMBALI KE HALAMAN UTAMA
        // -------------------------------------------------

        return redirect()->route('home')
            ->with(
                'success',
                'Kamu berhasil logout.'
            );
    }


    // =====================================================
    // 4. MENYIMPAN AUDIT LOG SECARA AMAN
    // =====================================================

    /**
     * Pencatatan audit tidak boleh menggagalkan proses login
     * maupun logout apabila tabel atau koneksi database bermasalah.
     */
    private function writeAuditLog(array $data): bool
    {
        try {

            AuditLog::create($data);

            return true;

        } catch (\Throwable $e) {

            // Simpan informasi error ke log Laravel.
            // Proses autentikasi tetap dilanjutkan.
            report($e);

            return false;
        }
    }


    // =====================================================
    // 5. MENCATAT PERCOBAAN LOGIN GAGAL
    // =====================================================

    private function logFailedLogin(
        Request $request,
        string $description,
        string $action = 'Login Gagal'
    ) {

        try {

            $user = User::where(
                'email',
                $request->email
            )->first();

            $this->writeAuditLog([

                'user_id' => $user?->id,

                'user_name' => $user?->name ?? $request->email,

                'user_role' => $user?->role ?? 'unknown',

                'action' => $action,

                'module' => 'Autentikasi',

                'description' => $description,

                'ip_address' => $request->ip(),

                'user_agent' => $request->userAgent(),

            ]);

        } catch (\Throwable $e) {

            report($e);
        }
    }
}