@php
    /*
     * =========================================================================
     * IMPLEMENTASI WEEK 9 - WEEK 13: ADMIN COMMAND CENTER MANAJEMEN LAYANAN
     * // WEEK 10 - TASK 01 & TASK 02: Controller CRUD + Validation + old()/@error
     * // WEEK 13 - TASK 03: Connect CRUD & JWT to Frontend via Fetch API + Bearer Token
     * =========================================================================
     */
    $activeMenu = 'services';
    $selectedCategory = isset($selectedCategory) ? strtolower(trim((string) $selectedCategory)) : strtolower(trim((string) request()->query('category', 'all')));
    if (!in_array($selectedCategory, ['all', 'moving', 'cleaning'])) {
        $selectedCategory = 'all';
    }
    if (!isset($services)) {
        $services = ($selectedCategory === 'all')
            ? \App\Models\Service::all()
            : \App\Models\Service::where('kategori', $selectedCategory)->get();
    }
    $countAll      = $countAll ?? \App\Models\Service::count();
    $countMoving   = $countMoving ?? \App\Models\Service::where('kategori', 'moving')->count();
    $countCleaning = $countCleaning ?? \App\Models\Service::where('kategori', 'cleaning')->count();
    $totalServices = $totalServices ?? $services->count();
    $editingService = $editingService ?? null;
    $adminJwtToken = session('shift_jwt_token');
@endphp

@extends('admin.layout')

@section('title', 'Manajemen Layanan & Tarif')
@section('subtitle', 'Katalog Layanan & Penetapan Tarif')
@section('header_title', 'Manajemen Layanan & Tarif Katalog SHIFT')

@section('header_actions')
  <form action="{{ route('admin.services.seed') }}" method="POST" class="inline">
    @csrf
    <button type="submit" class="px-4 py-2 rounded-full bg-surface-container hover:bg-surface-container-high text-primary text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer">
      <span class="material-symbols-outlined text-[16px]">sync</span>
      <span>Pulihkan Layanan Standar</span>
    </button>
  </form>
  <a href="{{ route('admin.services.create') }}#form-layanan" onclick="if (typeof window.resetServiceFormMode === 'function') { window.resetServiceFormMode(); }" class="px-4 py-2 rounded-full bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container text-xs font-extrabold shadow-sm transition-all flex items-center gap-1.5">
    <span class="material-symbols-outlined text-[16px]">add_circle</span>
    <span>Tambah Layanan</span>
  </a>
@endsection

