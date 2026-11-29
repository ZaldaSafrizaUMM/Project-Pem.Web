@php
    $activeMenu = 'feedback';
@endphp

@extends('admin.layout')

@section('title', 'Ulasan & Komplain Pelanggan')
@section('subtitle', 'Quality Control & Customer Care 24/7')
@section('header_title', 'Ulasan Rating & Penanganan Komplain Pelanggan')

@section('content')
  <section class="flex flex-col gap-7">

    <!-- Tabel Tiket Komplain Pelanggan -->
    <div class="rounded-3xl bg-surface-container-lowest border border-slate-200/80 shadow-md overflow-hidden">
      <div class="p-5 sm:px-7 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <span class="text-[11px] font-extrabold text-error uppercase tracking-wider">CUSTOMER CARE RESOLUTION CENTER</span>
          <h2 class="text-base sm:text-xl font-extrabold text-on-surface">Daftar Tiket Komplain &amp; Klaim Garansi Pelanggan</h2>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-surface-container-low/70 border-b border-slate-200/70 text-[11px] font-extrabold uppercase tracking-wider text-on-surface-variant">
              <th class="py-3.5 px-4 sm:px-6">Tiket &amp; Pelanggan</th>
              <th class="py-3.5 px-4">Layanan Terkait</th>
              <th class="py-3.5 px-4">Detail Komplain</th>
              <th class="py-3.5 px-4">Status Penanganan</th>
              <th class="py-3.5 px-4 sm:px-6 text-right">Aksi Admin</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
            @foreach ($complaints as $c)
            <tr class="hover:bg-surface-container-low/40 transition-colors">
              <td class="py-4 px-4 sm:px-6 whitespace-nowrap">
                <span class="font-mono font-extrabold text-primary block">{{ $c['ticket'] }}</span>
                <span class="font-bold text-on-surface block">{{ $c['customer'] }}</span>
              </td>
              <td class="py-4 px-4 font-semibold text-on-surface">{{ $c['service'] }}</td>
              <td class="py-4 px-4 max-w-md text-xs text-on-surface-variant">{{ $c['issue'] }}</td>
              <td class="py-4 px-4 whitespace-nowrap">
                @if ($c['status'] === 'Selesai Ditangani')
                  <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold uppercase">
                    Selesai Ditangani
                  </span>
                @else
                  <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-extrabold uppercase">
                    {{ $c['status'] }}
                  </span>
                @endif
              </td>
              <td class="py-4 px-4 sm:px-6 whitespace-nowrap text-right">
                @if ($c['status'] !== 'Selesai Ditangani')
                  <form action="{{ url('/admin/feedback/' . $c['id'] . '/resolve') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-primary hover:bg-primary-container text-white text-xs font-extrabold cursor-pointer">
                      Tandai Selesai Ditangani
                    </button>
                  </form>
                @else
                  <span class="text-xs font-bold text-emerald-700">Resolved ✓</span>
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <!-- Daftar Rating & Ulasan Pelanggan -->
    <div class="rounded-3xl bg-surface-container-lowest p-6 border border-slate-200/80 shadow-sm flex flex-col gap-4">
      <div>
        <span class="text-[11px] font-extrabold text-primary uppercase tracking-wider">CUSTOMER REVIEWS &amp; RATINGS (4.9 / 5.0)</span>
        <h3 class="text-base sm:text-lg font-extrabold text-on-surface">Ulasan Terbaru Pelanggan SHIFT</h3>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach ($reviews as $rev)
        <div class="p-4 rounded-2xl bg-surface-container-low/60 border border-slate-200/70 flex flex-col justify-between gap-3">
          <div>
            <div class="flex items-center justify-between">
              <span class="font-extrabold text-on-surface text-sm">{{ $rev['customer'] }}</span>
              <span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-extrabold text-xs">
                ★ {{ $rev['rating'] }}
              </span>
            </div>
            <span class="text-[11px] font-bold text-primary block mt-0.5">{{ $rev['service'] }} • Mitra: {{ $rev['mitra'] }}</span>
            <p class="text-xs text-on-surface-variant mt-2 italic leading-relaxed">"{{ $rev['comment'] }}"</p>
          </div>
          <span class="text-[10px] text-slate-400 font-semibold">{{ $rev['date'] }}</span>
        </div>
        @endforeach
      </div>
    </div>

  </section>
@endsection

