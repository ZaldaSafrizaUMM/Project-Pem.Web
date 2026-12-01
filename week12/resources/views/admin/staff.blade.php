@php
    /*
     * =========================================================================
     * IMPLEMENTASI WEEK 9 - MITRA AKTIF & ARMADA (/admin/staff)
     * Otomatis menampilkan daftar mitra yang status lamarannya sudah 'disetujui'
     * dari tabel 'mitra_applications' beserta indikator status ketersediaan
     * dan daftar kesiapan armada logistik SHIFT.
     * =========================================================================
     */
    $activeMenu = 'staff';
    $approvedMitras = $approvedMitras ?? \App\Models\MitraApplication::where('status', 'disetujui')->latest()->get();
    $shift = $shift ?? new \App\Support\ShiftPlatformData();
    $fleetSpecs = $shift->getFleetSpecs();
@endphp

@extends('admin.layout')

@section('title', 'Mitra Aktif & Kesiapan Armada')
@section('subtitle', 'Manajemen Personel & Kesiapan Armada')
@section('header_title', 'Daftar Mitra Aktif & Kesiapan Armada SHIFT')

@section('header_actions')
  <a href="{{ url('/admin/mitra') }}" class="px-4 py-2 rounded-full bg-surface-container hover:bg-surface-container-high text-primary text-xs font-bold transition-all flex items-center gap-1.5">
    <span class="material-symbols-outlined text-[16px]">person_search</span>
    <span>Verifikasi Pelamar Baru</span>
  </a>
@endsection

