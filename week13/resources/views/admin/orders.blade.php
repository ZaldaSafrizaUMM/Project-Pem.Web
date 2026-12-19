@php
    $activeMenu = 'orders';
    $approvedMitras = $approvedMitras ?? \App\Models\MitraApplication::where('status', 'disetujui')->orderBy('nama_lengkap')->get();
@endphp

@extends('admin.layout')

@section('title', 'Pesanan & Live Dispatch Board')
@section('subtitle', 'Monitoring Pesanan Masuk & Penugasan Mitra')
@section('header_title', 'Pesanan Masuk & Live Dispatch Board SHIFT')

@section('header_actions')
  <span class="px-3.5 py-2 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-extrabold flex items-center gap-1.5">
    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
    <span>Live Dispatch Aktif ({{ count($orders) }} Pesanan)</span>
  </span>
@endsection

@section('content')
  <section class="flex flex-col gap-6">

    <div class="rounded-3xl bg-surface-container-lowest border border-slate-200/80 shadow-md overflow-hidden">
      <div class="p-5 sm:px-7 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <span class="text-[11px] font-extrabold text-primary uppercase tracking-wider">LIVE DISPATCH &amp; ORDER ASSIGNMENT</span>
          <h2 class="text-base sm:text-xl font-extrabold text-on-surface">Daftar Pesanan Pelanggan (Jasa Pindahan &amp; Bersih-Bersih)</h2>
          <p class="text-xs text-on-surface-variant mt-0.5">
            Tugaskan Mitra Aktif (yang telah disetujui di menu Pendaftar Mitra) dan perbarui status progres pesanan secara real-time.
          </p>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-surface-container-low/70 border-b border-slate-200/70 text-[11px] font-extrabold uppercase tracking-wider text-on-surface-variant">
              <th class="py-3.5 px-4 sm:px-6">Tiket &amp; Pelanggan</th>
              <th class="py-3.5 px-4">Jenis Layanan &amp; Rute</th>
              <th class="py-3.5 px-4">Jadwal</th>
              <th class="py-3.5 px-4">Total Tarif</th>
              <th class="py-3.5 px-4">Status Progres</th>
              <th class="py-3.5 px-4 sm:px-6">Penugasan Mitra &amp; Update Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
            @foreach ($orders as $order)
            <tr class="hover:bg-surface-container-low/40 transition-colors">
              <td class="py-4 px-4 sm:px-6 whitespace-nowrap">
                <span class="font-mono font-extrabold text-primary block">{{ $order['ticket'] }}</span>
                <span class="font-bold text-on-surface block mt-0.5">{{ $order['customer'] }}</span>
                <span class="text-[11px] text-on-surface-variant block">{{ $order['phone'] }}</span>
              </td>

              <td class="py-4 px-4 min-w-[230px]">
                <span class="font-extrabold text-on-surface block">{{ $order['service'] }}</span>
                <span class="text-xs text-on-surface-variant block mt-0.5">{{ $order['route'] }}</span>
              </td>

              <td class="py-4 px-4 whitespace-nowrap text-xs font-semibold text-on-surface">
                {{ $order['schedule'] }}
              </td>

              <td class="py-4 px-4 whitespace-nowrap font-extrabold text-primary">
                {{ $order['total'] }}
              </td>

              <td class="py-4 px-4 whitespace-nowrap">
                @if ($order['status'] === 'Selesai')
                  <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold uppercase">Selesai</span>
                @elseif ($order['status'] === 'Dikerjakan')
                  <span class="px-3 py-1 rounded-full bg-primary text-white text-[11px] font-extrabold uppercase">Dikerjakan</span>
                @elseif ($order['status'] === 'OTW')
                  <span class="px-3 py-1 rounded-full bg-tertiary-fixed text-tertiary text-[11px] font-extrabold uppercase">OTW</span>
                @else
                  <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-extrabold uppercase">Menunggu</span>
                @endif
              </td>

              <td class="py-4 px-4 sm:px-6 min-w-[310px]">
                <form action="{{ url('/admin/orders/' . $order['id'] . '/update') }}" method="POST" class="flex flex-wrap sm:flex-nowrap items-center gap-2">
                  @csrf
                  <select name="mitra" class="px-3 py-1.5 rounded-xl bg-surface-container-low border border-slate-200 text-xs font-bold text-on-surface flex-1">
                    @foreach ($approvedMitras as $m)
                      <option value="{{ $m->nama_lengkap }}" {{ $order['mitra'] === $m->nama_lengkap ? 'selected' : '' }}>
                        {{ $m->nama_lengkap }} ({{ $m->bidang_keahlian }})
                      </option>
                    @endforeach
                    <option value="Belum Ditugaskan" {{ $order['mitra'] === 'Belum Ditugaskan' ? 'selected' : '' }}>-- Belum Ditugaskan --</option>
                  </select>

                  <select name="status" class="px-3 py-1.5 rounded-xl bg-surface-container-low border border-slate-200 text-xs font-bold text-on-surface">
                    @foreach (['Menunggu', 'OTW', 'Dikerjakan', 'Selesai'] as $st)
                      <option value="{{ $st }}" {{ $order['status'] === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                  </select>

                  <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-primary hover:bg-primary-container text-white text-xs font-extrabold transition-all cursor-pointer shrink-0">
                    Update
                  </button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  </section>
@endsection