@section('content')
  <section id="manajemen-layanan" class="flex flex-col gap-6">

    <!-- NOTIFIKASI DINAMIS OPERASI API -->
    <div id="apiToastBanner" class="hidden rounded-2xl p-4 sm:px-6 flex items-center justify-between gap-4 shadow-md border transition-all">
      <div class="flex items-center gap-3">
        <div id="apiToastIconBox" class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0">
          <span id="apiToastIcon" class="material-symbols-outlined text-[22px]">check_circle</span>
        </div>
        <div>
          <span id="apiToastLabel" class="text-xs font-extrabold uppercase tracking-wider block">Operasi Berhasil</span>
          <p id="apiToastMessage" class="text-xs sm:text-sm font-bold"></p>
        </div>
      </div>
      <button type="button" onclick="document.getElementById('apiToastBanner').classList.add('hidden')" class="w-8 h-8 rounded-lg hover:bg-black/5 flex items-center justify-center cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>

    <!-- FORM TAMBAH / EDIT LAYANAN -->
    <div id="form-layanan" class="rounded-3xl bg-surface-container-lowest p-5 sm:p-8 border {{ $editingService ? 'border-secondary-container ring-4 ring-secondary-container/30' : 'border-slate-200/80' }} shadow-lg flex flex-col gap-5">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
        <div class="flex items-center gap-3">
          <div id="formHeaderIconBox" class="w-11 h-11 rounded-2xl {{ $editingService ? 'bg-secondary-container text-on-secondary-container' : 'bg-primary text-on-primary' }} flex items-center justify-center shrink-0 shadow-sm">
            <span id="formHeaderIcon" class="material-symbols-outlined text-[24px]">{{ $editingService ? 'edit_square' : 'add_box' }}</span>
          </div>
          <div>
            <span id="formModeSubtitle" class="text-[11px] font-extrabold uppercase tracking-wider {{ $editingService ? 'text-secondary' : 'text-primary' }}">
              {{ $editingService ? 'Perbarui Data Layanan' : 'Formulir Layanan Baru' }}
            </span>
            <h2 id="formModeTitle" class="text-base sm:text-xl font-extrabold text-on-surface">
              {{ $editingService ? 'Edit Layanan — ' . $editingService->nama : 'Tambah Layanan Baru' }}
            </h2>
          </div>
        </div>

        <button id="btnCancelEdit" type="button" onclick="window.resetServiceFormMode()" class="{{ $editingService ? '' : 'hidden' }} px-4 py-2 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center gap-1.5 self-start sm:self-auto cursor-pointer">
          <span class="material-symbols-outlined text-[16px]">close</span>
          <span>Batal Edit</span>
        </button>
      </div>

      {{-- // WEEK 10 - TASK 02 & WEEK 13 - TASK 03: Form Tambah & Edit Layanan via Fetch API + Bearer Token --}}
      <form id="serviceCrudForm"
            action="{{ $editingService ? route('admin.services.update', $editingService->id) : route('admin.services.store') }}"
            method="POST"
            data-editing-id="{{ $editingService ? $editingService->id : '' }}"
            novalidate
            class="grid grid-cols-1 md:grid-cols-12 gap-4">
        @csrf
        @if ($editingService)
          @method('PUT')
        @endif

        <!-- Nama Layanan -->
        <div class="md:col-span-5 flex flex-col gap-1.5">
          <label for="inputNama" class="text-xs font-bold text-on-surface">Nama Layanan SHIFT <span class="text-error">*</span></label>
          <input
            type="text"
            id="inputNama"
            name="nama"
            value="{{ old('nama', $editingService ? $editingService->nama : '') }}"
            placeholder="Contoh: Jasa Pindahan Kos & Apartemen VIP"
            class="w-full px-4 py-2.5 rounded-2xl bg-surface-container-low/70 border @error('nama') border-error ring-2 ring-error/30 bg-error-container/10 @else border-slate-200 focus:border-primary focus:bg-white @enderror focus:outline-none text-xs sm:text-sm font-semibold text-on-surface transition-all"
          />
          @error('nama')
            <span class="server-validation-error text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
              <span class="material-symbols-outlined text-[15px]">error</span>
              <span>{{ $message }}</span>
            </span>
          @enderror
          <span id="error-nama" class="client-validation-error hidden text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
            <span class="material-symbols-outlined text-[15px]">error</span>
            <span class="error-text"></span>
          </span>
        </div>

        <!-- Kategori -->
        <div class="md:col-span-3 flex flex-col gap-1.5">
          <label for="inputKategori" class="text-xs font-bold text-on-surface">Kategori Layanan</label>
          @php
            $currentKat = old('kategori', $editingService ? $editingService->kategori : 'moving');
          @endphp
          <select
            id="inputKategori"
            name="kategori"
            class="w-full px-4 py-2.5 rounded-2xl bg-surface-container-low/70 border @error('kategori') border-error ring-2 ring-error/30 bg-error-container/10 @else border-slate-200 focus:border-primary focus:bg-white @enderror focus:outline-none text-xs sm:text-sm font-semibold text-on-surface transition-all"
          >
            <option value="moving" {{ $currentKat === 'moving' ? 'selected' : '' }}>Pindahan &amp; Armada</option>
            <option value="cleaning" {{ $currentKat === 'cleaning' ? 'selected' : '' }}>Deep Cleaning &amp; Sanitasi</option>
          </select>
          @error('kategori')
            <span class="server-validation-error text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
              <span class="material-symbols-outlined text-[15px]">error</span>
              <span>{{ $message }}</span>
            </span>
          @enderror
          <span id="error-kategori" class="client-validation-error hidden text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
            <span class="material-symbols-outlined text-[15px]">error</span>
            <span class="error-text"></span>
          </span>
        </div>

        <!-- Harga Dasar -->
        <div class="md:col-span-2 flex flex-col gap-1.5">
          <label for="inputHarga" class="text-xs font-bold text-on-surface">Tarif Dasar (Rp)</label>
          <input
            type="number"
            id="inputHarga"
            name="harga"
            min="0"
            step="1000"
            value="{{ old('harga', $editingService ? $editingService->harga : '65000') }}"
            class="w-full px-4 py-2.5 rounded-2xl bg-surface-container-low/70 border @error('harga') border-error ring-2 ring-error/30 bg-error-container/10 @else border-slate-200 focus:border-primary focus:bg-white @enderror focus:outline-none text-xs sm:text-sm font-semibold text-on-surface transition-all"
          />
          @error('harga')
            <span class="server-validation-error text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
              <span class="material-symbols-outlined text-[15px]">error</span>
              <span>{{ $message }}</span>
            </span>
          @enderror
          <span id="error-harga" class="client-validation-error hidden text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
            <span class="material-symbols-outlined text-[15px]">error</span>
            <span class="error-text"></span>
          </span>
        </div>

        <!-- Ikon -->
        <div class="md:col-span-2 flex flex-col gap-1.5">
          <label for="inputIkon" class="text-xs font-bold text-on-surface">Ikon Layanan</label>
          @php
            $currentIcon = old('ikon', $editingService ? $editingService->ikon : 'local_shipping');
          @endphp
          <select
            id="inputIkon"
            name="ikon"
            class="w-full px-4 py-2.5 rounded-2xl bg-surface-container-low/70 border @error('ikon') border-error ring-2 ring-error/30 bg-error-container/10 @else border-slate-200 focus:border-primary focus:bg-white @enderror focus:outline-none text-xs sm:text-sm font-semibold text-on-surface transition-all"
          >
            <option value="local_shipping" {{ $currentIcon === 'local_shipping' ? 'selected' : '' }}>🚚 Armada Pick-Up</option>
            <option value="cleaning_services" {{ $currentIcon === 'cleaning_services' ? 'selected' : '' }}>🧹 Deep Cleaning</option>
            <option value="engineering" {{ $currentIcon === 'engineering' ? 'selected' : '' }}>👷 Kru &amp; Helper</option>
            <option value="airport_shuttle" {{ $currentIcon === 'airport_shuttle' ? 'selected' : '' }}>🚛 Truk Engkel Box</option>
            <option value="inventory_2" {{ $currentIcon === 'inventory_2' ? 'selected' : '' }}>📦 Paket Lengkap</option>
            <option value="pest_control" {{ $currentIcon === 'pest_control' ? 'selected' : '' }}>🛡️ Sanitasi &amp; Hama</option>
          </select>
          @error('ikon')
            <span class="server-validation-error text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
              <span class="material-symbols-outlined text-[15px]">error</span>
              <span>{{ $message }}</span>
            </span>
          @enderror
          <span id="error-ikon" class="client-validation-error hidden text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
            <span class="material-symbols-outlined text-[15px]">error</span>
            <span class="error-text"></span>
          </span>
        </div>

        <!-- Deskripsi Layanan -->
        <div class="md:col-span-8 flex flex-col gap-1.5">
          <label for="inputDeskripsi" class="text-xs font-bold text-on-surface">Deskripsi Layanan <span class="text-error">*</span></label>
          <textarea
            id="inputDeskripsi"
            name="deskripsi"
            rows="2"
            placeholder="Tuliskan deskripsi lengkap cakupan layanan SHIFT..."
            class="w-full px-4 py-2.5 rounded-2xl bg-surface-container-low/70 border @error('deskripsi') border-error ring-2 ring-error/30 bg-error-container/10 @else border-slate-200 focus:border-primary focus:bg-white @enderror focus:outline-none text-xs sm:text-sm font-medium text-on-surface transition-all"
          >{{ old('deskripsi', $editingService ? $editingService->deskripsi : '') }}</textarea>
          @error('deskripsi')
            <span class="server-validation-error text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
              <span class="material-symbols-outlined text-[15px]">error</span>
              <span>{{ $message }}</span>
            </span>
          @enderror
          <span id="error-deskripsi" class="client-validation-error hidden text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
            <span class="material-symbols-outlined text-[15px]">error</span>
            <span class="error-text"></span>
          </span>
        </div>

        <!-- Badge & Submit -->
        <div class="md:col-span-4 flex flex-col justify-between gap-3">
          <div class="flex flex-col gap-1.5">
            <label for="inputBadge" class="text-xs font-bold text-on-surface">Label Highlight Kartu</label>
            <input
              type="text"
              id="inputBadge"
              name="badge"
              value="{{ old('badge', $editingService ? $editingService->badge : 'Armada Siap 24/7') }}"
              placeholder="Contoh: Armada Siap 24/7"
              class="w-full px-4 py-2 rounded-2xl bg-surface-container-low/70 border @error('badge') border-error ring-2 ring-error/30 bg-error-container/10 @else border-slate-200 focus:border-primary focus:bg-white @enderror focus:outline-none text-xs sm:text-sm font-semibold text-on-surface transition-all"
            />
            @error('badge')
              <span class="server-validation-error text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
                <span class="material-symbols-outlined text-[15px]">error</span>
                <span>{{ $message }}</span>
              </span>
            @enderror
            <span id="error-badge" class="client-validation-error hidden text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
              <span class="material-symbols-outlined text-[15px]">error</span>
              <span class="error-text"></span>
            </span>
          </div>

          <button
            id="serviceSubmitBtn"
            type="submit"
            class="w-full py-3 px-5 rounded-full {{ $editingService ? 'bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container' : 'bg-primary hover:bg-primary-container text-on-primary' }} text-xs sm:text-sm font-extrabold shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer"
          >
            <span id="serviceSubmitIcon" class="material-symbols-outlined text-[19px]">{{ $editingService ? 'save' : 'add_circle' }}</span>
            <span id="serviceSubmitText">{{ $editingService ? 'Simpan Perubahan' : 'Simpan Layanan' }}</span>
          </button>
        </div>
      </form>
    </div>

    <!-- TABEL DAFTAR LAYANAN -->
    <div class="rounded-3xl bg-surface-container-lowest border border-slate-200/80 shadow-md overflow-hidden flex flex-col">
      <div class="p-5 sm:px-7 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <span class="text-[11px] font-extrabold text-primary uppercase tracking-wider">Katalog Layanan Aktif</span>
          <h3 id="adminTableServiceHeading" class="text-base sm:text-lg font-extrabold text-on-surface">
            Daftar Layanan &amp; Tarif SHIFT ({{ $totalServices }} Layanan)
          </h3>
        </div>

        <div class="flex flex-wrap items-center gap-2">
          <a href="{{ url('/admin/services?category=all') }}" onclick="if (typeof window.filterServicesViaApi === 'function') { window.filterServicesViaApi('all'); return false; }" id="filterBtn-all" class="px-3 py-1.5 rounded-full text-xs font-bold {{ $selectedCategory === 'all' ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
            Semua (<span id="filterCountAll">{{ $countAll }}</span>)
          </a>
          <a href="{{ url('/admin/services?category=moving') }}" onclick="if (typeof window.filterServicesViaApi === 'function') { window.filterServicesViaApi('moving'); return false; }" id="filterBtn-moving" class="px-3 py-1.5 rounded-full text-xs font-bold {{ $selectedCategory === 'moving' ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
            Pindahan (<span id="filterCountMoving">{{ $countMoving }}</span>)
          </a>
          <a href="{{ url('/admin/services?category=cleaning') }}" onclick="if (typeof window.filterServicesViaApi === 'function') { window.filterServicesViaApi('cleaning'); return false; }" id="filterBtn-cleaning" class="px-3 py-1.5 rounded-full text-xs font-bold {{ $selectedCategory === 'cleaning' ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
            Cleaning (<span id="filterCountCleaning">{{ $countCleaning }}</span>)
          </a>
        </div>
      </div>

      <div id="servicesEmptyState" class="{{ $services->isEmpty() ? '' : 'hidden' }} p-10 text-center flex flex-col items-center gap-3">
        <span class="material-symbols-outlined text-primary text-[36px]">inbox</span>
        <p class="text-sm font-bold text-on-surface">Belum ada layanan yang terdaftar.</p>
        <form action="{{ url('/admin/services/seed') }}" method="POST">
          @csrf
          <button type="submit" class="px-5 py-2.5 rounded-full bg-primary text-on-primary text-xs font-bold cursor-pointer">
            Pulihkan Layanan Standar SHIFT
          </button>
        </form>
      </div>

      <div id="servicesTableContainer" class="{{ $services->isEmpty() ? 'hidden' : '' }} overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-surface-container-low/70 border-b border-slate-200/70 text-[11px] font-extrabold uppercase tracking-wider text-on-surface-variant">
              <th class="py-3.5 px-4 sm:px-6">No</th>
              <th class="py-3.5 px-4">Layanan &amp; Badge</th>
              <th class="py-3.5 px-4">Kategori</th>
              <th class="py-3.5 px-4">Tarif Dasar</th>
              <th class="py-3.5 px-4">Deskripsi</th>
              <th class="py-3.5 px-4 sm:px-6 text-right">Tindakan</th>
            </tr>
          </thead>
          <tbody id="servicesTableBody" class="divide-y divide-slate-100 text-xs sm:text-sm">
            @foreach ($services as $index => $service)
            <tr data-service-id="{{ $service->id }}" class="hover:bg-surface-container-low/40 transition-colors {{ ($editingService && $editingService->id === $service->id) ? 'bg-secondary-fixed/20' : '' }}">
              <td class="py-4 px-4 sm:px-6 font-mono font-extrabold text-primary whitespace-nowrap">
                #{{ sprintf('%02d', $index + 1) }}
              </td>
              <td class="py-4 px-4 min-w-[220px]">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-xl bg-primary-fixed/60 text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">{{ $service->ikon ?: 'local_shipping' }}</span>
                  </div>
                  <div>
                    <span class="font-extrabold text-on-surface block leading-snug">{{ $service->nama }}</span>
                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold uppercase">{{ $service->badge ?: 'Tersedia 24/7' }}</span>
                  </div>
                </div>
              </td>
              <td class="py-4 px-4 whitespace-nowrap">
                <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold uppercase {{ $service->kategori === 'cleaning' ? 'bg-secondary-container text-on-secondary-container' : 'bg-primary-fixed/70 text-primary' }}">
                  {{ $service->kategori === 'cleaning' ? 'Deep Cleaning' : 'Pindahan' }}
                </span>
              </td>
              <td class="py-4 px-4 font-extrabold text-primary whitespace-nowrap">
                {{ $service->harga_formatted }}
              </td>
              <td class="py-4 px-4 max-w-xs text-xs text-on-surface-variant">
                <p class="line-clamp-2">{{ $service->deskripsi }}</p>
              </td>
              <td class="py-4 px-4 sm:px-6 whitespace-nowrap text-right">
                <div class="inline-flex items-center justify-end gap-2">
                  <a href="{{ route('admin.services.edit', $service->id) }}#form-layanan"
                     onclick="if (typeof window.startEditService === 'function') { window.startEditService({{ $service->id }}); return false; }"
                     class="px-3 py-1.5 rounded-xl bg-surface-container hover:bg-primary hover:text-white text-primary font-bold text-xs inline-flex items-center gap-1 transition-all">
                    <span class="material-symbols-outlined text-[15px]">edit</span>
                    <span>Edit</span>
                  </a>

                  <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="inline" onsubmit="if (typeof window.deleteServiceViaApi === 'function') { window.deleteServiceViaApi({{ $service->id }}, '{{ addslashes($service->nama) }}'); return false; } return confirm('Konfirmasi Hapus: Apakah Anda yakin ingin menghapus layanan &quot;{{ addslashes($service->nama) }}&quot;?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-error-container/60 hover:bg-error hover:text-white text-error font-bold text-xs inline-flex items-center gap-1 transition-all cursor-pointer">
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
    </div>

  </section>

  <!-- // WEEK 13 - TASK 03: Script Integrasi CRUD Panel Admin ke REST API + Bearer Token -->
  <script>
    (function() {
      // 1. Sinkronkan Bearer token sesi aktif Admin ke localStorage & memori frontend
      var serverBearerToken = @json($adminJwtToken);
      if (serverBearerToken) {
        try {
          localStorage.setItem('access_token', serverBearerToken);
          localStorage.setItem('shift_jwt_token', serverBearerToken);
          window.__SHIFT_JWT_TOKEN__ = serverBearerToken;
        } catch (e) {}
      }

      function getBearerToken() {
        if (window.__SHIFT_JWT_TOKEN__) return window.__SHIFT_JWT_TOKEN__;
        try {
          return localStorage.getItem('access_token') || localStorage.getItem('shift_jwt_token') || '';
        } catch (e) {
          return '';
        }
      }

      function clearStoredToken() {
        window.__SHIFT_JWT_TOKEN__ = null;
        try {
          localStorage.removeItem('access_token');
          localStorage.removeItem('shift_jwt_token');
        } catch (e) {}
      }

      var state = {
        services: @json($services->values()),
        selectedCategory: @json($selectedCategory),
        editingId: @json($editingService ? $editingService->id : null)
      };

      var form = document.getElementById('serviceCrudForm');
      var formCard = document.getElementById('form-layanan');
      var inputNama = document.getElementById('inputNama');
      var inputKategori = document.getElementById('inputKategori');
      var inputHarga = document.getElementById('inputHarga');
      var inputIkon = document.getElementById('inputIkon');
      var inputDeskripsi = document.getElementById('inputDeskripsi');
      var inputBadge = document.getElementById('inputBadge');
      var submitBtn = document.getElementById('serviceSubmitBtn');
      var submitIcon = document.getElementById('serviceSubmitIcon');
      var submitText = document.getElementById('serviceSubmitText');
      var cancelEditBtn = document.getElementById('btnCancelEdit');

      function escapeHtml(str) {
        return String(str == null ? '' : str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#39;');
      }

      function formatRupiah(nominal) {
        var num = parseInt(nominal || 0, 10);
        if (isNaN(num)) num = 0;
        return 'Rp ' + num.toLocaleString('id-ID');
      }

      function showApiNotice(type, title, message) {
        var banner = document.getElementById('apiToastBanner');
        var iconBox = document.getElementById('apiToastIconBox');
        var icon = document.getElementById('apiToastIcon');
        var label = document.getElementById('apiToastLabel');
        var msg = document.getElementById('apiToastMessage');
        if (!banner) return;

        var staticFlash = document.getElementById('flashSuccessBanner');
        if (staticFlash) staticFlash.remove();

        banner.classList.remove('hidden', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-950', 'bg-error-container/80', 'border-error/30', 'text-on-error-container');
        iconBox.classList.remove('bg-emerald-600', 'bg-error', 'text-white');
        label.classList.remove('text-emerald-700', 'text-error');

        if (type === 'error') {
          banner.classList.add('bg-error-container/80', 'border-error/30', 'text-on-error-container');
          iconBox.classList.add('bg-error', 'text-white');
          label.classList.add('text-error');
          icon.textContent = 'error';
        } else {
          banner.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-950');
          iconBox.classList.add('bg-emerald-600', 'text-white');
          label.classList.add('text-emerald-700');
          icon.textContent = 'check_circle';
        }

        label.textContent = title;
        msg.textContent = message;
        banner.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }

      function clearValidationErrors() {
        document.querySelectorAll('.server-validation-error').forEach(function(el) {
          el.classList.add('hidden');
        });
        document.querySelectorAll('.client-validation-error').forEach(function(el) {
          el.classList.add('hidden');
          var t = el.querySelector('.error-text');
          if (t) t.textContent = '';
        });

        [inputNama, inputKategori, inputHarga, inputIkon, inputDeskripsi, inputBadge].forEach(function(el) {
          if (!el) return;
          el.classList.remove('border-error', 'ring-2', 'ring-error/30', 'bg-error-container/10');
          el.classList.add('border-slate-200');
        });
      }

      function showValidationErrors(errors) {
        clearValidationErrors();
        var fieldMap = {
          nama: inputNama,
          kategori: inputKategori,
          harga: inputHarga,
          ikon: inputIkon,
          deskripsi: inputDeskripsi,
          badge: inputBadge
        };

        Object.keys(errors || {}).forEach(function(field) {
          var messages = errors[field];
          var firstMsg = Array.isArray(messages) ? messages[0] : String(messages);
          var errBox = document.getElementById('error-' + field);
          var inputEl = fieldMap[field];

          if (errBox) {
            var textEl = errBox.querySelector('.error-text');
            if (textEl) textEl.textContent = firstMsg;
            errBox.classList.remove('hidden');
          }
          if (inputEl) {
            inputEl.classList.remove('border-slate-200');
            inputEl.classList.add('border-error', 'ring-2', 'ring-error/30', 'bg-error-container/10');
          }
        });
      }

      function updateCountersAndFilters() {
        var allCount = state.services.length;
        var movingCount = state.services.filter(function(s) { return s.kategori !== 'cleaning'; }).length;
        var cleaningCount = state.services.filter(function(s) { return s.kategori === 'cleaning'; }).length;

        var filtered = state.services.filter(function(s) {
          if (state.selectedCategory === 'all') return true;
          return s.kategori === state.selectedCategory;
        });

        var summaryTotal = document.getElementById('adminSummaryServiceTotal');
        var summarySplit = document.getElementById('adminSummaryServiceSplit');
        var sidebarCount = document.getElementById('adminSidebarServiceCount');
        var tableHeading = document.getElementById('adminTableServiceHeading');
        var fAll = document.getElementById('filterCountAll');
        var fMoving = document.getElementById('filterCountMoving');
        var fCleaning = document.getElementById('filterCountCleaning');

        if (summaryTotal) summaryTotal.textContent = allCount + ' Layanan';
        if (summarySplit) summarySplit.textContent = movingCount + ' Pindahan • ' + cleaningCount + ' Deep Cleaning';
        if (sidebarCount) sidebarCount.textContent = String(allCount);
        if (tableHeading) tableHeading.textContent = 'Daftar Layanan & Tarif SHIFT (' + filtered.length + ' Layanan)';
        if (fAll) fAll.textContent = String(allCount);
        if (fMoving) fMoving.textContent = String(movingCount);
        if (fCleaning) fCleaning.textContent = String(cleaningCount);

        ['all', 'moving', 'cleaning'].forEach(function(cat) {
          var btn = document.getElementById('filterBtn-' + cat);
          if (!btn) return;
          if (state.selectedCategory === cat) {
            btn.className = 'px-3 py-1.5 rounded-full text-xs font-bold bg-primary text-on-primary';
          } else {
            btn.className = 'px-3 py-1.5 rounded-full text-xs font-bold bg-surface-container-low text-on-surface-variant hover:bg-surface-container';
          }
        });
      }

      function renderServicesTable() {
        updateCountersAndFilters();

        var filtered = state.services.filter(function(s) {
          if (state.selectedCategory === 'all') return true;
          return s.kategori === state.selectedCategory;
        });

        var emptyState = document.getElementById('servicesEmptyState');
        var tableContainer = document.getElementById('servicesTableContainer');
        var tbody = document.getElementById('servicesTableBody');
        if (!tbody) return;

        if (filtered.length === 0) {
          if (emptyState) emptyState.classList.remove('hidden');
          if (tableContainer) tableContainer.classList.add('hidden');
          tbody.innerHTML = '';
          return;
        }

        if (emptyState) emptyState.classList.add('hidden');
        if (tableContainer) tableContainer.classList.remove('hidden');

        tbody.innerHTML = filtered.map(function(service, idx) {
          var no = String(idx + 1).padStart(2, '0');
          var isCleaning = service.kategori === 'cleaning';
          var isEditingRow = Number(state.editingId) === Number(service.id);
          var badgeCatClass = isCleaning ? 'bg-secondary-container text-on-secondary-container' : 'bg-primary-fixed/70 text-primary';
          var badgeCatText = isCleaning ? 'Deep Cleaning' : 'Pindahan';
          var rowBgClass = isEditingRow ? 'bg-secondary-fixed/20' : '';

          return (
            '<tr data-service-id="' + Number(service.id) + '" class="hover:bg-surface-container-low/40 transition-colors ' + rowBgClass + '">' +
              '<td class="py-4 px-4 sm:px-6 font-mono font-extrabold text-primary whitespace-nowrap">#' + no + '</td>' +
              '<td class="py-4 px-4 min-w-[220px]">' +
                '<div class="flex items-center gap-3">' +
                  '<div class="w-10 h-10 rounded-xl bg-primary-fixed/60 text-primary flex items-center justify-center shrink-0">' +
                    '<span class="material-symbols-outlined text-[20px]">' + escapeHtml(service.ikon || 'local_shipping') + '</span>' +
                  '</div>' +
                  '<div>' +
                    '<span class="font-extrabold text-on-surface block leading-snug">' + escapeHtml(service.nama) + '</span>' +
                    '<span class="inline-block mt-0.5 px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold uppercase">' + escapeHtml(service.badge || 'Tersedia 24/7') + '</span>' +
                  '</div>' +
                '</div>' +
              '</td>' +
              '<td class="py-4 px-4 whitespace-nowrap">' +
                '<span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold uppercase ' + badgeCatClass + '">' + badgeCatText + '</span>' +
              '</td>' +
              '<td class="py-4 px-4 font-extrabold text-primary whitespace-nowrap">' + formatRupiah(service.harga) + '</td>' +
              '<td class="py-4 px-4 max-w-xs text-xs text-on-surface-variant">' +
                '<p class="line-clamp-2">' + escapeHtml(service.deskripsi) + '</p>' +
              '</td>' +
              '<td class="py-4 px-4 sm:px-6 whitespace-nowrap text-right">' +
                '<div class="inline-flex items-center justify-end gap-2">' +
                  '<button type="button" onclick="window.startEditService(' + Number(service.id) + ')" class="px-3 py-1.5 rounded-xl bg-surface-container hover:bg-primary hover:text-white text-primary font-bold text-xs inline-flex items-center gap-1 transition-all cursor-pointer">' +
                    '<span class="material-symbols-outlined text-[15px]">edit</span>' +
                    '<span>Edit</span>' +
                  '</button>' +
                  '<button type="button" onclick="window.deleteServiceViaApi(' + Number(service.id) + ', ' + JSON.stringify(String(service.nama)) + ')" class="px-3 py-1.5 rounded-xl bg-error-container/60 hover:bg-error hover:text-white text-error font-bold text-xs inline-flex items-center gap-1 transition-all cursor-pointer">' +
                    '<span class="material-symbols-outlined text-[15px]">delete</span>' +
                    '<span>Hapus</span>' +
                  '</button>' +
                '</div>' +
              '</td>' +
            '</tr>'
          );
        }).join('');
      }

      // // WEEK 13 - TASK 03: Sinkronkan daftar layanan dari GET /api/services dengan Bearer Token
      async function loadServicesFromApi() {
        var token = getBearerToken();
        if (!token) return;

        try {
          var res = await fetch('/api/services', {
            method: 'GET',
            headers: {
              'Accept': 'application/json',
              'Authorization': 'Bearer ' + token
            }
          });

          if (res.status === 401) {
            handleUnauthorized();
            return;
          }

          if (res.ok) {
            var json = await res.json();
            if (json && Array.isArray(json.data)) {
              state.services = json.data;
              renderServicesTable();
            }
          }
        } catch (err) {
          console.warn('API sync warning:', err);
        }
      }

      function handleUnauthorized() {
        clearStoredToken();
        showApiNotice('error', 'Sesi Kedaluwarsa', 'Sesi autentikasi Anda telah berakhir. Mengalihkan ke halaman masuk...');
        setTimeout(function() {
          window.location.href = '/login';
        }, 1200);
      }

      window.filterServicesViaApi = function(category) {
        state.selectedCategory = category;
        renderServicesTable();
      };

      window.startEditService = function(id) {
        var target = state.services.find(function(s) { return Number(s.id) === Number(id); });
        if (!target) return;

        clearValidationErrors();
        state.editingId = Number(target.id);
        if (form) form.setAttribute('data-editing-id', String(target.id));

        if (inputNama) inputNama.value = target.nama || '';
        if (inputKategori) inputKategori.value = target.kategori || 'moving';
        if (inputHarga) inputHarga.value = target.harga != null ? target.harga : 50000;
        if (inputIkon) inputIkon.value = target.ikon || 'local_shipping';
        if (inputDeskripsi) inputDeskripsi.value = target.deskripsi || '';
        if (inputBadge) inputBadge.value = target.badge || 'Armada Siap 24/7';

        var formHeaderIconBox = document.getElementById('formHeaderIconBox');
        var formHeaderIcon = document.getElementById('formHeaderIcon');
        var formModeSubtitle = document.getElementById('formModeSubtitle');
        var formModeTitle = document.getElementById('formModeTitle');

        if (formCard) {
          formCard.classList.remove('border-slate-200/80');
          formCard.classList.add('border-secondary-container', 'ring-4', 'ring-secondary-container/30');
        }
        if (formHeaderIconBox) {
          formHeaderIconBox.classList.remove('bg-primary', 'text-on-primary');
          formHeaderIconBox.classList.add('bg-secondary-container', 'text-on-secondary-container');
        }
        if (formHeaderIcon) formHeaderIcon.textContent = 'edit_square';
        if (formModeSubtitle) {
          formModeSubtitle.classList.remove('text-primary');
          formModeSubtitle.classList.add('text-secondary');
          formModeSubtitle.textContent = 'Perbarui Data Layanan';
        }
        if (formModeTitle) formModeTitle.textContent = 'Edit Layanan — ' + (target.nama || '');
        if (cancelEditBtn) cancelEditBtn.classList.remove('hidden');

        if (submitBtn) {
          submitBtn.classList.remove('bg-primary', 'hover:bg-primary-container', 'text-on-primary');
          submitBtn.classList.add('bg-secondary-container', 'hover:bg-secondary-fixed', 'text-on-secondary-container');
        }
        if (submitIcon) submitIcon.textContent = 'save';
        if (submitText) submitText.textContent = 'Simpan Perubahan';

        renderServicesTable();
        if (formCard) formCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
      };

      window.resetServiceFormMode = function() {
        clearValidationErrors();
        state.editingId = null;
        if (form) {
          form.setAttribute('data-editing-id', '');
          form.reset();
        }
        if (inputHarga) inputHarga.value = '65000';
        if (inputBadge) inputBadge.value = 'Armada Siap 24/7';
        if (inputKategori) inputKategori.value = 'moving';
        if (inputIkon) inputIkon.value = 'local_shipping';

        var formHeaderIconBox = document.getElementById('formHeaderIconBox');
        var formHeaderIcon = document.getElementById('formHeaderIcon');
        var formModeSubtitle = document.getElementById('formModeSubtitle');
        var formModeTitle = document.getElementById('formModeTitle');

        if (formCard) {
          formCard.classList.remove('border-secondary-container', 'ring-4', 'ring-secondary-container/30');
          formCard.classList.add('border-slate-200/80');
        }
        if (formHeaderIconBox) {
          formHeaderIconBox.classList.remove('bg-secondary-container', 'text-on-secondary-container');
          formHeaderIconBox.classList.add('bg-primary', 'text-on-primary');
        }
        if (formHeaderIcon) formHeaderIcon.textContent = 'add_box';
        if (formModeSubtitle) {
          formModeSubtitle.classList.remove('text-secondary');
          formModeSubtitle.classList.add('text-primary');
          formModeSubtitle.textContent = 'Formulir Layanan Baru';
        }
        if (formModeTitle) formModeTitle.textContent = 'Tambah Layanan Baru';
        if (cancelEditBtn) cancelEditBtn.classList.add('hidden');

        if (submitBtn) {
          submitBtn.classList.remove('bg-secondary-container', 'hover:bg-secondary-fixed', 'text-on-secondary-container');
          submitBtn.classList.add('bg-primary', 'hover:bg-primary-container', 'text-on-primary');
        }
        if (submitIcon) submitIcon.textContent = 'add_circle';
        if (submitText) submitText.textContent = 'Simpan Layanan';

        renderServicesTable();
      };

      // // WEEK 13 - TASK 03: CREATE (POST /api/services) & UPDATE (PUT /api/services/{id}) via Fetch API
      if (form) {
        form.addEventListener('submit', async function(e) {
          var token = getBearerToken();
          if (!token) {
            // Fallback ke form submit klasik jika token API belum tersedia
            return;
          }

          e.preventDefault();
          clearValidationErrors();

          var editingId = state.editingId || form.getAttribute('data-editing-id');
          var isUpdate = Boolean(editingId);
          var hasFileField = Boolean(form.querySelector('input[type="file"]'));
          var endpoint = isUpdate ? ('/api/services/' + editingId) : '/api/services';

          var originalLabel = submitText ? submitText.textContent : 'Simpan Layanan';
          if (submitBtn) submitBtn.disabled = true;
          if (submitText) submitText.textContent = isUpdate ? 'Memperbarui...' : 'Menyimpan...';

          try {
            var fetchOptions = {
              headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + token
              }
            };

            if (hasFileField) {
              var fd = new FormData(form);
              if (isUpdate) fd.append('_method', 'PUT');
              fetchOptions.method = 'POST';
              fetchOptions.body = fd;
            } else {
              fetchOptions.method = isUpdate ? 'PUT' : 'POST';
              fetchOptions.headers['Content-Type'] = 'application/json';
              fetchOptions.body = JSON.stringify({
                nama: inputNama ? inputNama.value : '',
                kategori: inputKategori ? inputKategori.value : 'moving',
                harga: inputHarga ? inputHarga.value : '',
                ikon: inputIkon ? inputIkon.value : 'local_shipping',
                deskripsi: inputDeskripsi ? inputDeskripsi.value : '',
                badge: inputBadge ? inputBadge.value : ''
              });
            }

            var res = await fetch(endpoint, fetchOptions);
            var data = await res.json().catch(function() { return {}; });

            if (res.status === 401) {
              handleUnauthorized();
              return;
            }

            if (res.status === 422) {
              showValidationErrors(data.errors || {});
              showApiNotice('error', 'Validasi Input Gagal', data.message || 'Mohon periksa kembali data yang Anda masukkan.');
              return;
            }

            if (!res.ok) {
              showApiNotice('error', 'Terjadi Kesalahan', data.message || 'Gagal menyimpan data layanan.');
              return;
            }

            if (isUpdate && data.data) {
              state.services = state.services.map(function(item) {
                return Number(item.id) === Number(data.data.id) ? data.data : item;
              });
              window.resetServiceFormMode();
              showApiNotice('success', 'Operasi Berhasil', data.message || 'Perubahan layanan berhasil disimpan.');
            } else if (data.data) {
              state.services.push(data.data);
              window.resetServiceFormMode();
              showApiNotice('success', 'Operasi Berhasil', (data.message || 'Layanan berhasil ditambahkan.') + ' Katalog pelanggan langsung diperbarui.');
            } else {
              await loadServicesFromApi();
            }
          } catch (err) {
            showApiNotice('error', 'Koneksi Gagal', 'Tidak dapat terhubung ke server layanan. Silakan coba lagi.');
          } finally {
            if (submitBtn) submitBtn.disabled = false;
            if (submitText && !submitBtn.disabled) {
              submitText.textContent = state.editingId ? 'Simpan Perubahan' : 'Simpan Layanan';
            }
          }
        });
      }

      // // WEEK 13 - TASK 03: DELETE (DELETE /api/services/{id}) via Fetch API + Bearer Token
      window.deleteServiceViaApi = async function(id, nama) {
        if (!confirm('Konfirmasi Hapus: Apakah Anda yakin ingin menghapus layanan "' + nama + '"?')) {
          return;
        }

        var token = getBearerToken();
        if (!token) {
          showApiNotice('error', 'Sesi Tidak Valid', 'Silakan masuk kembali untuk menghapus layanan.');
          return;
        }

        try {
          var res = await fetch('/api/services/' + id, {
            method: 'DELETE',
            headers: {
              'Accept': 'application/json',
              'Authorization': 'Bearer ' + token
            }
          });

          var data = await res.json().catch(function() { return {}; });

          if (res.status === 401) {
            handleUnauthorized();
            return;
          }

          if (!res.ok) {
            showApiNotice('error', 'Gagal Menghapus', data.message || 'Layanan tidak dapat dihapus.');
            return;
          }

          state.services = state.services.filter(function(item) {
            return Number(item.id) !== Number(id);
          });

          if (Number(state.editingId) === Number(id)) {
            window.resetServiceFormMode();
          } else {
            renderServicesTable();
          }

          showApiNotice('success', 'Operasi Berhasil', data.message || ('Layanan "' + nama + '" telah berhasil dihapus dari katalog.'));
        } catch (err) {
          showApiNotice('error', 'Koneksi Gagal', 'Tidak dapat menghubungi server saat menghapus layanan.');
        }
      };

      // Muat ulang katalog terbaru dari GET /api/services saat halaman dibuka
      loadServicesFromApi();
    })();
  </script>
@endsection
