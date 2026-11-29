<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 10 - AUTHENTICATION CONTROLLER (SHIFT)
 * // WEEK 10 - TASK 01: Move CRUD & Auth Logic into Controller & Routing
 * Mengelola Sign In multi-peran (Pelanggan, Mitra, Admin), Sign Up Publik,
 * serta Logout di satu Controller terpusat.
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
     * Menampilkan halaman Sign In Universal ('/login').
     */
    public function showLogin()
    {
        $authUser = session('shift_auth_user');
        if ($authUser) {
            if (($authUser['role'] ?? '') === 'admin') {
                return redirect()->route('admin.services.index');
            }
            return redirect()->route('shift.home');
        }
        if (session('shift_admin_logged_in')) {
            return redirect()->route('admin.services.index');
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
            session([
                'shift_admin_logged_in' => true,
                'shift_admin_email'     => 'admin@shift.id',
                'shift_auth_user'       => [
                    'id'    => 0,
                    'name'  => 'Administrator SHIFT',
                    'email' => 'admin@shift.id',
                    'role'  => 'admin',
                ],
            ]);

            return redirect()->route('admin.services.index')
                ->with('success', 'Selamat datang kembali, Administrator SHIFT! Sesi Command Center telah aktif.');
        }

        // 2. Cek di tabel 'users' (Pelanggan / Mitra / Admin yang terdaftar di DB)
        $user = User::where('email', strtolower($identifier))
            ->orWhere('phone', $identifier)
            ->first();

        if ($user && Hash::check($password, $user->password)) {
            $role = strtolower((string) ($user->role ?: 'pelanggan'));
            Auth::login($user);

            session([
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

            if ($role === 'mitra') {
                return redirect('/mitra-portal.html')
                    ->with('success', "Selamat bertugas, Mitra {$user->name}!");
            }

            return redirect()->route('shift.home')
                ->with('success', "Selamat datang kembali di SHIFT, {$user->name}!");
        }

        // 3. Cek di tabel 'mitra_applications' untuk Mitra yang login dengan email/no_hp pendaftaran
        $mitraApp = MitraApplication::where('email', strtolower($identifier))
            ->orWhere('no_hp', $identifier)
            ->first();

        if ($mitraApp && ($password === 'mitra123' || $password === $mitraApp->no_hp)) {
            session([
                'shift_auth_user' => [
                    'id'     => $mitraApp->id,
                    'name'   => $mitraApp->nama_lengkap,
                    'email'  => $mitraApp->email,
                    'phone'  => $mitraApp->no_hp,
                    'role'   => 'mitra',
                    'status' => $mitraApp->status,
                ],
            ]);

            if ($mitraApp->status === 'disetujui') {
                return redirect('/mitra-portal.html')
                    ->with('success', "Selamat bertugas, Mitra {$mitraApp->nama_lengkap}!");
            }

            return redirect()->route('mitra.register.form')
                ->with('success', "Halo {$mitraApp->nama_lengkap}, berkas pendaftaran Mitra Anda saat ini berstatus: " . strtoupper($mitraApp->status) . ".");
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
        return view('auth.register');
    }

    /**
     * Memproses pendaftaran akun baru Pelanggan ('POST /register').
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'phone'    => 'required|string|max:40',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => strtolower(trim($validated['email'])),
            'phone'    => trim($validated['phone']),
            'role'     => 'pelanggan',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        session([
            'shift_auth_user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role'  => 'pelanggan',
            ],
        ]);

        return redirect()->route('shift.home')
            ->with('success', "Pendaftaran berhasil! Selamat datang di SHIFT, {$user->name}. Akun Pelanggan Anda telah aktif.");
    }

    /**
     * Menghapus seluruh sesi login (Pelanggan, Mitra, Admin) dan kembali ke '/login'.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        session()->forget(['shift_auth_user', 'shift_admin_logged_in', 'shift_admin_email']);

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sesi akun SHIFT.');
    }
}

