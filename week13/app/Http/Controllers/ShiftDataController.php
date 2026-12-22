<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * // WEEK 13 - SWEEP
 * Endpoint data aplikasi (pesanan, profil, ulasan, dokumen mitra) yang menggantikan Supabase Cloud.
 * Format permintaan/respons mengikuti konvensi REST yang sama (filter `kolom=eq.nilai`, `or=(...)`,
 * `order=`, `limit=`) sehingga kode frontend lama tetap berfungsi, tetapi seluruh data kini
 * tersimpan di database aplikasi ini dan dibatasi oleh sesi login / token Bearer.
 */
class ShiftDataController extends Controller
{
    private const COLLECTIONS = ['orders', 'profiles', 'reviews', 'mitra_documents'];

    // --------------------------------------------------------------- auth
    private function resolveUser(Request $request): ?array
    {
        $su = session('shift_auth_user');
        if (is_array($su) && !empty($su['id'])) {
            return $su + ['role' => 'pelanggan'];
        }

        $bearer = $request->bearerToken();
        if ($bearer && substr_count($bearer, '.') === 2) {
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

    private function err(string $msg, int $status, string $code = 'SHIFT_ERR'): JsonResponse
    {
        return response()->json(['code' => $code, 'message' => $msg], $status);
    }

    // ------------------------------------------------------------ helpers
    private function toRow(object $rec): array
    {
        $d = is_array($rec->data) ? $rec->data : (json_decode($rec->data, true) ?: []);
        $d['id'] = $d['id'] ?? $rec->id;
        $d['created_at'] = $d['created_at'] ?? optional($rec->created_at)->toIso8601String();
        $d['updated_at'] = $rec->updated_at ? \Illuminate\Support\Carbon::parse($rec->updated_at)->toIso8601String() : ($d['updated_at'] ?? null);
        return $d;
    }

    /** Parse query string mentah agar parameter berulang (mis. dua neq) tidak saling menimpa. */
    private function parseQuery(Request $request): array
    {
        $out = [];
        $qs = (string) $request->server('QUERY_STRING', '');
        foreach (explode('&', $qs) as $pair) {
            if ($pair === '') {
                continue;
            }
            [$k, $v] = array_pad(explode('=', $pair, 2), 2, '');
            $out[] = [urldecode($k), urldecode($v)];
        }
        return $out;
    }

    private function cmp(mixed $actual, string $op, string $val): bool
    {
        $a = is_bool($actual) ? ($actual ? 'true' : 'false') : (is_array($actual) ? json_encode($actual) : (string) ($actual ?? ''));
        $isNull = $actual === null;
        switch ($op) {
            case 'eq':  return !$isNull && $a === $val;
            case 'neq': return $isNull || $a !== $val;
            case 'gt':  return !$isNull && (float) $a > (float) $val;
            case 'gte': return !$isNull && (float) $a >= (float) $val;
            case 'lt':  return !$isNull && (float) $a < (float) $val;
            case 'lte': return !$isNull && (float) $a <= (float) $val;
            case 'like':
            case 'ilike':
                $re = '/^' . str_replace('%', '.*', preg_quote($val, '/')) . '$/' . ($op === 'ilike' ? 'iu' : 'u');
                // preg_quote tidak meng-escape '%', jadi penggantian di atas aman
                return !$isNull && (bool) preg_match($re, $a);
            case 'is':
                return strtolower($val) === 'null' ? $isNull : (strtolower($val) === 'true' ? $actual === true : $actual === false);
            case 'in':
                $items = array_map('trim', explode(',', trim($val, '()')));
                return !$isNull && in_array($a, array_map(fn ($i) => trim($i, '"'), $items), true);
        }
        return false;
    }

    private function matches(array $row, array $filters): bool
    {
        foreach ($filters as $f) {
            if ($f['type'] === 'or') {
                $any = false;
                foreach ($f['conds'] as $c) {
                    if ($this->cmp($row[$c['col']] ?? null, $c['op'], $c['val'])) {
                        $any = true;
                        break;
                    }
                }
                if (!$any) {
                    return false;
                }
            } elseif (!$this->cmp($row[$f['col']] ?? null, $f['op'], $f['val'])) {
                return false;
            }
        }
        return true;
    }

    private function parseFilters(array $pairs): array
    {
        $filters = [];
        $reserved = ['select', 'order', 'limit', 'offset', 'on_conflict', 'columns'];
        foreach ($pairs as [$k, $v]) {
            if (in_array($k, $reserved, true)) {
                continue;
            }
            if ($k === 'or') {
                $inner = trim($v);
                $inner = preg_replace('/^\((.*)\)$/s', '$1', $inner);
                $conds = [];
                foreach (explode(',', $inner) as $part) {
                    $bits = explode('.', $part, 3);
                    if (count($bits) === 3) {
                        $val = $bits[2];
                        if (preg_match('/%[0-9A-Fa-f]{2}/', $val)) {
                            $val = rawurldecode($val);
                        }
                        $conds[] = ['col' => $bits[0], 'op' => $bits[1], 'val' => $val];
                    }
                }
                $filters[] = ['type' => 'or', 'conds' => $conds];
                continue;
            }
            $bits = explode('.', $v, 2);
            if (count($bits) === 2) {
                $filters[] = ['type' => 'col', 'col' => $k, 'op' => $bits[0], 'val' => $bits[1]];
            }
        }
        return $filters;
    }

    private function visible(array $row, array $user, string $table, ?string $owner): bool
    {
        $role = strtolower((string) ($user['role'] ?? ''));
        if ($role === 'admin') {
            return true;
        }
        // // WEEK 13 - SPLIT MITRA PORTAL: mitra hanya melihat pesanan sesuai kategorinya
        if (str_starts_with($role, 'mitra') && $table === 'orders') {
            $mitraCat = MitraPortalController::resolveMitraCategory($user);
            $rawCat = strtolower((string) ($row['kategori_layanan'] ?? $row['serviceCategory'] ?? $row['type'] ?? ''));
            $orderCat = (str_contains($rawCat, 'clean') || str_contains($rawCat, 'bersih')) ? 'cleaning' : 'moving';
            return $orderCat === $mitraCat;
        }
        $uid = (string) $user['id'];
        if ($owner !== null && $owner === $uid) {
            return true;
        }
        foreach (['customer_id', 'mitra_id', 'user_id'] as $f) {
            if (isset($row[$f]) && (string) $row[$f] === $uid) {
                return true;
            }
        }
        if ($table === 'profiles') {
            if ((string) ($row['id'] ?? '') === $uid) {
                return true;
            }
            if (!empty($user['email']) && strtolower((string) ($row['email'] ?? '')) === strtolower((string) $user['email'])) {
                return true;
            }
        }
        return false;
    }

    // ---------------------------------------------------------- REST CRUD
    public function rest(Request $request, string $table)
    {
        if (!in_array($table, self::COLLECTIONS, true)) {
            return $this->err('Koleksi data tidak dikenal.', 404, 'PGRST205');
        }
        $user = $this->resolveUser($request);
        if (!$user) {
            return $this->err('Sesi berakhir. Silakan masuk kembali.', 401, 'UNAUTHENTICATED');
        }

        $method = $request->method();
        $pairs = $this->parseQuery($request);
        $filters = $this->parseFilters($pairs);
        $wantsObject = str_contains((string) $request->header('Accept'), 'vnd.pgrst.object');
        $prefer = (string) $request->header('Prefer');
        $returnRep = str_contains($prefer, 'return=representation');

        if ($method === 'POST') {
            return $this->insert($request, $table, $user, $wantsObject, $returnRep, $prefer);
        }

        $records = DB::table('shift_records')->where('collection', $table)->orderBy('id')->get();
        $rows = [];
        foreach ($records as $rec) {
            $row = $this->toRow($rec);
            if ($this->visible($row, $user, $table, $rec->owner_id) && $this->matches($row, $filters)) {
                $rows[] = ['rec' => $rec, 'row' => $row];
            }
        }

        if ($method === 'PATCH' || $method === 'PUT') {
            $patch = $request->json()->all();
            unset($patch['id']);
            $out = [];
            foreach ($rows as $item) {
                $merged = array_merge($item['row'], $patch);
                $merged['updated_at'] = now()->toIso8601String();
                DB::table('shift_records')->where('id', $item['rec']->id)->update([
                    'data' => json_encode($merged), 'updated_at' => now(),
                ]);
                $out[] = $merged;
            }
            return $this->respond($out, 200, $wantsObject, $returnRep);
        }

        if ($method === 'DELETE') {
            $out = [];
            foreach ($rows as $item) {
                DB::table('shift_records')->where('id', $item['rec']->id)->delete();
                $out[] = $item['row'];
            }
            return $this->respond($out, 200, $wantsObject, $returnRep);
        }

        // GET
        $list = array_column($rows, 'row');
        foreach ($pairs as [$k, $v]) {
            if ($k === 'order' && $v !== '') {
                $specs = explode(',', $v);
                usort($list, function ($a, $b) use ($specs) {
                    foreach ($specs as $s) {
                        $p = explode('.', $s);
                        $col = $p[0];
                        $desc = in_array('desc', $p, true);
                        $x = $a[$col] ?? null;
                        $y = $b[$col] ?? null;
                        $c = (is_numeric($x) && is_numeric($y)) ? ($x <=> $y) : strcmp((string) $x, (string) $y);
                        if ($c !== 0) {
                            return $desc ? -$c : $c;
                        }
                    }
                    return 0;
                });
            }
        }
        foreach ($pairs as [$k, $v]) {
            if ($k === 'offset') {
                $list = array_slice($list, (int) $v);
            }
        }
        foreach ($pairs as [$k, $v]) {
            if ($k === 'limit') {
                $list = array_slice($list, 0, max(0, (int) $v));
            }
        }

        return $this->respond($list, 200, $wantsObject, true);
    }

    private function insert(Request $request, string $table, array $user, bool $wantsObject, bool $returnRep, string $prefer)
    {
        $body = $request->json()->all();
        if ($body === []) {
            return $this->err('Isi permintaan kosong.', 400, 'PGRST102');
        }
        $items = array_is_list($body) ? $body : [$body];
        $upsert = str_contains($prefer, 'resolution=merge-duplicates');
        $out = [];

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }
            $existing = null;
            if ($upsert && isset($item['id'])) {
                foreach (DB::table('shift_records')->where('collection', $table)->get() as $rec) {
                    $row = $this->toRow($rec);
                    if ((string) ($row['id'] ?? '') === (string) $item['id'] && $this->visible($row, $user, $table, $rec->owner_id)) {
                        $existing = [$rec, $row];
                        break;
                    }
                }
            }

            if ($existing) {
                $merged = array_merge($existing[1], $item, ['updated_at' => now()->toIso8601String()]);
                DB::table('shift_records')->where('id', $existing[0]->id)->update(['data' => json_encode($merged), 'updated_at' => now()]);
                $out[] = $merged;
                continue;
            }

            $item['created_at'] = $item['created_at'] ?? now()->toIso8601String();
            $item['updated_at'] = now()->toIso8601String();
            if ($table === 'orders' && empty($item['customer_id'])) {
                $item['customer_id'] = $user['id'];
            }
            $id = DB::table('shift_records')->insertGetId([
                'collection' => $table,
                'owner_id'   => (string) $user['id'],
                'data'       => json_encode($item),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            if (!isset($item['id'])) {
                $item['id'] = $id;
                DB::table('shift_records')->where('id', $id)->update(['data' => json_encode($item)]);
            }
            $out[] = $item;
        }

        return $this->respond($out, 201, $wantsObject, $returnRep);
    }

    private function respond(array $rows, int $status, bool $wantsObject, bool $returnBody)
    {
        if (!$returnBody) {
            return response('', $status === 201 ? 201 : 204);
        }
        if ($wantsObject) {
            if (count($rows) !== 1) {
                return $this->err('JSON object requested, multiple (or no) rows returned', 406, 'PGRST116');
            }
            return response()->json($rows[0], $status);
        }
        return response()->json(array_values($rows), $status);
    }

    // ------------------------------------------------------------ storage
    public function upload(Request $request, string $bucket, string $path)
    {
        if (!$this->resolveUser($request)) {
            return $this->err('Sesi berakhir. Silakan masuk kembali.', 401, 'UNAUTHENTICATED');
        }
        $file = $request->file('file') ?? collect($request->allFiles())->first();
        if (!$file) {
            return $this->err('Berkas tidak ditemukan pada permintaan.', 422, 'NO_FILE');
        }
        if ($file->getSize() > 8 * 1024 * 1024) {
            return $this->err('Ukuran berkas maksimal 8 MB.', 422, 'TOO_LARGE');
        }
        $safe = preg_replace('/[^A-Za-z0-9._\/-]/', '_', $path);
        $safe = str_replace('..', '_', $safe);
        Storage::disk('local')->putFileAs('shift-uploads/' . preg_replace('/[^A-Za-z0-9_-]/', '_', $bucket), $file, $safe);

        return response()->json(['Key' => "$bucket/$safe", 'Id' => md5("$bucket/$safe")], 200);
    }

    public function download(Request $request, string $bucket, string $path)
    {
        if (!$this->resolveUser($request)) {
            return $this->err('Sesi berakhir. Silakan masuk kembali.', 401, 'UNAUTHENTICATED');
        }
        $full = 'shift-uploads/' . preg_replace('/[^A-Za-z0-9_-]/', '_', $bucket) . '/' . str_replace('..', '_', $path);
        if (!Storage::disk('local')->exists($full)) {
            return $this->err('Berkas tidak ditemukan.', 404, 'NOT_FOUND');
        }
        return Storage::disk('local')->response($full);
    }
}