@section('content')
  <section class="flex flex-col gap-7">

    <!-- Tabel Mitra Aktif (Otomatis dari MitraApplication status = 'disetujui') -->
    <div class="rounded-3xl bg-surface-container-lowest border border-slate-200/80 shadow-md overflow-hidden">
      <div class="p-5 sm:px-7 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <span class="text-[11px] font-extrabold text-emerald-700 uppercase tracking-wider">Personel Operasional Terverifikasi</span>
          <h2 class="text-base sm:text-xl font-extrabold text-on-surface">
            Personel Mitra Aktif Terverifikasi ({{ $approvedMitras->count() }} Mitra)
          </h2>
          <p class="text-xs text-on-surface-variant mt-0.5">
            Daftar mitra resmi yang telah lulus verifikasi dokumen dan siap menerima penugasan layanan SHIFT.
          </p>
        </div>
      </div>

      @if ($approvedMitras->isEmpty())
        <div class="p-10 text-center flex flex-col items-center gap-3">
          <span class="material-symbols-outlined text-primary text-[36px]">engineering</span>
          <p class="text-sm font-bold text-on-surface">Belum ada mitra yang disetujui.</p>
          <a href="{{ url('/admin/mitra') }}" class="px-5 py-2.5 rounded-full bg-primary text-white text-xs font-bold">
            Buka Halaman Verifikasi Pendaftar Mitra
          </a>
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-surface-container-low/70 border-b border-slate-200/70 text-[11px] font-extrabold uppercase tracking-wider text-on-surface-variant">
                <th class="py-3.5 px-4 sm:px-6">ID &amp; Nama Mitra</th>
                <th class="py-3.5 px-4">Kontak</th>
                <th class="py-3.5 px-4">Domisili</th>
                <th class="py-3.5 px-4">Bidang Keahlian</th>
                <th class="py-3.5 px-4">Armada</th>
                <th class="py-3.5 px-4">Status Ketersediaan</th>
                <th class="py-3.5 px-4 sm:px-6 text-right">Ubah Ketersediaan</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
              @foreach ($approvedMitras as $mitra)
                @php
                  $avail = $mitra->status_ketersediaan ?: 'Online / Tersedia';
                @endphp
              <tr class="hover:bg-surface-container-low/40 transition-colors">
                <td class="py-4 px-4 sm:px-6 whitespace-nowrap">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-extrabold text-xs">
                      {{ strtoupper(substr($mitra->nama_lengkap, 0, 2)) }}
                    </div>
                    <div>
                      <span class="font-extrabold text-on-surface block">{{ $mitra->nama_lengkap }}</span>
                      <span class="text-[11px] text-emerald-700 font-bold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[13px]">verified</span>
                        Mitra Resmi #{{ sprintf('%02d', $mitra->id) }}
                      </span>
                    </div>
                  </div>
                </td>

                <td class="py-4 px-4 whitespace-nowrap">
                  <span class="font-bold text-on-surface block">{{ $mitra->no_hp }}</span>
                  <span class="text-[11px] text-on-surface-variant block">{{ $mitra->email }}</span>
                </td>

                <td class="py-4 px-4 whitespace-nowrap font-semibold text-on-surface">
                  {{ $mitra->domisili }}
                </td>

                <td class="py-4 px-4 whitespace-nowrap">
                  <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ str_contains(strtolower($mitra->bidang_keahlian), 'clean') ? 'bg-secondary-container/70 text-on-secondary-container' : 'bg-primary-fixed/70 text-primary' }}">
                    {{ $mitra->bidang_keahlian }}
                  </span>
                </td>

                <td class="py-4 px-4 whitespace-nowrap font-bold text-on-surface">
                  {{ $mitra->armada ?: 'Tidak Ada' }}
                </td>

                <td class="py-4 px-4 whitespace-nowrap">
                  @if ($avail === 'Online / Tersedia')
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold inline-flex items-center gap-1.5">
                      <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                      Online / Tersedia
                    </span>
                  @elseif ($avail === 'Sedang Bertugas')
                    <span class="px-3 py-1 rounded-full bg-primary-fixed text-primary text-[11px] font-extrabold inline-flex items-center gap-1.5">
                      <span class="w-2 h-2 rounded-full bg-primary"></span>
                      Sedang Bertugas
                    </span>
                  @else
                    <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-[11px] font-extrabold inline-flex items-center gap-1.5">
                      <span class="w-2 h-2 rounded-full bg-slate-500"></span>
                      Nonaktif
                    </span>
                  @endif
                </td>

                <td class="py-4 px-4 sm:px-6 whitespace-nowrap text-right">
                  <form action="{{ url('/admin/staff/' . $mitra->id . '/availability') }}" method="POST" class="inline-flex items-center gap-2">
                    @csrf
                    <select name="status_ketersediaan" class="px-3 py-1.5 rounded-xl bg-surface-container-low border border-slate-200 text-xs font-bold text-on-surface">
                      <option value="Online / Tersedia" {{ $avail === 'Online / Tersedia' ? 'selected' : '' }}>Online / Tersedia</option>
                      <option value="Sedang Bertugas" {{ $avail === 'Sedang Bertugas' ? 'selected' : '' }}>Sedang Bertugas</option>
                      <option value="Nonaktif" {{ $avail === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-primary hover:bg-primary-container text-white text-xs font-bold cursor-pointer">
                      Simpan
                    </button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>

    <!-- Daftar Ringkas Status Armada (Pick-Up & Truk Engkel) -->
    <div class="rounded-3xl bg-surface-container-lowest p-5 sm:p-7 border border-slate-200/80 shadow-sm flex flex-col gap-4">
      <div>
        <span class="text-[11px] font-extrabold text-primary uppercase tracking-wider">MANAJEMEN ARMADA LOGISTIK SHIFT</span>
        <h3 class="text-base sm:text-lg font-extrabold text-on-surface">Status Kesiapan Unit Armada (Motor Kargo, Pick-Up &amp; Truk Engkel)</h3>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($fleetSpecs as $idx => $fleet)
        <div class="p-4 rounded-2xl bg-surface-container-low/60 border border-slate-200/80 flex flex-col justify-between gap-3">
          <div class="flex items-center justify-between">
            <div class="w-10 h-10 rounded-xl bg-primary-fixed/60 text-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-[22px]">{{ $fleet['icon'] }}</span>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase">
              Siaga 24/7
            </span>
          </div>
          <div>
            <h4 class="font-extrabold text-on-surface text-sm">{{ $fleet['type'] }}</h4>
            <p class="text-xs text-on-surface-variant mt-0.5">Kapasitas: {{ $fleet['capacity'] }}</p>
            <p class="text-[11px] text-slate-500 mt-1">{{ $fleet['best_for'] }}</p>
          </div>
          <div class="pt-2 border-t border-slate-200/70 flex items-center justify-between text-xs font-bold">
            <span class="text-on-surface-variant">Tarif Dasar:</span>
            <span class="text-primary">{{ $fleet['base_rate'] }}</span>
          </div>
        </div>
        @endforeach
      </div>
    </div>

  </section>
@endsection

