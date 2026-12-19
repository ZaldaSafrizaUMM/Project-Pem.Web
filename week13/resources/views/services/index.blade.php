{{-- ========================================================================= --}}
{{-- // WEEK 9 - TASK 03: READ & DELETE MANAJEMEN LAYANAN SHIFT (BLADE VIEW)   --}}
{{-- Menampilkan daftar layanan dari database (Model Service), filter/cari,    --}}
{{-- tombol Tambah Layanan, Edit Layanan, dan Hapus Layanan dengan konfirmasi. --}}
{{-- ========================================================================= --}}
@extends('layouts.shift')

@section('title', 'Manajemen Layanan SHIFT — CRUD Database')

@section('content')
  <!-- Breadcrumb & Header Banner -->
  <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-surface-container-lowest via-surface-container-low/80 to-primary-fixed/30 p-6 sm:p-8 border border-slate-100 shadow-xl">
    <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-secondary-fixed blur-3xl opacity-25 pointer-events-none"></div>
    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
      <div class="flex flex-col gap-2">
        <div class="inline-flex items-center gap-2 text-xs font-bold text-on-surface-variant">
          <a href="{{ route('shift.home') }}" class="hover:text-primary transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-[15px]">home</span> Beranda SHIFT
          </a>
          <span>/</span>
          <span class="text-primary font-extrabold">Manajemen Layanan</span>
        </div>
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-on-surface tracking-tight">
          Manajemen Layanan <span class="text-primary">SHIFT</span>
        </h1>
        <p class="text-xs sm:text-sm text-on-surface-variant max-w-2xl leading-relaxed">
          Kelola seluruh katalog layanan Pindahan &amp; Deep Cleaning SHIFT secara langsung ke database melalui Eloquent Model <code class="font-mono text-primary bg-primary-fixed/40 px-1.5 py-0.5 rounded text-xs">Service</code>. Perubahan akan langsung tampil pada halaman beranda.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-3 shrink-0">
        <a href="{{ route('shift.home') }}#katalog-mvc"
           class="px-5 py-3 rounded-full bg-surface-container-lowest hover:bg-surface-container-high text-on-surface text-xs sm:text-sm font-bold border border-slate-200/80 shadow-sm transition-all inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-[18px] text-primary">visibility</span>
          <span>Lihat Katalog Publik</span>
        </a>
        {{-- // WEEK 9 - TASK 03: Tombol Tambah Layanan (CREATE) --}}
        <a href="{{ route('services.create') }}"
           class="px-6 py-3 rounded-full bg-primary hover:bg-primary-container text-on-primary text-xs sm:text-sm font-extrabold shadow-lg shadow-primary/25 hover:scale-[1.02] active:scale-[0.98] transition-all inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-[20px]">add_circle</span>
          <span>Tambah Layanan</span>
        </a>
      </div>
    </div>
  </section>

  {{-- // WEEK 9 - TASK 03: Notifikasi Flash Session (Create / Update / Delete) --}}
  @if (session('success'))
    <div id="crudSuccessAlert" class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4 shadow-sm flex items-center justify-between gap-3">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]">check_circle</span>
        </div>
        <div>
          <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-700 block">Berhasil Disimpan</span>
          <p class="text-xs sm:text-sm font-semibold text-emerald-950">{{ session('success') }}</p>
        </div>
      </div>
      <button type="button" onclick="document.getElementById('crudSuccessAlert')?.remove()" class="text-emerald-700 hover:text-emerald-900 p-1 rounded-lg cursor-pointer" aria-label="Tutup notifikasi">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>
  @endif

  <!-- KPI Ringkasan Layanan Database -->
  <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="rounded-3xl bg-surface-container-lowest p-5 border border-slate-100 shadow-md flex items-center gap-4">
      <div class="w-12 h-12 rounded-2xl bg-primary-fixed/60 text-primary flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[26px]">widgets</span>
      </div>
      <div>
        <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Total Layanan (DB)</span>
        <div class="text-2xl font-extrabold text-on-surface">{{ $stats['total'] }} <span class="text-xs font-semibold text-on-surface-variant">layanan</span></div>
      </div>
    </div>

    <div class="rounded-3xl bg-surface-container-lowest p-5 border border-slate-100 shadow-md flex items-center gap-4">
      <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[26px]">local_shipping</span>
      </div>
      <div>
        <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Pindahan &amp; Logistik</span>
        <div class="text-2xl font-extrabold text-primary">{{ $stats['moving'] }} <span class="text-xs font-semibold text-on-surface-variant">layanan</span></div>
      </div>
    </div>

    <div class="rounded-3xl bg-surface-container-lowest p-5 border border-slate-100 shadow-md flex items-center gap-4">
      <div class="w-12 h-12 rounded-2xl bg-secondary-container/70 text-on-secondary-container flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[26px]">cleaning_services</span>
      </div>
      <div>
        <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Deep Cleaning &amp; Sanitasi</span>
        <div class="text-2xl font-extrabold text-secondary">{{ $stats['cleaning'] }} <span class="text-xs font-semibold text-on-surface-variant">layanan</span></div>
      </div>
    </div>
  </section>

  <!-- Filter, Search & Tabel Daftar Layanan (READ) -->
  <section class="rounded-3xl bg-surface-container-lowest/95 backdrop-blur-xl border border-slate-100 shadow-xl overflow-hidden flex flex-col">

    <!-- Toolbar Pencarian & Filter Kategori -->
    <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-surface-container-low/40">
      <div class="flex flex-wrap items-center gap-1.5 bg-surface-container-lowest p-1.5 rounded-full border border-slate-200/80 shadow-sm self-start">
        <a href="{{ route('services.index', ['category' => 'all', 'q' => $search]) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all {{ $selectedCategory === 'all' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
          Semua ({{ $stats['total'] }})
        </a>
        <a href="{{ route('services.index', ['category' => 'moving', 'q' => $search]) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all {{ $selectedCategory === 'moving' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
          Pindahan ({{ $stats['moving'] }})
        </a>
        <a href="{{ route('services.index', ['category' => 'cleaning', 'q' => $search]) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all {{ $selectedCategory === 'cleaning' ? 'bg-secondary-container text-on-secondary-container shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
          Deep Cleaning ({{ $stats['cleaning'] }})
        </a>
      </div>

      <form action="{{ route('services.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
        <input type="hidden" name="category" value="{{ $selectedCategory }}"/>
        <div class="relative flex-1 md:w-72">
          <span class="material-symbols-outlined text-[18px] text-outline absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
          <input type="text"
                 name="q"
                 value="{{ $search }}"
                 placeholder="Cari nama, badge, atau deskripsi..."
                 class="w-full pl-10 pr-4 py-2.5 rounded-full bg-surface-container-lowest border border-slate-200 text-xs sm:text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary"/>
        </div>
        <button type="submit" class="px-4 py-2.5 rounded-full bg-primary hover:bg-primary-container text-on-primary text-xs font-bold transition-colors cursor-pointer shrink-0">
          Cari
        </button>
        @if ($search !== '' || $selectedCategory !== 'all')
          <a href="{{ route('services.index') }}" class="px-3.5 py-2.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant text-xs font-bold transition-colors shrink-0">
            Reset
          </a>
        @endif
      </form>
    </div>

    {{-- // WEEK 9 - TASK 03: READ - Daftar Layanan Database (Tabel Desktop + Kartu Mobile) --}}
    @if ($services->isEmpty())
      <div class="p-10 sm:p-14 text-center flex flex-col items-center gap-3">
        <div class="w-16 h-16 rounded-2xl bg-primary-fixed/50 text-primary flex items-center justify-center">
          <span class="material-symbols-outlined text-[32px]">inbox</span>
        </div>
        <h2 class="text-lg sm:text-xl font-extrabold text-on-surface">Belum Ada Data Layanan</h2>
        <p class="text-xs sm:text-sm text-on-surface-variant max-w-md">
          Tidak ditemukan data layanan pada database yang sesuai dengan filter saat ini. Klik tombol di bawah untuk menambahkan layanan baru.
        </p>
        <a href="{{ route('services.create') }}" class="mt-2 px-6 py-3 rounded-full bg-primary hover:bg-primary-container text-on-primary text-xs sm:text-sm font-bold shadow-md transition-all inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-[18px]">add_circle</span>
          <span>Tambah Layanan Baru</span>
        </a>
      </div>
    @else
      <!-- Desktop Table View -->
      <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-slate-100 bg-surface-container-low/60 text-[11px] font-extrabold uppercase tracking-wider text-on-surface-variant">
              <th class="py-4 px-5 w-16">ID</th>
              <th class="py-4 px-4">Layanan SHIFT</th>
              <th class="py-4 px-4">Kategori</th>
              <th class="py-4 px-4">Tarif Dasar</th>
              <th class="py-4 px-4">Badge</th>
              <th class="py-4 px-5 text-right">Aksi CRUD</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-sm">
            @foreach ($services as $service)
              @php
                $ui = $service->ui_meta;
              @endphp
              <tr class="hover:bg-surface-container-low/40 transition-colors">
                <td class="py-4 px-5 font-extrabold text-primary align-top">
                  #{{ $service->id }}
                </td>
                <td class="py-4 px-4 align-top max-w-md">
                  <div class="flex items-start gap-3">
                    <div class="w-11 h-11 rounded-2xl {{ $ui['pill_class'] }} flex items-center justify-center shrink-0 shadow-inner">
                      <span class="material-symbols-outlined text-[22px]">{{ $service->ikon ?: 'local_shipping' }}</span>
                    </div>
                    <div class="min-w-0">
                      <div class="font-extrabold text-on-surface leading-snug">{{ $service->nama }}</div>
                      <p class="text-xs text-on-surface-variant mt-1 line-clamp-2 leading-relaxed">{{ $service->deskripsi }}</p>
                      <span class="text-[11px] font-semibold text-outline mt-1 inline-block">{{ $service->kategori_label }}</span>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-4 align-top whitespace-nowrap">
                  @if ($service->kategori === 'cleaning')
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-xs font-extrabold">
                      <span class="material-symbols-outlined text-[14px]">cleaning_services</span> Deep Cleaning
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-primary-fixed/70 text-primary text-xs font-extrabold">
                      <span class="material-symbols-outlined text-[14px]">local_shipping</span> Pindahan
                    </span>
                  @endif
                </td>
                <td class="py-4 px-4 align-top whitespace-nowrap font-extrabold text-primary">
                  {{ $service->harga_formatted }}
                </td>
                <td class="py-4 px-4 align-top whitespace-nowrap">
                  <span class="px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant text-xs font-bold">
                    {{ $service->badge ?: '-' }}
                  </span>
                </td>
                <td class="py-4 px-5 align-top text-right whitespace-nowrap">
                  <div class="inline-flex items-center gap-2">
                    {{-- // WEEK 9 - TASK 03: Tombol Edit Layanan (UPDATE) --}}
                    <a href="{{ route('services.edit', $service) }}"
                       class="px-3.5 py-2 rounded-full bg-primary-fixed/50 hover:bg-primary text-primary hover:text-on-primary text-xs font-bold transition-all inline-flex items-center gap-1">
                      <span class="material-symbols-outlined text-[15px]">edit</span>
                      <span>Edit</span>
                    </a>

                    {{-- // WEEK 9 - TASK 03: Tombol Hapus Layanan (DELETE dengan konfirmasi) --}}
                    <form action="{{ route('services.destroy', $service) }}"
                          method="POST"
                          class="inline delete-service-form"
                          data-service-name="{{ $service->nama }}"
                          onsubmit="return handleDeleteSubmit(event, this);">
                      @csrf
                      @method('DELETE')
                      <button type="submit"
                              class="px-3.5 py-2 rounded-full bg-error-container/70 hover:bg-error text-on-error-container hover:text-on-error text-xs font-bold transition-all inline-flex items-center gap-1 cursor-pointer">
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

      <!-- Mobile Card View -->
      <div class="md:hidden divide-y divide-slate-100">
        @foreach ($services as $service)
          @php
            $ui = $service->ui_meta;
          @endphp
          <div class="p-4 flex flex-col gap-3">
            <div class="flex items-start justify-between gap-3">
              <div class="flex items-start gap-3 min-w-0">
                <div class="w-11 h-11 rounded-2xl {{ $ui['pill_class'] }} flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-[22px]">{{ $service->ikon ?: 'local_shipping' }}</span>
                </div>
                <div class="min-w-0">
                  <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="text-xs font-extrabold text-primary">#{{ $service->id }}</span>
                    <span class="px-2 py-0.5 rounded-full {{ $ui['badge_color'] }} text-[10px] font-extrabold uppercase">{{ $service->badge ?: 'Tersedia' }}</span>
                  </div>
                  <h3 class="text-sm font-extrabold text-on-surface mt-0.5 leading-snug">{{ $service->nama }}</h3>
                </div>
              </div>
            </div>

            <p class="text-xs text-on-surface-variant leading-relaxed line-clamp-2">{{ $service->deskripsi }}</p>

            <div class="flex items-center justify-between gap-2 pt-1">
              <span class="text-sm font-extrabold text-primary">{{ $service->harga_formatted }}</span>
              <div class="flex items-center gap-2">
                <a href="{{ route('services.edit', $service) }}"
                   class="px-3.5 py-1.5 rounded-full bg-primary-fixed/60 text-primary text-xs font-bold inline-flex items-center gap-1">
                  <span class="material-symbols-outlined text-[15px]">edit</span> Edit
                </a>
                <form action="{{ route('services.destroy', $service) }}"
                      method="POST"
                      class="inline delete-service-form"
                      data-service-name="{{ $service->nama }}"
                      onsubmit="return handleDeleteSubmit(event, this);">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                          class="px-3.5 py-1.5 rounded-full bg-error-container text-on-error-container text-xs font-bold inline-flex items-center gap-1 cursor-pointer">
                    <span class="material-symbols-outlined text-[15px]">delete</span> Hapus
                  </button>
                </form>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </section>

  {{-- // WEEK 9 - TASK 03: Soft UI Modal Konfirmasi Hapus Layanan --}}
  <div id="deleteConfirmModal" class="hidden fixed inset-0 z-50 bg-inverse-surface/45 backdrop-blur-sm flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
    <div class="w-full max-w-md rounded-3xl bg-surface-container-lowest p-6 sm:p-7 shadow-2xl border border-slate-100 flex flex-col gap-4">
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-2xl bg-error-container text-error flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[26px]">warning</span>
        </div>
        <div>
          <span class="text-[11px] font-extrabold uppercase tracking-wider text-error">Konfirmasi Penghapusan</span>
          <h3 id="deleteModalTitle" class="text-lg font-extrabold text-on-surface">Hapus Layanan SHIFT?</h3>
        </div>
      </div>

      <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
        Anda akan menghapus layanan <strong id="deleteModalServiceName" class="text-on-surface"></strong> dari database. Tindakan ini bersifat permanen dan layanan tidak akan tampil lagi di katalog beranda.
      </p>

      <div class="flex items-center justify-end gap-2.5 pt-2">
        <button type="button" onclick="closeDeleteModal()" class="px-5 py-2.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface text-xs sm:text-sm font-bold transition-colors cursor-pointer">
          Batal
        </button>
        <button type="button" id="confirmDeleteBtn" onclick="confirmDeleteSubmit()" class="px-5 py-2.5 rounded-full bg-error hover:bg-on-error-container text-on-error text-xs sm:text-sm font-extrabold shadow-md transition-colors cursor-pointer inline-flex items-center gap-1.5">
          <span class="material-symbols-outlined text-[17px]">delete_forever</span>
          <span>Ya, Hapus Layanan</span>
        </button>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  // // WEEK 9 - TASK 03: Handler Konfirmasi Hapus Soft UI Modal
  let pendingDeleteForm = null;

  function handleDeleteSubmit(event, formElement) {
    if (formElement.dataset.confirmed === 'true') {
      return true;
    }
    event.preventDefault();
    pendingDeleteForm = formElement;

    const modal = document.getElementById('deleteConfirmModal');
    const nameEl = document.getElementById('deleteModalServiceName');
    if (nameEl) {
      nameEl.textContent = '"' + (formElement.dataset.serviceName || 'Layanan ini') + '"';
    }
    if (modal) {
      modal.classList.remove('hidden');
      return false;
    }

    return confirm('Yakin ingin menghapus layanan "' + (formElement.dataset.serviceName || 'ini') + '"?');
  }

  function closeDeleteModal() {
    const modal = document.getElementById('deleteConfirmModal');
    if (modal) modal.classList.add('hidden');
    pendingDeleteForm = null;
  }

  function confirmDeleteSubmit() {
    if (!pendingDeleteForm) return;
    pendingDeleteForm.dataset.confirmed = 'true';
    pendingDeleteForm.submit();
  }
</script>
@endpush
