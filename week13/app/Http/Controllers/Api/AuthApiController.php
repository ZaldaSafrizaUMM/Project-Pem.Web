<?php
/*
 * =========================================================================
 * IMPLEMENTASI WEEK 11 (SPRINT 09) - JWT AUTHENTICATION CONTROLLER (SHIFT)
 * // WEEK 11 - TASK 01: Implement JWT Login
 * Mengelola autentikasi API berbasis JSON Web Token (JWT):
 * - POST /api/login  : Verifikasi email & password -> terbitkan Bearer Token JWT
 * - GET  /api/me     : Mengambil profil user dari token JWT aktif
 * - POST /api/logout : Menonaktifkan (invalidate) token JWT aktif
 * =========================================================================
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthApiController extends Controller
{
    /**
     * // WEEK 11 - TASK 01: Implement JWT Login (POST /api/login)
     * Memverifikasi kredensial email & password dan menerbitkan token JWT.
     */
    public function login(Request $request): JsonResponse
    {
        // 1. Validasi input email & password
        $validator = Validator::make($request->all(), [
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $credentials = [
            'email'    => strtolower(trim((string) $request->input('email'))),
            'password' => (string) $request->input('password'),
        ];

        // 2. Verifikasi kredensial menggunakan guard 'api' (driver: jwt)
        // WEEK 11 - TASK 01: auth('api')->attempt($credentials)
        if (!$token = auth('api')->attempt($credentials)) {
            return response()->json([
                'message' => 'Email atau password salah.',
            ], 401);
        }

        // 3. Kembalikan token JWT beserta informasi user dengan HTTP status 200 OK
        $user = auth('api')->user();

        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => (int) auth('api')->factory()->getTTL() * 60,
            'user'         => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ], 200);
    }

    /**
     * // WEEK 11 - TASK 01: GET /api/me (Dilindungi middleware auth:api)
     * Mengembalikan data user yang terautentikasi berdasarkan Bearer Token JWT.
     */
    public function me(): JsonResponse
    {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        return response()->json([
            'user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role ?? 'pelanggan',
                'phone' => $user->phone,
            ],
        ], 200);
    }

    /**
     * // WEEK 11 - TASK 01: POST /api/logout (Dilindungi middleware auth:api)
     * Meng-invalidate token JWT aktif sehingga tidak dapat digunakan kembali.
     */
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Logout berhasil. Token JWT telah dinonaktifkan.',
        ], 200);
    }
}

