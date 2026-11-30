@php
    /*
     * =========================================================================
     * IMPLEMENTASI WEEK 9 - ADMIN COMMAND CENTER: MANAJEMEN LAYANAN (/admin/services)
     * // WEEK 9 - TASK 01: Tabel 'services' di database via Laravel Migration
     * // WEEK 9 - TASK 02: Eloquent Model Service (Service::all, find, create)
     * // WEEK 9 - TASK 03: Full CRUD (Create, Read, Update, Delete) di Panel Admin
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
  <a href="{{ route('admin.services.create') }}#form-layanan" class="px-4 py-2 rounded-full bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container text-xs font-extrabold shadow-sm transition-all flex items-center gap-1.5">
    <span class="material-symbols-outlined text-[16px]">add_circle</span>
    <span>Tambah Layanan</span>
  </a>
@endsection

@section('content')
  <section id="manajemen-layanan" class="flex flex-col gap-6">

    <!-- FORM TAMBAH / EDIT LAYANAN -->
    <div id="form-layanan" class="rounded-3xl bg-surface-container-lowest p-5 sm:p-8 border {{ $editingService ? 'border-secondary-container ring-4 ring-secondary-container/30' : 'border-slate-200/80' }} shadow-lg flex flex-col gap-5">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-2xl {{ $editingService ? 'bg-secondary-container text-on-secondary-container' : 'bg-primary text-on-primary' }} flex items-center justify-center shrink-0 shadow-sm">
            <span class="material-symbols-outlined text-[24px]">{{ $editingService ? 'edit_square' : 'add_box' }}</span>
          </div>
          <div>
            <span class="text-[11px] font-extrabold uppercase tracking-wider {{ $editingService ? 'text-secondary' : 'text-primary' }}">
              {{ $editingService ? 'Perbarui Data Layanan' : 'Formulir Layanan Baru' }}
            </span>
            <h2 class="text-base sm:text-xl font-extrabold text-on-surface">
              {{ $editingService ? 'Edit Layanan — ' . $editingService->nama : 'Tambah Layanan Baru' }}
            </h2>
          </div>
        </div>

        @if ($editingService)
          <a href="{{ route('admin.services.index') }}" class="px-4 py-2 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center gap-1.5 self-start sm:self-auto">
            <span class="material-symbols-outlined text-[16px]">close</span>
            <span>Batal Edit</span>
          </a>
        @endif
      </div>

      {{-- // WEEK 10 - TASK 02: Form Tambah & Edit Layanan dengan Validasi, old(), dan Pesan Error --}}
      <form action="{{ $editingService ? route('admin.services.update', $editingService->id) : route('admin.services.store') }}" method="POST" novalidate class="grid grid-cols-1 md:grid-cols-12 gap-4">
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
            <span class="text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
              <span class="material-symbols-outlined text-[15px]">error</span>
              <span>{{ $message }}</span>
            </span>
          @enderror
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
            <span class="text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
              <span class="material-symbols-outlined text-[15px]">error</span>
              <span>{{ $message }}</span>
            </span>
          @enderror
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
            <span class="text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
              <span class="material-symbols-outlined text-[15px]">error</span>
              <span>{{ $message }}</span>
            </span>
          @enderror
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
            <span class="text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
              <span class="material-symbols-outlined text-[15px]">error</span>
              <span>{{ $message }}</span>
            </span>
          @enderror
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
            <span class="text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
              <span class="material-symbols-outlined text-[15px]">error</span>
              <span>{{ $message }}</span>
            </span>
          @enderror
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
              <span class="text-[11px] sm:text-xs font-bold text-error flex items-center gap-1 mt-0.5">
                <span class="material-symbols-outlined text-[15px]">error</span>
                <span>{{ $message }}</span>
              </span>
            @enderror
          </div>

          <button
            type="submit"
            class="w-full py-3 px-5 rounded-full {{ $editingService ? 'bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container' : 'bg-primary hover:bg-primary-container text-on-primary' }} text-xs sm:text-sm font-extrabold shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer"
          >
            <span class="material-symbols-outlined text-[19px]">{{ $editingService ? 'save' : 'add_circle' }}</span>
            <span>{{ $editingService ? 'Simpan Perubahan' : 'Simpan Layanan' }}</span>
          </button>
        </div>
      </form>
    </div>

    <!-- TABEL DAFTAR LAYANAN -->
    <div class="rounded-3xl bg-surface-container-lowest border border-slate-200/80 shadow-md overflow-hidden flex flex-col">
      <div class="p-5 sm:px-7 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <span class="text-[11px] font-extrabold text-primary uppercase tracking-wider">Katalog Layanan Aktif</span>
          <h3 class="text-base sm:text-lg font-extrabold text-on-surface">
            Daftar Layanan &amp; Tarif SHIFT ({{ $totalServices }} Layanan)
          </h3>
        </div>

        <div class="flex flex-wrap items-center gap-2">
          <a href="{{ url('/admin/services?category=all') }}" class="px-3 py-1.5 rounded-full text-xs font-bold {{ $selectedCategory === 'all' ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
            Semua ({{ $countAll }})
          </a>
          <a href="{{ url('/admin/services?category=moving') }}" class="px-3 py-1.5 rounded-full text-xs font-bold {{ $selectedCategory === 'moving' ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
            Pindahan ({{ $countMoving }})
          </a>
          <a href="{{ url('/admin/services?category=cleaning') }}" class="px-3 py-1.5 rounded-full text-xs font-bold {{ $selectedCategory === 'cleaning' ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container' }}">
            Cleaning ({{ $countCleaning }})
          </a>
        </div>
      </div>

      @if ($services->isEmpty())
        <div class="p-10 text-center flex flex-col items-center gap-3">
          <span class="material-symbols-outlined text-primary text-[36px]">inbox</span>
          <p class="text-sm font-bold text-on-surface">Belum ada layanan yang terdaftar.</p>
          <form action="{{ url('/admin/services/seed') }}" method="POST">
            @csrf
            <button type="submit" class="px-5 py-2.5 rounded-full bg-primary text-on-primary text-xs font-bold cursor-pointer">
              Pulihkan Layanan Standar SHIFT
            </button>
          </form>
        </div>
      @else
        <div class="overflow-x-auto">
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
            <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
              @foreach ($services as $index => $service)
              <tr class="hover:bg-surface-container-low/40 transition-colors {{ ($editingService && $editingService->id === $service->id) ? 'bg-secondary-fixed/20' : '' }}">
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
                       class="px-3 py-1.5 rounded-xl bg-surface-container hover:bg-primary hover:text-white text-primary font-bold text-xs inline-flex items-center gap-1 transition-all">
                      <span class="material-symbols-outlined text-[15px]">edit</span>
                      <span>Edit</span>
                    </a>

                    <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="inline" onsubmit="return confirm('Konfirmasi Hapus: Apakah Anda yakin ingin menghapus layanan &quot;{{ addslashes($service->nama) }}&quot;?');">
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
      @endif
    </div>

  </section>
@endsection
