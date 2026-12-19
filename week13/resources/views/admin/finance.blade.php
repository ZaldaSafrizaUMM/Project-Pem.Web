@php
    $activeMenu = 'finance';
@endphp

@extends('admin.layout')

@section('title', 'Keuangan QRIS & Manajemen Promo')
@section('subtitle', 'Settlement Pembayaran QRIS & Kode Voucher')
@section('header_title', 'Rekapitulasi Keuangan QRIS & Manajemen Promo SHIFT')

@section('content')
  <section class="flex flex-col gap-7">

    <!-- Tabel Riwayat Status Pembayaran QRIS -->
    <div class="rounded-3xl bg-surface-container-lowest border border-slate-200/80 shadow-md overflow-hidden">
      <div class="p-5 sm:px-7 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <span class="text-[11px] font-extrabold text-emerald-700 uppercase tracking-wider">QRIS PAYMENT GATEWAY LOGS</span>
          <h2 class="text-base sm:text-xl font-extrabold text-on-surface">Riwayat Transaksi &amp; Status Pembayaran QRIS</h2>
        </div>
        <span class="px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-extrabold">
          Total Pemasukan Terverifikasi: Rp 6.850.000
        </span>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-surface-container-low/70 border-b border-slate-200/70 text-[11px] font-extrabold uppercase tracking-wider text-on-surface-variant">
              <th class="py-3.5 px-4 sm:px-6">ID Transaksi &amp; Tiket</th>
              <th class="py-3.5 px-4">Pelanggan</th>
              <th class="py-3.5 px-4">Layanan</th>
              <th class="py-3.5 px-4">Metode</th>
              <th class="py-3.5 px-4">Nominal</th>
              <th class="py-3.5 px-4">Status QRIS</th>
              <th class="py-3.5 px-4 sm:px-6 text-right">Verifikasi Manual</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
            @foreach ($payments as $p)
            <tr class="hover:bg-surface-container-low/40 transition-colors">
              <td class="py-4 px-4 sm:px-6 whitespace-nowrap">
                <span class="font-mono font-extrabold text-primary block">{{ $p['trx_id'] }}</span>
                <span class="text-[11px] text-slate-400">Tiket {{ $p['ticket'] }} • {{ $p['time'] }}</span>
              </td>
              <td class="py-4 px-4 font-bold text-on-surface whitespace-nowrap">{{ $p['customer'] }}</td>
              <td class="py-4 px-4 text-on-surface-variant">{{ $p['service'] }}</td>
              <td class="py-4 px-4 whitespace-nowrap font-semibold">{{ $p['method'] }}</td>
              <td class="py-4 px-4 whitespace-nowrap font-extrabold text-primary">{{ $p['amount'] }}</td>
              <td class="py-4 px-4 whitespace-nowrap">
                @if ($p['status'] === 'Lunas')
                  <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold uppercase">Lunas</span>
                @elseif ($p['status'] === 'Menunggu')
                  <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-extrabold uppercase">Menunggu</span>
                @else
                  <span class="px-3 py-1 rounded-full bg-error-container text-on-error-container text-[11px] font-extrabold uppercase">Kadaluarsa</span>
                @endif
              </td>
              <td class="py-4 px-4 sm:px-6 whitespace-nowrap text-right">
                @if ($p['status'] !== 'Lunas')
                  <form action="{{ url('/admin/finance/payment/' . $p['id']) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                      Tandai Lunas
                    </button>
                  </form>
                @else
                  <span class="text-xs font-bold text-emerald-700">Terverifikasi ✓</span>
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <!-- Manajemen Kode Promo / Voucher -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <div class="lg:col-span-5 rounded-3xl bg-surface-container-lowest p-6 border border-slate-200/80 shadow-sm flex flex-col gap-4">
        <div>
          <span class="text-[11px] font-extrabold text-primary uppercase tracking-wider">TAMBAH VOUCHER BARU</span>
          <h3 class="text-base font-extrabold text-on-surface">Buat Kode Promo Pelanggan SHIFT</h3>
        </div>

        <form action="{{ url('/admin/finance/promo') }}" method="POST" class="flex flex-col gap-3">
          @csrf
          <div>
            <label class="text-xs font-bold text-on-surface block mb-1">Kode Promo (Huruf Kapital)</label>
            <input type="text" name="code" required placeholder="Contoh: SHIFTMERDEKA25" class="w-full px-4 py-2.5 rounded-2xl bg-surface-container-low border border-slate-200 text-xs font-mono font-bold uppercase"/>
          </div>
          <div>
            <label class="text-xs font-bold text-on-surface block mb-1">Potongan / Diskon</label>
            <input type="text" name="discount" required placeholder="Contoh: Diskon 20% (Maks. Rp 40.000)" class="w-full px-4 py-2.5 rounded-2xl bg-surface-container-low border border-slate-200 text-xs font-semibold"/>
          </div>
          <button type="submit" class="mt-1 py-3 px-5 rounded-full bg-primary hover:bg-primary-container text-white text-xs font-extrabold cursor-pointer">
            Simpan Kode Promo Baru
          </button>
        </form>
      </div>

      <div class="lg:col-span-7 rounded-3xl bg-surface-container-lowest p-6 border border-slate-200/80 shadow-sm flex flex-col gap-4">
        <div>
          <span class="text-[11px] font-extrabold text-secondary uppercase tracking-wider">KODE VOUCHER AKTIF</span>
          <h3 class="text-base font-extrabold text-on-surface">Daftar Kode Promo SHIFT ({{ count($promos) }} Voucher)</h3>
        </div>

        <div class="flex flex-col gap-2.5">
          @foreach ($promos as $promo)
          <div class="p-3.5 rounded-2xl bg-surface-container-low/60 border border-slate-200/70 flex items-center justify-between gap-3">
            <div>
              <span class="font-mono font-extrabold text-primary text-sm">{{ $promo['code'] }}</span>
              <span class="block text-xs text-on-surface-variant font-medium">{{ $promo['discount'] }}</span>
            </div>
            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold">
              {{ $promo['status'] }}
            </span>
          </div>
          @endforeach
        </div>
      </div>
    </div>

  </section>
@endsection

