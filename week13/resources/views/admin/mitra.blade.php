@php
    /*
     * =========================================================================
     * IMPLEMENTASI WEEK 9 - VERIFIKASI PENDAFTAR MITRA & CEK DOKUMEN (/admin/mitra)
     * Menampilkan daftar pelamar dari MitraApplication::latest()->get(),
     * fitur modal preview dokumen KTP & Dokumen Pendukung, serta aksi
     * Setujui, Tolak, dan Hapus via Eloquent ORM.
     * =========================================================================
     */
    $activeMenu = 'mitra';
    $applications = $applications ?? \App\Models\MitraApplication::latest()->get();
    $filterStatus = request()->query('status', 'all');
    if (in_array($filterStatus, ['pending', 'disetujui', 'ditolak'])) {
        $filteredApps = $applications->where('status', $filterStatus);
    } else {
        $filteredApps = $applications;
    }
@endphp

@extends('admin.layout')

@section('title', 'Verifikasi Pendaftar Mitra & Cek Dokumen')
@section('subtitle', 'Rekrutmen Mitra & Verifikasi Berkas KTP/SIM')
@section('header_title', 'Verifikasi Pendaftar Mitra & Pengecekan Dokumen')

@section('header_actions')
  <a href="{{ url('/daftar-mitra') }}" class="px-4 py-2 rounded-full bg-surface-container hover:bg-surface-container-high text-primary text-xs font-bold transition-all flex items-center gap-1.5">
    <span class="material-symbols-outlined text-[16px]">person_add</span>
    <span>Buka Form Daftar Mitra</span>
  </a>
  <a href="{{ url('/admin/staff') }}" class="px-4 py-2 rounded-full bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container text-xs font-extrabold shadow-sm transition-all flex items-center gap-1.5">
    <span class="material-symbols-outlined text-[16px]">engineering</span>
    <span>Lihat Mitra Aktif</span>
  </a>
@endsection

