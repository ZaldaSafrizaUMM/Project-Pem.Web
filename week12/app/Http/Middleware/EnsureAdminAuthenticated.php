<?php
/*
 * =========================================================================
 * // WEEK 12 - TASK 04: MIDDLEWARE PROTEKSI LOGIN ADMIN SHIFT
 * Memastikan route admin dan akses dokumen privat Mitra hanya dapat dibuka
 * oleh Administrator yang sudah terautentikasi.
 * =========================================================================
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAuthenticated
{
    /**
     * Handle an incoming request.
     * // WEEK 12 - TASK 04
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (session('shift_admin_logged_in')) {
            return $next($request);
        }

        // Jika pengguna sudah login tetapi bukan Administrator (misal pelanggan/mitra biasa), tolak dengan 403
        $sessionRole = strtolower((string) data_get(session('shift_auth_user'), 'role', ''));
        $authRole = Auth::check() ? strtolower((string) (Auth::user()->role ?? '')) : '';

        if (Auth::check() || ($sessionRole !== '' && $sessionRole !== 'admin')) {
            if ($authRole !== 'admin' && $sessionRole !== 'admin') {
                abort(403, 'Akses ditolak. Dokumen ini hanya dapat diakses oleh Administrator.');
            }
        }

        // Jika belum login sama sekali, arahkan ke halaman Login
        return redirect()->route('login')
            ->with('error', 'Silakan masuk menggunakan akun Administrator terlebih dahulu.');
    }
}
