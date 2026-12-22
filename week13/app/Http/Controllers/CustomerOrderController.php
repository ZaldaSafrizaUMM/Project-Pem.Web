<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Riwayat pesanan pelanggan (dipakai halaman Riwayat Pesanan & Bantuan).
 * Guard: sesi login Laravel, dengan fallback token Bearer JWT.
 * Pesanan disimpan per-pengguna di sesi; kosong bila belum ada pesanan.
 */
class CustomerOrderController extends Controller
{
    private function resolveUser(Request $request): ?array
    {
        $su = session('shift_auth_user');
        if (is_array($su) && !empty($su['id'])) {
            return $su;
        }

        if ($request->bearerToken()) {
            try {
                $u = auth('api')->user();
                if ($u) {
                    return ['id' => $u->id, 'name' => $u->name, 'email' => $u->email, 'role' => strtolower((string) $u->role)];
                }
            } catch (\Throwable $e) {
                return null;
            }
        }

        return null;
    }

    public function index(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['message' => 'Sesi berakhir. Silakan masuk kembali.'], 401);
        }

        // WEEK 13 - SWEEP: pesanan kini dibaca dari database aplikasi (koleksi 'orders')
        $mine = [];
        $uid = (string) $user['id'];
        $isStaff = str_starts_with(strtolower((string) ($user['role'] ?? '')), 'mitra');
        foreach (\Illuminate\Support\Facades\DB::table('shift_records')->where('collection', 'orders')->orderByDesc('id')->get() as $rec) {
            $row = json_decode($rec->data, true) ?: [];
            $row['id'] = $row['id'] ?? $rec->id;
            $field = $isStaff ? 'mitra_id' : 'customer_id';
            if ((string) ($row[$field] ?? $rec->owner_id) === $uid) {
                $mine[] = $row;
            }
        }

        return response()->json([
            'data' => $mine,
            'user' => ['id' => $user['id'], 'name' => $user['name'] ?? null],
        ]);
    }
}
