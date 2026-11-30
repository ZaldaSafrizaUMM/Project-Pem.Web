{{-- ========================================================================= --}}
{{-- // WEEK 9 - TASK 03: SHARED FORM PARTIAL TAMBAH & EDIT LAYANAN SHIFT      --}}
{{-- Digunakan bersama oleh create.blade.php dan edit.blade.php                --}}
{{-- ========================================================================= --}}
@php
    $isEdit = isset($service) && $service->exists;
    $selectedKategori = old('kategori', $isEdit ? $service->kategori : 'moving');
    $selectedIkon = old('ikon', $isEdit ? ($service->ikon ?: 'local_shipping') : 'local_shipping');
@endphp

@if ($errors->any())
  <div class="rounded-2xl bg-error-container/70 border border-error/25 px-5 py-4 mb-6">
    <div class="flex items-center gap-2 text-on-error-container font-extrabold text-sm mb-1.5">
      <span class="material-symbols-outlined text-[18px]">error</span>
      <span>Periksa kembali input form berikut:</span>
    </div>
    <ul class="list-disc list-inside text-xs sm:text-sm text-on-error-container space-y-1">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
  <!-- Nama Layanan -->
  <div class="md:col-span-2 flex flex-col gap-1.5">
    <label for="nama" class="text-xs sm:text-sm font-extrabold text-on-surface">
      Nama Layanan <span class="text-error">*</span>
    </label>
    <input type="text"
           id="nama"
           name="nama"
           value="{{ old('nama', $isEdit ? $service->nama : '') }}"
           placeholder="Contoh: Jasa Pindahan Apartemen Express"
           class="w-full px-4 py-3 rounded-2xl bg-surface-container-low/70 border @error('nama') border-error ring-2 ring-error/30 bg-error-container/10 @else border-slate-200 @enderror text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all"/>
    @error('nama')
      <span class="text-xs font-semibold text-error flex items-center gap-1 mt-0.5">
        <span class="material-symbols-outlined text-[15px]">error</span>
        <span>{{ $message }}</span>
      </span>
    @enderror
  </div>

  <!-- Kategori Layanan -->
  <div class="flex flex-col gap-1.5">
    <label for="kategori" class="text-xs sm:text-sm font-extrabold text-on-surface">
      Kategori Layanan <span class="text-error">*</span>
    </label>
    <select id="kategori"
            name="kategori"
            class="w-full px-4 py-3 rounded-2xl bg-surface-container-low/70 border @error('kategori') border-error ring-2 ring-error/30 bg-error-container/10 @else border-slate-200 @enderror text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all">
      <option value="moving" {{ $selectedKategori === 'moving' ? 'selected' : '' }}>Pindahan &amp; Logistik (moving)</option>
      <option value="cleaning" {{ $selectedKategori === 'cleaning' ? 'selected' : '' }}>Deep Cleaning &amp; Sanitasi (cleaning)</option>
    </select>
    @error('kategori')
      <span class="text-xs font-semibold text-error flex items-center gap-1 mt-0.5">
        <span class="material-symbols-outlined text-[15px]">error</span>
        <span>{{ $message }}</span>
      </span>
    @enderror
  </div>

  <!-- Label Kategori -->
  <div class="flex flex-col gap-1.5">
    <label for="kategori_label" class="text-xs sm:text-sm font-extrabold text-on-surface">
      Sub-Label Kategori
    </label>
    <input type="text"
           id="kategori_label"
           name="kategori_label"
           value="{{ old('kategori_label', $isEdit ? $service->kategori_label : '') }}"
           placeholder="Contoh: Pindahan & Logistik / Deep Cleaning"
           class="w-full px-4 py-3 rounded-2xl bg-surface-container-low/70 border border-slate-200 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary"/>
    <span class="text-[11px] text-on-surface-variant">Opsional. Otomatis diisi sesuai kategori jika dikosongkan.</span>
  </div>

  <!-- Tarif Dasar (Rupiah) -->
  <div class="flex flex-col gap-1.5">
    <label for="harga" class="text-xs sm:text-sm font-extrabold text-on-surface">
      Tarif Mulai Dari (Rp) <span class="text-error">*</span>
    </label>
    <div class="relative">
      <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xs font-extrabold text-primary">Rp</span>
      <input type="number"
             id="harga"
             name="harga"
             min="0"
             step="1000"
             value="{{ old('harga', $isEdit ? $service->harga : 50000) }}"
             placeholder="50000"
             class="w-full pl-11 pr-4 py-3 rounded-2xl bg-surface-container-low/70 border @error('harga') border-error ring-2 ring-error/30 bg-error-container/10 @else border-slate-200 @enderror text-sm font-bold text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all"/>
    </div>
    @error('harga')
      <span class="text-xs font-semibold text-error flex items-center gap-1 mt-0.5">
        <span class="material-symbols-outlined text-[15px]">error</span>
        <span>{{ $message }}</span>
      </span>
    @enderror
  </div>

  <!-- Badge Layanan -->
  <div class="flex flex-col gap-1.5">
    <label for="badge" class="text-xs sm:text-sm font-extrabold text-on-surface">
      Badge Label Kartu
    </label>
    <input type="text"
           id="badge"
           name="badge"
           value="{{ old('badge', $isEdit ? $service->badge : '') }}"
           placeholder="Contoh: Armada Siap 24/7 atau Populer"
           class="w-full px-4 py-3 rounded-2xl bg-surface-container-low/70 border @error('badge') border-error ring-2 ring-error/30 bg-error-container/10 @else border-slate-200 @enderror text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all"/>
    @error('badge')
      <span class="text-xs font-semibold text-error flex items-center gap-1 mt-0.5">
        <span class="material-symbols-outlined text-[15px]">error</span>
        <span>{{ $message }}</span>
      </span>
    @enderror
  </div>

  <!-- Pilihan Ikon Material Symbols + Preview -->
  <div class="md:col-span-2 flex flex-col gap-1.5">
    <label for="ikon" class="text-xs sm:text-sm font-extrabold text-on-surface">
      Ikon Layanan (Material Symbols)
    </label>
    <div class="flex items-center gap-3">
      <div class="w-12 h-12 rounded-2xl bg-primary-fixed/60 text-primary flex items-center justify-center shrink-0 border border-primary/15">
        <span id="iconPreview" class="material-symbols-outlined text-[26px]">{{ $selectedIkon }}</span>
      </div>
      <select id="ikon"
              name="ikon"
              onchange="document.getElementById('iconPreview').textContent = this.value;"
              class="flex-1 px-4 py-3 rounded-2xl bg-surface-container-low/70 border @error('ikon') border-error ring-2 ring-error/30 bg-error-container/10 @else border-slate-200 @enderror text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all">
        @foreach ($icons as $iconKey => $iconLabel)
          <option value="{{ $iconKey }}" {{ $selectedIkon === $iconKey ? 'selected' : '' }}>{{ $iconLabel }}</option>
        @endforeach
      </select>
    </div>
    @error('ikon')
      <span class="text-xs font-semibold text-error flex items-center gap-1 mt-0.5">
        <span class="material-symbols-outlined text-[15px]">error</span>
        <span>{{ $message }}</span>
      </span>
    @enderror
  </div>

  <!-- Deskripsi Layanan -->
  <div class="md:col-span-2 flex flex-col gap-1.5">
    <label for="deskripsi" class="text-xs sm:text-sm font-extrabold text-on-surface">
      Deskripsi Layanan <span class="text-error">*</span>
    </label>
    <textarea id="deskripsi"
              name="deskripsi"
              rows="4"
              placeholder="Jelaskan cakupan layanan, armada atau alat sanitasi yang digunakan, serta keunggulannya..."
              class="w-full px-4 py-3 rounded-2xl bg-surface-container-low/70 border @error('deskripsi') border-error ring-2 ring-error/30 bg-error-container/10 @else border-slate-200 @enderror text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary leading-relaxed transition-all">{{ old('deskripsi', $isEdit ? $service->deskripsi : '') }}</textarea>
    @error('deskripsi')
      <span class="text-xs font-semibold text-error flex items-center gap-1 mt-0.5">
        <span class="material-symbols-outlined text-[15px]">error</span>
        <span>{{ $message }}</span>
      </span>
    @enderror
  </div>

  <!-- Fitur Unggulan (Opsional) -->
  <div class="md:col-span-2 flex flex-col gap-1.5">
    <label for="fitur" class="text-xs sm:text-sm font-extrabold text-on-surface">
      Daftar Fitur Unggulan (Opsional — 1 fitur per baris)
    </label>
    <textarea id="fitur"
              name="fitur"
              rows="3"
              placeholder="Armada Pick-Up & Truk Engkel Siap&#10;Live GPS Tracking Real-Time&#10;Helper Angkut Profesional Termasuk"
              class="w-full px-4 py-3 rounded-2xl bg-surface-container-low/70 border border-slate-200 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary leading-relaxed">{{ old('fitur', $isEdit ? $service->fitur : '') }}</textarea>
    <span class="text-[11px] text-on-surface-variant">Pisahkan setiap poin dengan baris baru (Enter) atau koma. Jika kosong, sistem mengisi fitur standar kategori.</span>
  </div>
</div>

<!-- Tombol Submit & Batal -->
<div class="mt-8 pt-6 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">
  <a href="{{ route('services.index') }}"
     class="w-full sm:w-auto px-6 py-3 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface text-xs sm:text-sm font-bold text-center transition-colors">
    Batal &amp; Kembali
  </a>
  <button type="submit"
          class="w-full sm:w-auto px-7 py-3.5 rounded-full {{ $isEdit ? 'bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container' : 'bg-primary hover:bg-primary-container text-on-primary' }} text-xs sm:text-sm font-extrabold shadow-lg transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
    <span class="material-symbols-outlined text-[19px]">{{ $isEdit ? 'save' : 'add_circle' }}</span>
    <span>{{ $submitLabel }}</span>
  </button>
</div>
