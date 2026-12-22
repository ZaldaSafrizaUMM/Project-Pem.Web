<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 10 - AUTHENTICATION & PROFILE CONTROLLER (SHIFT)
 * // WEEK 10 - TASK 01: Move CRUD & Auth Logic into Controller & Routing
 * Mengelola Sign In multi-peran (Pelanggan, Mitra, Admin), Sign Up Publik,
 * Profil Akun (/profile), serta Logout di satu Controller terpusat.
 * =========================================================================
 */

namespace App\Http\Controllers;

use App\Models\MitraApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Mengambil data pengguna yang sedang login dari session Laravel / Auth guard.
     */
    private function currentAuthUser(): ?array
    {
        $authUser = session('shift_auth_user');
        if ($authUser && is_array($authUser)) {
            return $authUser;
        }

        if (Auth::check()) {
            $u = Auth::user();
            $mapped = [
                'id'    => $u->id,
                'name'  => $u->name,
                'email' => $u->email,
                'phone' => $u->phone,
                'role'  => strtolower((string) ($u->role ?: 'pelanggan')),
            ];
            session(['shift_auth_user' => $mapped]);
            return $mapped;
        }

        if (session('shift_admin_logged_in')) {
            $mapped = [
                'id'    => 999,
                'name'  => 'Administrator SHIFT',
                'email' => session('shift_admin_email', 'admin@shift.id'),
                'phone' => '0811-122-3344',
                'role'  => 'admin',
            ];
            session(['shift_auth_user' => $mapped]);
            return $mapped;
        }

        return null;
    }

    /**
     * Menampilkan halaman Sign In Universal ('/login').
     */
    public function showLogin()
    {
        $authUser = $this->currentAuthUser();
        if ($authUser) {
            $role = strtolower((string) ($authUser['role'] ?? ''));
            if ($role === 'admin') {
                return redirect()->route('admin.services.index');
            }
            // // WEEK 13 - SPLIT MITRA PORTAL: arahkan mitra ke portal sesuai kategorinya
            if (str_starts_with($role, 'mitra')) {
                $cat = MitraPortalController::resolveMitraCategory($authUser);
                return redirect()->route($cat === 'cleaning' ? 'mitra.bersih' : 'mitra.pindahan');
            }
            return redirect()->route('shift.home');
        }

        return view('auth.login');
    }

    /**
     * Mengarahkan '/admin/login' ke '/login' atau '/admin/services' jika sudah login.
     */
    public function redirectAdminLogin()
    {
        if (session('shift_admin_logged_in')) {
            return redirect()->route('admin.services.index');
        }

        return redirect()->route('login');
    }

    /**
     * Memproses Sign In multi-peran (Admin, Pelanggan, Mitra).
     */
    public function login(Request $request)
    {
        $identifier = trim((string) $request->input('email', ''));
        $password   = (string) $request->input('password', '');

        if ($identifier === '' || $password === '') {
            return redirect()->route('login')
                ->withInput($request->only('email'))
                ->with('error', 'Mohon masukkan Email / No. WhatsApp beserta Kata Sandi Anda.');
        }

        // 1. Cek kredensial Administrator internal (invite-only)
        if (strtolower($identifier) === 'admin@shift.id' && $password === 'shiftadmin123') {
            $adminUser = User::firstOrCreate(
                ['email' => 'admin@shift.id'],
                [
                    'name'     => 'Administrator SHIFT',
                    'phone'    => '0811-0000-1111',
                    'role'     => 'admin',
                    'password' => Hash::make('shiftadmin123'),
                ]
            );
            Auth::login($adminUser);

            // WEEK 13 - TASK 03: Terbitkan JWT access_token saat login web berhasil untuk dipakai frontend Fetch API
            $jwtToken = null;
            try {
                $jwtToken = auth('api')->login($adminUser);
            } catch (\Throwable $e) {
                $jwtToken = null;
            }

            session([
                'shift_admin_logged_in' => true,
                'shift_admin_email'     => 'admin@shift.id',
                'shift_jwt_token'       => $jwtToken,
                'shift_auth_user'       => [
                    'id'    => $adminUser->id,
                    'name'  => 'Administrator SHIFT',
                    'email' => 'admin@shift.id',
                    'phone' => '0811-122-3344',
                    'role'  => 'admin',
                ],
            ]);

            return redirect()->route('admin.services.index')
                ->with('success', 'Selamat datang kembali, Administrator SHIFT! Sesi Command Center telah aktif.');
        }

        // 2. Cek di tabel 'users' berdasarkan email, nomor HP, atau nama pengguna
        $user = User::where('email', strtolower($identifier))
            ->orWhere('phone', $identifier)
            ->orWhere('name', $identifier)
            ->first();

        if ($user && Hash::check($password, $user->password)) {
            $role = strtolower((string) ($user->role ?: 'pelanggan'));
            Auth::login($user);

            // WEEK 13 - TASK 03: Terbitkan JWT access_token saat login web berhasil untuk frontend
            $jwtToken = null;
            try {
                $jwtToken = auth('api')->login($user);
            } catch (\Throwable $e) {
                $jwtToken = null;
            }

            session([
                'shift_jwt_token' => $jwtToken,
                'shift_auth_user' => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role'  => $role,
                ],
            ]);

            if ($role === 'admin') {
                session([
                    'shift_admin_logged_in' => true,
                    'shift_admin_email'     => $user->email,
                ]);
                return redirect()->route('admin.services.index')
                    ->with('success', "Selamat datang di Admin Command Center, {$user->name}!");
            }

            // // WEEK 13 - SPLIT MITRA PORTAL: pengguna berperan mitra otomatis diarahkan ke portal kategori masing-masing
            if (str_starts_with($role, 'mitra')) {
                $normalizedRole = MitraPortalController::normalizeMitraRole([
                    'email' => $user->email,
                    'role'  => $role,
                ]);
                $category = MitraPortalController::resolveMitraCategory([
                    'email' => $user->email,
                    'role'  => $normalizedRole,
                ]);
                session([
                    'shift_auth_user' => [
                        'id'    => $user->id,
                        'name'  => $user->name,
                        'email' => $user->email,
                        'phone' => $user->phone,
                        'role'  => $normalizedRole,
                    ],
                ]);
                $targetRoute = $category === 'cleaning' ? 'mitra.bersih' : 'mitra.pindahan';
                return redirect()->route($targetRoute)
                    ->with('success', "Selamat datang kembali, {$user->name}!");
            }

            return redirect()->route('shift.home')
                ->with('success', "Selamat datang kembali di SHIFT, {$user->name}!");
        }

        // 3. Cek di tabel 'mitra_applications' untuk Mitra yang login dengan email/no_hp pendaftaran
        $mitraApp = MitraApplication::where('email', strtolower($identifier))
            ->orWhere('no_hp', $identifier)
            ->first();

        if ($mitraApp && ($password === 'mitra123' || $password === $mitraApp->no_hp)) {
            // // WEEK 13 - SPLIT MITRA PORTAL: tentukan role spesifik (mitra_cleaner vs mitra_driver) & terbitkan JWT
            $skill = strtolower((string) $mitraApp->bidang_keahlian);
            $isCleaner = (str_contains($skill, 'clean') || str_contains($skill, 'bersih'))
                && !str_contains($skill, 'pindah')
                && !str_contains($skill, 'keduanya');
            $mitraRole = $isCleaner ? 'mitra_cleaner' : 'mitra_driver';

            $mitraUser = User::updateOrCreate(
                ['email' => strtolower($mitraApp->email)],
                [
                    'name'     => $mitraApp->nama_lengkap,
                    'phone'    => $mitraApp->no_hp,
                    'role'     => $mitraRole,
                    'password' => Hash::make('mitra123'),
                ]
            );
            Auth::login($mitraUser);

            $jwtToken = null;
            try {
                $jwtToken = auth('api')->login($mitraUser);
            } catch (\Throwable $e) {
                $jwtToken = null;
            }

            session([
                'shift_jwt_token' => $jwtToken,
                'shift_auth_user' => [
                    'id'     => $mitraUser->id,
                    'name'   => $mitraApp->nama_lengkap,
                    'email'  => $mitraApp->email,
                    'phone'  => $mitraApp->no_hp,
                    'role'   => $mitraRole,
                    'status' => $mitraApp->status,
                ],
            ]);

            return redirect()->route($isCleaner ? 'mitra.bersih' : 'mitra.pindahan')
                ->with('success', "Selamat datang kembali, Mitra {$mitraApp->nama_lengkap}!");
        }

        return redirect()->route('login')
            ->withInput($request->only('email'))
            ->with('error', 'Email/No. WhatsApp atau kata sandi tidak sesuai. Silakan periksa kembali.');
    }

    /**
     * Menampilkan halaman Sign Up Publik ('/register' — Pelanggan & Mitra Lapangan).
     */
    public function showRegister()
    {
        if ($this->currentAuthUser()) {
            return redirect()->route('shift.home');
        }

        return view('auth.register');
    }

    /**
     * Memproses pendaftaran akun baru Pelanggan ('POST /register') dan OTOMATIS meloginkan pengguna.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'phone'    => 'required|string|max:40',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Alamat email wajib diisi.',
            'email.email'        => 'Format alamat email tidak valid.',
            'email.unique'       => 'Alamat email ini sudah terdaftar. Silakan Sign In.',
            'phone.required'     => 'Nomor WhatsApp wajib diisi.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name'     => trim($validated['name']),
            'email'    => strtolower(trim($validated['email'])),
            'phone'    => trim($validated['phone']),
            'role'     => 'pelanggan',
            'password' => Hash::make($validated['password']),
        ]);

        // Otomatis loginkan pengguna di Auth Guard & Session Laravel
        Auth::login($user);

        // WEEK 13 - TASK 03: Terbitkan JWT access_token saat registrasi berhasil
        $jwtToken = null;
        try {
            $jwtToken = auth('api')->login($user);
        } catch (\Throwable $e) {
            $jwtToken = null;
        }

        session([
            'shift_jwt_token' => $jwtToken,
            'shift_auth_user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role'  => 'pelanggan',
            ],
        ]);

        return redirect()->route('shift.home')
            ->with('success', "Pendaftaran berhasil! Selamat datang di SHIFT, {$user->name}. Akun Anda telah aktif dan siap digunakan.");
    }

    /**
     * Menampilkan halaman Profil Pengguna ('/profile') yang dilindungi pembatas login Laravel.
     */
    public function profile()
    {
        $authUser = $this->currentAuthUser();
        if (!$authUser) {
            return redirect()->route('login')
                ->with('error', 'Silakan Sign In terlebih dahulu untuk mengakses halaman profil Anda.');
        }

        return view('profile', [
            'authUser' => $authUser,
        ]);
    }

    /**
     * Memperbarui data profil pengguna yang sedang login ('POST /profile').
     */
    public function updateProfile(Request $request)
    {
        $authUser = $this->currentAuthUser();
        if (!$authUser) {
            return redirect()->route('login')
                ->with('error', 'Silakan Sign In terlebih dahulu untuk memperbarui profil.');
        }

        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:40',
        ], [
            'name.required'  => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format alamat email tidak valid.',
        ]);

        if (!empty($authUser['id']) && $authUser['id'] !== 999) {
            $user = User::find($authUser['id']);
            if ($user) {
                $user->update([
                    'name'  => trim($validated['name']),
                    'email' => strtolower(trim($validated['email'])),
                    'phone' => trim((string) ($validated['phone'] ?? $user->phone)),
                ]);
            }
        }

        $authUser['name']  = trim($validated['name']);
        $authUser['email'] = strtolower(trim($validated['email']));
        $authUser['phone'] = trim((string) ($validated['phone'] ?? ($authUser['phone'] ?? '')));
        session(['shift_auth_user' => $authUser]);

        return redirect()->route('profile')
            ->with('success', 'Data profil akun Anda berhasil diperbarui.');
    }

    /**
     * Menghapus seluruh sesi login (Pelanggan, Mitra, Admin) serta token JWT dan kembali ke '/login'.
     */
    public function logout(Request $request)
    {
        // WEEK 13 - TASK 03: Invalidate JWT token jika tersedia dan bersihkan session token
        $jwtToken = session('shift_jwt_token');
        if ($jwtToken) {
            try {
                auth('api')->setToken($jwtToken)->invalidate();
            } catch (\Throwable $e) {
                // Token sudah kedaluwarsa atau sudah di-invalidate
            }
        }

        Auth::logout();
        session()->forget(['shift_auth_user', 'shift_admin_logged_in', 'shift_admin_email', 'shift_jwt_token']);

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sesi akun SHIFT.');
    }
}