@section('content')
  <section class="flex flex-col gap-6">

    <!-- Filter Status Bar -->
    <div class="rounded-3xl bg-surface-container-lowest p-5 sm:px-7 border border-slate-200/80 shadow-md flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <span class="text-[11px] font-extrabold text-primary uppercase tracking-wider">Manajemen Rekrutmen Mitra</span>
        <h2 class="text-base sm:text-xl font-extrabold text-on-surface">
          Daftar Pelamar Pekerja &amp; Mitra SHIFT ({{ $filteredApps->count() }} Pelamar)
        </h2>
        <p class="text-xs text-on-surface-variant mt-0.5">
          Klik tombol <strong>Lihat Dokumen</strong> untuk memeriksa keaslian foto/PDF KTP &amp; SIM sebelum menyetujui pelamar menjadi Mitra Aktif.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <a href="{{ url('/admin/mitra?status=all') }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold {{ $filterStatus === 'all' ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
          Semua ({{ $applications->count() }})
        </a>
        <a href="{{ url('/admin/mitra?status=pending') }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold {{ $filterStatus === 'pending' ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
          Pending ({{ $applications->where('status', 'pending')->count() }})
        </a>
        <a href="{{ url('/admin/mitra?status=disetujui') }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold {{ $filterStatus === 'disetujui' ? 'bg-emerald-600 text-white' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
          Disetujui ({{ $applications->where('status', 'disetujui')->count() }})
        </a>
        <a href="{{ url('/admin/mitra?status=ditolak') }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold {{ $filterStatus === 'ditolak' ? 'bg-error text-white' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
          Ditolak ({{ $applications->where('status', 'ditolak')->count() }})
        </a>
      </div>
    </div>

    <!-- Tabel Daftar Pelamar -->
    <div class="rounded-3xl bg-surface-container-lowest border border-slate-200/80 shadow-md overflow-hidden">
      @if ($filteredApps->isEmpty())
        <div class="p-12 text-center flex flex-col items-center gap-3">
          <div class="w-14 h-14 rounded-2xl bg-primary-fixed/50 text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[32px]">person_search</span>
          </div>
          <h3 class="text-base font-extrabold text-on-surface">Belum Ada Data Pelamar Mitra</h3>
          <p class="text-xs text-on-surface-variant max-w-md">
            Silakan buka halaman <a href="{{ url('/daftar-mitra') }}" class="text-primary font-bold underline">/daftar-mitra</a> untuk mengirim lamaran mitra baru beserta unggahan KTP.
          </p>
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-surface-container-low/70 border-b border-slate-200/70 text-[11px] font-extrabold uppercase tracking-wider text-on-surface-variant">
                <th class="py-3.5 px-4 sm:px-6">Nama &amp; Catatan</th>
                <th class="py-3.5 px-4">Kontak</th>
                <th class="py-3.5 px-4">Domisili</th>
                <th class="py-3.5 px-4">Bidang Keahlian</th>
                <th class="py-3.5 px-4">Armada</th>
                <th class="py-3.5 px-4">Dokumen KTP/SIM</th>
                <th class="py-3.5 px-4">Status</th>
                <th class="py-3.5 px-4 sm:px-6 text-right">Aksi Verifikasi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
              @foreach ($filteredApps as $app)
              <tr class="hover:bg-surface-container-low/40 transition-colors">
                <!-- Nama & Catatan -->
                <td class="py-4 px-4 sm:px-6 min-w-[200px]">
                  <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary-fixed/60 text-primary flex items-center justify-center font-extrabold text-xs shrink-0">
                      {{ strtoupper(substr($app->nama_lengkap, 0, 2)) }}
                    </div>
                    <div>
                      <span class="font-extrabold text-on-surface block">{{ $app->nama_lengkap }}</span>
                      <span class="text-[11px] text-slate-400 block">ID #{{ sprintf('%02d', $app->id) }} • {{ $app->created_at ? $app->created_at->format('d M Y H:i') : 'Baru' }}</span>
                      @if (!empty($app->catatan_pelamar))
                        <p class="text-[11px] text-on-surface-variant mt-1 italic line-clamp-2">"{{ $app->catatan_pelamar }}"</p>
                      @endif
                    </div>
                  </div>
                </td>

                <!-- Kontak -->
                <td class="py-4 px-4 whitespace-nowrap">
                  <span class="font-bold text-on-surface block">{{ $app->no_hp }}</span>
                  <span class="text-[11px] text-on-surface-variant block">{{ $app->email }}</span>
                </td>

                <!-- Domisili -->
                <td class="py-4 px-4 whitespace-nowrap font-semibold text-on-surface">
                  {{ $app->domisili }}
                </td>

                <!-- Bidang Keahlian -->
                <td class="py-4 px-4 whitespace-nowrap">
                  <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ str_contains(strtolower($app->bidang_keahlian), 'clean') ? 'bg-secondary-container/60 text-on-secondary-container' : 'bg-primary-fixed/70 text-primary' }}">
                    {{ $app->bidang_keahlian }}
                  </span>
                </td>

                <!-- Armada -->
                <td class="py-4 px-4 whitespace-nowrap font-bold text-on-surface">
                  {{ $app->armada ?: 'Tidak Ada' }}
                </td>

                <!-- Tombol Lihat Dokumen -->
                <td class="py-4 px-4 whitespace-nowrap">
                  <button
                    type="button"
                    onclick="openDocumentPreviewModal({{ json_encode([
                      'id'            => $app->id,
                      'nama'          => $app->nama_lengkap,
                      'bidang'        => $app->bidang_keahlian,
                      'armada'        => $app->armada ?: 'Tidak Ada',
                      'ktp_url'       => $app->ktp_url,
                      'pendukung_url' => $app->pendukung_url,
                      'is_ktp_pdf'    => $app->is_ktp_pdf,
                      'is_pend_pdf'   => $app->is_pendukung_pdf,
                    ]) }})"
                    class="px-3.5 py-2 rounded-xl bg-primary-fixed/60 hover:bg-primary hover:text-white text-primary font-extrabold text-xs inline-flex items-center gap-1.5 transition-all cursor-pointer shadow-sm"
                  >
                    <span class="material-symbols-outlined text-[16px]">visibility</span>
                    <span>Lihat Dokumen</span>
                  </button>
                </td>

                <!-- Status Badge (Kuning: Pending, Hijau: Disetujui, Merah: Ditolak) -->
                <td class="py-4 px-4 whitespace-nowrap">
                  @if ($app->status === 'disetujui')
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300 text-[11px] font-extrabold uppercase inline-flex items-center gap-1">
                      <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                      Disetujui
                    </span>
                  @elseif ($app->status === 'ditolak')
                    <span class="px-3 py-1 rounded-full bg-error-container text-on-error-container border border-error/30 text-[11px] font-extrabold uppercase inline-flex items-center gap-1">
                      <span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                      Ditolak
                    </span>
                  @else
                    <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container border border-secondary/30 text-[11px] font-extrabold uppercase inline-flex items-center gap-1">
                      <span class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-pulse"></span>
                      Pending
                    </span>
                  @endif
                </td>

                <!-- Aksi Verifikasi Admin (Setujui, Tolak, Hapus) -->
                <td class="py-4 px-4 sm:px-6 whitespace-nowrap text-right">
                  <div class="inline-flex items-center justify-end gap-1.5">
                    <!-- Tombol Setujui -->
                    @if ($app->status !== 'disetujui')
                    <form action="{{ url('/admin/mitra/' . $app->id . '/status') }}" method="POST" class="inline">
                      @csrf
                      <input type="hidden" name="status" value="disetujui"/>
                      <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs inline-flex items-center gap-1 transition-all cursor-pointer shadow-sm" title="Setujui menjadi Mitra Aktif">
                        <span class="material-symbols-outlined text-[15px]">check_circle</span>
                        <span>Setujui</span>
                      </button>
                    </form>
                    @endif

                    <!-- Tombol Tolak -->
                    @if ($app->status !== 'ditolak')
                    <form action="{{ url('/admin/mitra/' . $app->id . '/status') }}" method="POST" class="inline">
                      @csrf
                      <input type="hidden" name="status" value="ditolak"/>
                      <button type="submit" class="px-3 py-1.5 rounded-xl bg-amber-100 hover:bg-amber-600 hover:text-white text-amber-900 font-bold text-xs inline-flex items-center gap-1 transition-all cursor-pointer" title="Tolak Lamaran">
                        <span class="material-symbols-outlined text-[15px]">cancel</span>
                        <span>Tolak</span>
                      </button>
                    </form>
                    @endif

                    <!-- Tombol Hapus -->
                    <form action="{{ url('/admin/mitra/' . $app->id) }}" method="POST" class="inline" onsubmit="return confirm('Konfirmasi Hapus: Yakin ingin menghapus data pelamar &quot;{{ addslashes($app->nama_lengkap) }}&quot; secara permanen?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-error-container/60 hover:bg-error hover:text-white text-error font-bold text-xs inline-flex items-center gap-1 transition-all cursor-pointer" title="Hapus Data Pelamar">
                        <span class="material-symbols-outlined text-[15px]">delete</span>
                        <span>Hapus</span>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>

  </section>

  <!-- ========================================================================= -->
  <!-- MODAL PREVIEW CEK DOKUMEN PELAMAR (KTP & DOKUMEN PENDUKUNG)               -->
  <!-- ========================================================================= -->
  <div id="docPreviewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="w-full max-w-4xl rounded-3xl bg-surface-container-lowest border border-slate-200 shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

      <!-- Modal Header -->
      <div class="px-6 py-4 bg-surface-container-low border-b border-slate-200 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center">
            <span class="material-symbols-outlined text-[22px]">fact_check</span>
          </div>
          <div>
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-primary">Inspeksi Dokumen Identitas Mitra</span>
            <h3 id="modalApplicantName" class="text-base sm:text-lg font-extrabold text-on-surface">Nama Pelamar</h3>
          </div>
        </div>
        <button type="button" onclick="closeDocumentPreviewModal()" class="w-9 h-9 rounded-xl bg-white hover:bg-slate-100 text-slate-600 flex items-center justify-center cursor-pointer border border-slate-200">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <!-- Modal Content: Dual Document Viewer -->
      <div class="p-6 overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Panel 1: Dokumen KTP (Wajib) -->
        <div class="flex flex-col gap-3 p-4 rounded-2xl bg-surface-container-low/60 border border-slate-200">
          <div class="flex items-center justify-between">
            <span class="text-xs font-extrabold text-primary uppercase tracking-wider flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[18px]">id_card</span>
              1. Dokumen KTP (Identitas Utama)
            </span>
            <a id="modalKtpOpenTab" href="#" target="_blank" class="text-xs font-bold text-primary hover:underline flex items-center gap-1">
              <span>Buka Tab Baru</span>
              <span class="material-symbols-outlined text-[14px]">open_in_new</span>
            </a>
          </div>
          <div id="modalKtpContainer" class="w-full min-h-[230px] rounded-xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden p-2">
            <!-- Populated by JS -->
          </div>
        </div>

        <!-- Panel 2: Dokumen Pendukung (SIM / SKCK / Foto Diri) -->
        <div class="flex flex-col gap-3 p-4 rounded-2xl bg-surface-container-low/60 border border-slate-200">
          <div class="flex items-center justify-between">
            <span class="text-xs font-extrabold text-secondary uppercase tracking-wider flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[18px]">badge</span>
              2. Dokumen Pendukung (SIM / SKCK / Foto)
            </span>
            <a id="modalPendukungOpenTab" href="#" target="_blank" class="text-xs font-bold text-primary hover:underline flex items-center gap-1">
              <span>Buka Tab Baru</span>
              <span class="material-symbols-outlined text-[14px]">open_in_new</span>
            </a>
          </div>
          <div id="modalPendukungContainer" class="w-full min-h-[230px] rounded-xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden p-2">
            <!-- Populated by JS -->
          </div>
        </div>

      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 bg-surface-container-low border-t border-slate-200 flex items-center justify-between">
        <span id="modalApplicantMeta" class="text-xs font-semibold text-on-surface-variant"></span>
        <button type="button" onclick="closeDocumentPreviewModal()" class="px-5 py-2 rounded-full bg-primary text-white text-xs font-extrabold cursor-pointer">
          Tutup Preview
        </button>
      </div>

    </div>
  </div>

  <script>
    function openDocumentPreviewModal(data) {
      const modal = document.getElementById('docPreviewModal');
      document.getElementById('modalApplicantName').textContent = data.nama + ' (ID #' + data.id + ')';
      document.getElementById('modalApplicantMeta').textContent = 'Bidang: ' + data.bidang + ' • Armada: ' + data.armada;

      const ktpContainer = document.getElementById('modalKtpContainer');
      const ktpLink = document.getElementById('modalKtpOpenTab');
      if (data.ktp_url) {
        ktpLink.href = data.ktp_url;
        ktpLink.classList.remove('hidden');
        if (data.is_ktp_pdf) {
          ktpContainer.innerHTML = `<iframe src="${data.ktp_url}" class="w-full h-60 rounded-lg border-0"></iframe>`;
        } else {
          ktpContainer.innerHTML = `<img src="${data.ktp_url}" alt="KTP ${data.nama}" class="max-h-60 w-auto object-contain rounded-lg shadow-sm"/>`;
        }
      } else {
        ktpLink.classList.add('hidden');
        ktpContainer.innerHTML = `<span class="text-xs text-slate-400">File KTP tidak tersedia</span>`;
      }

      const pendContainer = document.getElementById('modalPendukungContainer');
      const pendLink = document.getElementById('modalPendukungOpenTab');
      if (data.pendukung_url) {
        pendLink.href = data.pendukung_url;
        pendLink.classList.remove('hidden');
        if (data.is_pend_pdf) {
          pendContainer.innerHTML = `<iframe src="${data.pendukung_url}" class="w-full h-60 rounded-lg border-0"></iframe>`;
        } else {
          pendContainer.innerHTML = `<img src="${data.pendukung_url}" alt="Dokumen Pendukung ${data.nama}" class="max-h-60 w-auto object-contain rounded-lg shadow-sm"/>`;
        }
      } else {
        pendLink.classList.add('hidden');
        pendContainer.innerHTML = `<div class="text-center p-4"><span class="material-symbols-outlined text-slate-300 text-[36px] block mb-1">folder_off</span><span class="text-xs text-slate-400">Pelamar tidak melampirkan dokumen pendukung opsional</span></div>`;
      }

      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeDocumentPreviewModal() {
      const modal = document.getElementById('docPreviewModal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }
  </script>
@endsection

