@php
    // // WEEK 9 - TASK 03: Mengambil data layanan 100% dari Database via Eloquent Model Service
    $shift = $shift ?? new \App\Support\ShiftPlatformData();
    $selectedCategory = isset($selectedCategory)
        ? strtolower(trim((string) $selectedCategory))
        : strtolower(trim((string) request()->query('category', 'all')));
    if (!in_array($selectedCategory, ['all', 'moving', 'cleaning'], true)) {
        $selectedCategory = 'all';
    }

    if (!isset($services)) {
        $servicesQuery = \App\Models\Service::query()->orderBy('id', 'asc');
        if ($selectedCategory !== 'all') {
            $servicesQuery->where('kategori', $selectedCategory);
        }
        $services = $servicesQuery->get();
    }

    $categoryCounts = $categoryCounts ?? [
        'all'      => \App\Models\Service::count(),
        'moving'   => \App\Models\Service::where('kategori', 'moving')->count(),
        'cleaning' => \App\Models\Service::where('kategori', 'cleaning')->count(),
    ];

    $profile = $profile ?? $shift->getProfile();
    $profile['total_services'] = $categoryCounts['all'];
    $fleetSpecs = $fleetSpecs ?? $shift->getFleetSpecs();
    $trustBadges = $trustBadges ?? $shift->getTrustBadges();
    $whyChooseFeatures = $whyChooseFeatures ?? $shift->getWhyChooseFeatures();
    $totalServices = $totalServices ?? $services->count();
@endphp
{{-- ========================================================================= --}}
{{-- // WEEK 9 - TASK 03: BLADE TEMPLATE SHIFT TERINTEGRASI DATABASE ELOQUENT  --}}
{{-- Seluruh data layanan diambil 100% dinamis melalui Eloquent Model Service  --}}
{{-- ========================================================================= --}}
@extends('layouts.shift')

@section('title', $shift->name . ' — ' . $shift->tagline)

@section('content')
    <!-- ========================================================================= -->
    <!-- HERO BANNER SECTION (CLEAN ON-DEMAND SOFT UI)                             -->
    <!-- ========================================================================= -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-b from-surface-container-lowest via-surface-container-low/70 to-surface-container/40 p-5 sm:p-8 md:p-12 border border-slate-100 shadow-xl">
      <div class="absolute -top-24 -left-24 w-72 sm:w-96 h-72 sm:h-96 rounded-full bg-primary-fixed blur-3xl opacity-40 pointer-events-none"></div>
      <div class="absolute top-1/2 -right-32 w-72 sm:w-[32rem] h-72 sm:h-[32rem] rounded-full bg-tertiary-fixed blur-3xl opacity-35 pointer-events-none"></div>
      <div class="absolute -bottom-20 left-1/3 w-64 sm:w-80 h-64 sm:h-80 rounded-full bg-secondary-fixed blur-3xl opacity-20 pointer-events-none"></div>

      <div class="relative z-10 max-w-4xl mx-auto flex flex-col items-center text-center py-2 sm:py-4">

        <!-- Live Status Pill -->
        <div class="inline-flex flex-wrap items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-1.5 rounded-2xl sm:rounded-full bg-surface-container-high/90 backdrop-blur-md shadow-sm mb-4 border border-slate-200/70 max-w-full text-center">
          <span class="inline-flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span class="text-xs sm:text-sm text-primary tracking-wide uppercase font-extrabold break-words">Sistem Operasional: {{ $shift->status }} ({{ $shift->appVersion }})</span>
          </span>
          <span class="hidden sm:inline text-outline-variant font-body-sm text-body-sm">•</span>
          <span class="text-xs sm:text-sm text-on-surface-variant font-bold break-words">{{ $shift->getGreeting() }}! Hemat s.d 15% untuk Pemesanan via Online Hari Ini!</span>
        </div>

        <!-- Main Headline -->
        <h1 class="font-display text-2xl sm:text-4xl md:text-5xl lg:text-6xl text-on-surface tracking-tight font-extrabold leading-tight break-words">
          Solusi <span class="text-primary bg-clip-text">Pindahan Barang</span> &amp; <span class="text-secondary bg-clip-text">Deep Cleaning</span> Paling Praktis
        </h1>

        <p class="text-sm sm:text-base md:text-lg text-on-surface-variant mt-3 max-w-2xl leading-relaxed break-words">
          Pesan armada angkut (Pickup, Box, Truk Engkel) atau teknisi spesialis deep clean hunian dalam hitungan detik. Melayani area <span class="font-bold text-on-surface">{{ $shift->coverage }}</span> dengan tarif presisi kalkulasi GPS.
        </p>

        <!-- Main Hero CTA Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center gap-3 sm:gap-4 mt-6 w-full justify-center max-w-2xl">
          <button onclick="selectServiceCategory('moving')" type="button" class="w-full sm:w-auto px-6 py-3.5 rounded-full bg-primary hover:bg-primary-container text-on-primary text-sm sm:text-base font-bold shadow-lg shadow-primary/25 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2 cursor-pointer">
            <span class="material-symbols-outlined text-[20px] sm:text-[22px]">local_shipping</span>
            <span>Pesan Jasa Pindahan</span>
          </button>

          <button onclick="selectServiceCategory('cleaning')" type="button" class="w-full sm:w-auto px-6 py-3.5 rounded-full bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container text-sm sm:text-base font-bold shadow-lg shadow-secondary/25 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2 cursor-pointer">
            <span class="material-symbols-outlined text-[20px] sm:text-[22px]">cleaning_services</span>
            <span>Pesan Deep Cleaning</span>
          </button>
        </div>

        <!-- Informasi Utama Platform SHIFT (Soft UI Glass Card) -->
        <div class="w-full max-w-3xl mt-6 p-4 sm:p-6 rounded-2xl bg-surface-container-lowest/90 backdrop-blur-md shadow-md border border-slate-200/80 text-left">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-primary-fixed/60 text-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">info</span>
              </div>
              <div class="min-w-0">
                <span class="text-sm sm:text-base font-bold text-on-surface truncate block">Informasi Utama Platform SHIFT</span>
                <span class="block text-xs text-on-surface-variant font-medium">Laravel MVC + Eloquent ORM Database Integration (Week 9 - Task 03)</span>
              </div>
            </div>
            <div class="flex items-center gap-2 bg-surface-container-high/60 px-3 py-1.5 rounded-full self-start sm:self-auto shrink-0">
              <span class="text-xs text-on-surface-variant font-medium">Status Operasional:</span>
              <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-emerald-700">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                {{ $shift->status }}
              </span>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4 pt-3">
            <div class="flex flex-col min-w-0">
              <span class="text-xs text-on-surface-variant font-medium">Nama Resmi Aplikasi:</span>
              <span class="text-xs sm:text-sm md:text-base font-extrabold text-primary leading-tight mt-0.5 break-words">
                {{ $shift->name }}
              </span>
            </div>
            <div class="flex flex-col min-w-0">
              <span class="text-xs text-on-surface-variant font-medium">Sumber Data Layanan:</span>
              <span class="text-xs sm:text-sm md:text-base font-bold text-on-surface leading-tight mt-0.5 break-words">
                Database via Eloquent Model
              </span>
            </div>
            <div class="flex flex-col min-w-0 sm:col-span-2 md:col-span-1">
              <span class="text-xs text-on-surface-variant font-medium">Periode &amp; Jam Layanan:</span>
              <span class="text-xs sm:text-sm md:text-base font-bold text-secondary leading-tight mt-0.5 break-words">
                {{ $shift->period }}
              </span>
            </div>
          </div>
        </div>

        <!-- Keunggulan & Trust Badges Section -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3 mt-8 pt-6 border-t border-slate-200/60 w-full text-left">
          @foreach ($trustBadges as $badge)
          <div class="flex items-center gap-2.5 p-2.5 rounded-2xl bg-surface-container-lowest/80 backdrop-blur-sm shadow-sm border border-slate-100 min-w-0">
            <div class="w-9 h-9 rounded-xl {{ $badge['color'] }} flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[20px]">{{ $badge['icon'] }}</span>
            </div>
            <div class="flex flex-col min-w-0">
              <span class="text-xs sm:text-sm text-on-surface font-extrabold truncate">{{ $badge['title'] }}</span>
              <span class="text-[11px] text-on-surface-variant truncate">{{ $badge['subtitle'] }}</span>
            </div>
          </div>
          @endforeach
        </div>

      </div>
    </section>

    <!-- ========================================================================= -->
    <!-- // WEEK 9 - TASK 03: SERVICE CATALOG FROM DATABASE (ELOQUENT MODEL)       -->
    <!-- ========================================================================= -->
    <section class="flex flex-col gap-6" id="katalog-mvc">

      <!-- Catalog Header & Filter Control Buttons -->
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
          <span class="text-xs sm:text-sm text-primary font-bold uppercase tracking-wider">Katalog Layanan SHIFT &mdash; Eloquent Database</span>
          <h2 class="text-xl sm:text-2xl md:text-3xl text-on-surface font-extrabold tracking-tight mt-1 break-words">
            Pilihan Layanan Siap Dipesan
          </h2>
          <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
            Seluruh katalog layanan diambil 100% dinamis dari database melalui Model <code class="font-mono text-primary bg-primary-fixed/30 px-1.5 py-0.5 rounded text-xs">App\Models\Service</code>.
          </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-3 self-start lg:self-auto">
          <!-- Filter Pill Buttons (Dynamic DB Counts) -->
          <div class="flex flex-wrap items-center gap-1.5 bg-surface-container-low/80 p-1.5 rounded-full border border-slate-200 shrink-0 shadow-sm">
            <!-- Filter: Semua -->
            <a href="{{ route('shift.home') }}?category=all#katalog-mvc"
               class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all flex items-center gap-1.5 {{ ($selectedCategory === 'all') ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
              <span class="material-symbols-outlined text-[16px]">widgets</span>
              <span>Semua ({{ $categoryCounts['all'] }})</span>
            </a>

            <!-- Filter: Pindahan -->
            <a href="{{ route('shift.home') }}?category=moving#katalog-mvc"
               class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all flex items-center gap-1.5 {{ ($selectedCategory === 'moving') ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
              <span class="material-symbols-outlined text-[16px]">local_shipping</span>
              <span>Pindahan &amp; Armada ({{ $categoryCounts['moving'] }})</span>
            </a>

            <!-- Filter: Deep Cleaning -->
            <a href="{{ route('shift.home') }}?category=cleaning#katalog-mvc"
               class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-all flex items-center gap-1.5 {{ ($selectedCategory === 'cleaning') ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
              <span class="material-symbols-outlined text-[16px]">cleaning_services</span>
              <span>Deep Cleaning ({{ $categoryCounts['cleaning'] }})</span>
            </a>
          </div>

          {{-- // WEEK 9 - TASK 03: Tombol Pintasan ke Halaman CRUD Manajemen Layanan --}}
          <a href="{{ route('services.index') }}"
             class="px-4 py-2.5 rounded-full bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container text-xs sm:text-sm font-extrabold shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-1.5 shrink-0">
            <span class="material-symbols-outlined text-[18px]">edit_note</span>
            <span>Kelola Layanan (CRUD)</span>
          </a>
        </div>
      </div>

      <!-- Result Counter Banner -->
      <div class="flex items-center justify-between gap-2 px-4 py-2.5 rounded-2xl bg-surface-container-low/60 border border-slate-100 text-xs text-on-surface-variant">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[18px]">database</span>
          <span>Menampilkan <strong class="text-on-surface">{{ $totalServices }} Layanan</strong> dari database dalam kategori: <span class="font-extrabold text-primary uppercase">{{ $selectedCategory }}</span></span>
        </div>
        <a href="{{ route('services.create') }}" class="text-xs font-bold text-primary hover:underline hidden sm:inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[15px]">add_circle</span> Tambah Layanan Baru
        </a>
      </div>

      <!-- DYNAMIC SERVICE CARDS GRID (100% DATABASE VIA ELOQUENT) -->
      @if ($services->isEmpty())
        <div class="rounded-3xl bg-surface-container-lowest p-8 sm:p-12 border border-slate-100 shadow-md text-center flex flex-col items-center gap-3">
          <div class="w-16 h-16 rounded-2xl bg-primary-fixed/50 text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[34px]">inventory_2</span>
          </div>
          <h3 class="text-lg sm:text-xl font-extrabold text-on-surface">Belum Ada Layanan di Kategori Ini</h3>
          <p class="text-xs sm:text-sm text-on-surface-variant max-w-md">
            Data layanan pada database saat ini kosong untuk kategori <strong>{{ $selectedCategory }}</strong>. Silakan tambahkan layanan baru melalui panel Manajemen Layanan SHIFT.
          </p>
          <a href="{{ route('services.create') }}" class="mt-2 px-6 py-3 rounded-full bg-primary hover:bg-primary-container text-on-primary text-xs sm:text-sm font-bold shadow-md transition-all inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Layanan Pertama</span>
          </a>
        </div>
      @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
          @foreach ($services as $index => $service)
            @php
              // // WEEK 9 - TASK 03: Ambil properti presentasi dinamis dari Eloquent Model Service
              $nomorFormatted = sprintf('%02d', $index + 1);
              $ui = $service->ui_meta;
              $features = $service->features_list;
            @endphp
          <div class="group relative rounded-3xl bg-surface-container-lowest/90 backdrop-blur-xl p-5 sm:p-6 shadow-xl hover:shadow-2xl transition-all duration-300 flex flex-col justify-between border border-slate-100 overflow-hidden">

            <div class="flex flex-col gap-4 relative z-10">
              <!-- Header: Ikon & Badge Kategori -->
              <div class="flex items-start justify-between gap-2 flex-wrap sm:flex-nowrap">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl {{ $ui['icon_bg'] }} flex items-center justify-center shadow-inner transition-colors duration-300 shrink-0">
                  <span class="material-symbols-outlined text-[28px] sm:text-[32px]">{{ $service->ikon ?: 'local_shipping' }}</span>
                </div>
                <div class="flex items-center gap-1.5 flex-wrap">
                  <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-extrabold">#{{ $nomorFormatted }}</span>
                  <span class="px-2.5 py-1 rounded-full {{ $ui['badge_color'] }} text-xs font-extrabold uppercase tracking-wider">{{ $service->badge ?: 'Tersedia 24/7' }}</span>
                </div>
              </div>

              <!-- Konten: Label, Judul & Deskripsi -->
              <div>
                <span class="text-xs font-extrabold text-primary uppercase tracking-wider">{{ $service->kategori_label ?: 'Layanan SHIFT' }}</span>
                <h3 class="text-lg sm:text-xl text-on-surface font-extrabold {{ $ui['hover_text'] }} transition-colors mt-0.5 break-words leading-snug">
                  {{ $service->nama }}
                </h3>
                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mt-2 line-clamp-3">
                  {{ $service->deskripsi }}
                </p>
              </div>

              <!-- Fitur Unggulan -->
              <div class="p-3 rounded-2xl bg-surface-container-low/60 border border-slate-100">
                <span class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Fitur Unggulan:</span>
                <ul class="flex flex-col gap-1">
                  @foreach ($features as $feature)
                  <li class="flex items-center gap-2 text-xs text-on-surface-variant">
                    <span class="material-symbols-outlined text-[15px] text-emerald-500 shrink-0">check_circle</span>
                    <span class="truncate">{{ $feature }}</span>
                  </li>
                  @endforeach
                </ul>
              </div>

              <!-- Tarif Mulai Dari -->
              <div class="p-3 sm:p-3.5 rounded-2xl bg-surface-container-low/70 border border-slate-100 flex items-center justify-between gap-2 flex-wrap">
                <div class="flex flex-col min-w-0">
                  <span class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">Tarif Mulai Dari</span>
                  <span class="text-base sm:text-lg font-extrabold text-primary">{{ $service->harga_formatted }}</span>
                </div>
                <span class="inline-flex items-center gap-1 text-xs text-emerald-700 font-bold bg-emerald-50 px-2.5 py-1 rounded-full shrink-0">
                  <span class="material-symbols-outlined text-[14px]">verified</span> Terverifikasi
                </span>
              </div>
            </div>

            <!-- Tombol CTA Pesan Layanan & Pintasan Edit -->
            <div class="pt-4 mt-4 border-t border-slate-100 relative z-10 flex items-center gap-2">
              <a href="{{ $ui['link'] }}"
                 onclick="{{ $ui['action_onclick'] }}; return false;"
                 class="flex-1 py-3 sm:py-3.5 px-4 rounded-full {{ $ui['btn_class'] }} text-xs sm:text-sm font-bold flex items-center justify-between shadow-md transition-all cursor-pointer">
                <span class="truncate pr-2">{{ $ui['btn_text'] }}</span>
                <span class="w-7 h-7 rounded-full bg-current/15 flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </span>
              </a>
              <a href="{{ route('services.edit', $service) }}"
                 title="Edit layanan ini"
                 class="w-11 h-11 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface flex items-center justify-center transition-colors shrink-0 border border-slate-200/70">
                <span class="material-symbols-outlined text-[18px] text-primary">edit</span>
              </a>
            </div>

          </div>
          @endforeach
        </div>
      @endif

    </section>

    <!-- ========================================================================= -->
    <!-- SECTION: Spesifikasi Armada Logistik SHIFT                                -->
    <!-- ========================================================================= -->
    <section class="flex flex-col gap-4 sm:gap-6">
      <div>
        <span class="text-xs sm:text-sm text-primary font-bold uppercase tracking-wider">Spesifikasi Armada Logistik</span>
        <h2 class="text-xl sm:text-2xl md:text-3xl text-on-surface font-extrabold tracking-tight mt-1">Armada Siap Jalan 24/7</h2>
        <p class="text-xs sm:text-sm text-on-surface-variant mt-1">Daftar armada logistik yang dikelola secara terpusat oleh sistem data SHIFT.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($fleetSpecs as $fleet)
        <div class="p-5 rounded-3xl bg-surface-container-lowest shadow-sm border border-slate-100 flex flex-col justify-between gap-3">
          <div class="flex flex-col gap-2">
            <div class="w-10 h-10 rounded-2xl bg-primary-fixed/60 text-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[24px]">{{ $fleet['icon'] }}</span>
            </div>
            <h4 class="text-base font-extrabold text-on-surface">{{ $fleet['type'] }}</h4>
            <div class="flex flex-col gap-1 text-xs text-on-surface-variant">
              <div><strong class="text-on-surface">Kapasitas:</strong> {{ $fleet['capacity'] }}</div>
              <div><strong class="text-on-surface">Dimensi:</strong> {{ $fleet['dimension'] }}</div>
              <div class="mt-1 text-[11px] leading-relaxed"><strong class="text-on-surface">Cocok untuk:</strong> {{ $fleet['best_for'] }}</div>
            </div>
          </div>
          <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
            <span class="text-[11px] font-bold text-on-surface-variant">Mulai Dari</span>
            <span class="text-sm font-extrabold text-primary">{{ $fleet['base_rate'] }}</span>
          </div>
        </div>
        @endforeach
      </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SEKSI KEUNGGULAN SHIFT (WHY CHOOSE US)                                    -->
    <!-- ========================================================================= -->
    <section class="rounded-3xl bg-surface-container-low/60 p-5 sm:p-8 md:p-10 border border-slate-100 flex flex-col gap-6">
      <div class="text-center max-w-2xl mx-auto px-2">
        <span class="text-xs sm:text-sm text-primary font-bold uppercase tracking-wider">Mengapa Memilih SHIFT?</span>
        <h2 class="text-xl sm:text-2xl md:text-3xl text-on-surface font-extrabold tracking-tight mt-1 break-words">
          Standar Layanan Logistik &amp; Sanitasi Terbaik
        </h2>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($whyChooseFeatures as $feature)
        <div class="p-4 sm:p-5 rounded-2xl bg-surface-container-lowest shadow-sm border border-slate-100 flex flex-col gap-2 min-w-0">
          <div class="w-10 h-10 rounded-xl {{ $feature['icon_color'] }} flex items-center justify-center font-bold shrink-0">
            <span class="material-symbols-outlined text-[22px]">{{ $feature['icon'] }}</span>
          </div>
          <h4 class="text-sm sm:text-base text-on-surface font-bold break-words">{{ $feature['title'] }}</h4>
          <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">{{ $feature['description'] }}</p>
        </div>
        @endforeach
      </div>
    </section>

    <!-- ========================================================================= -->
    <!-- SEKSI GERBANG MITRA KERJA (JOIN PARTNER SECTION)                          -->
    <!-- ========================================================================= -->
    <section class="rounded-3xl bg-gradient-to-r from-surface-container-lowest via-surface-container-low to-secondary-fixed/30 p-5 sm:p-8 md:p-10 border border-slate-100 shadow-md flex flex-col md:flex-row items-start md:items-center justify-between gap-6 overflow-hidden">
      <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 min-w-0 max-w-full">
        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0 shadow-md">
          <span class="material-symbols-outlined text-[32px] sm:text-[36px]">engineering</span>
        </div>
        <div class="flex flex-col min-w-0">
          <span class="text-xs sm:text-sm text-secondary font-extrabold uppercase tracking-wider">Peluang Karir Profesional</span>
          <h3 class="text-lg sm:text-xl md:text-2xl text-on-surface font-extrabold leading-tight mt-1 break-words">
            Ingin Bergabung Sebagai Mitra SHIFT?
          </h3>
          <p class="text-xs sm:text-sm md:text-base text-on-surface-variant mt-1.5 leading-relaxed break-words">
            Daftarkan diri Anda sebagai Mitra Driver Armada, Helper Angkut, atau Spesialis Deep Clean. Nikmati penghasilan harian menarik &amp; jadwal kerja fleksibel.
          </p>
        </div>
      </div>

      <a href="{{ asset('auth.html') }}?path=mitra-registration" class="w-full md:w-auto px-6 py-3.5 rounded-full bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container text-sm sm:text-base font-extrabold shadow-md transition-all shrink-0 cursor-pointer text-center flex items-center justify-center gap-2">
        <span>Daftar Mitra SHIFT Sekarang</span>
        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
      </a>
    </section>

    <!-- ========================================================================= -->
    <!-- DOKUMENTASI TEKNIS ARSITEKTUR LARAVEL MVC (COLLAPSIBLE ACCORDION PANEL)   -->
    <!-- ========================================================================= -->
    <details class="group rounded-3xl bg-surface-container-low/40 border border-slate-200/70 p-5 sm:p-6 transition-all duration-300">
      <summary class="cursor-pointer font-bold text-sm sm:text-base text-on-surface flex items-center justify-between gap-2 select-none">
        <span class="flex items-center gap-2">
          <span class="w-8 h-8 rounded-xl bg-primary-fixed/60 text-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[18px]">account_tree</span>
          </span>
          <span>Dokumentasi Arsitektur Laravel &amp; Eloquent CRUD (Week 9 - Task 03)</span>
        </span>
        <span class="material-symbols-outlined text-primary group-open:rotate-180 transition-transform duration-200 text-[20px]">
          expand_more
        </span>
      </summary>

      <div class="mt-5 pt-5 border-t border-slate-200/70 flex flex-col gap-6 text-xs sm:text-sm">

        <!-- Alur Kerja Laravel -->
        <div class="flex flex-col gap-2">
          <span class="font-bold text-xs uppercase tracking-wider text-on-surface-variant">Alur Kerja Eksekusi Laravel SHIFT (Database-Driven)</span>
          <div class="grid grid-cols-1 sm:grid-cols-4 gap-2.5 text-xs">
            <div class="p-3 rounded-xl bg-surface-container/70 border border-slate-200 flex flex-col gap-1">
              <span class="text-[10px] font-extrabold text-primary uppercase tracking-wider flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">touch_app</span> 1. Request
              </span>
              <span class="font-bold text-on-surface">Route Parameter</span>
              <code class="text-[11px] font-mono text-primary bg-surface-container-lowest p-1 rounded border border-slate-200 truncate">
                /?category={{ $selectedCategory }}
              </code>
            </div>

            <div class="p-3 rounded-xl bg-primary-fixed/20 border border-primary/20 flex flex-col gap-1">
              <span class="text-[10px] font-extrabold text-primary uppercase tracking-wider flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">tune</span> 2. Controller
              </span>
              <span class="font-bold text-on-surface">ServiceController</span>
              <span class="text-[11px] text-on-surface-variant">Filter kategori: <code class="font-mono text-primary font-bold">'{{ $selectedCategory }}'</code></span>
            </div>

            <div class="p-3 rounded-xl bg-secondary-container/30 border border-secondary/20 flex flex-col gap-1">
              <span class="text-[10px] font-extrabold text-secondary uppercase tracking-wider flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">database</span> 3. Eloquent Model
              </span>
              <span class="font-bold text-on-surface">App\Models\Service</span>
              <span class="text-[11px] text-on-surface-variant">Query DB: <strong class="text-primary font-bold">{{ $totalServices }} layanan</strong></span>
            </div>

            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 flex flex-col gap-1">
              <span class="text-[10px] font-extrabold text-emerald-700 uppercase tracking-wider flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">desktop_windows</span> 4. Blade View
              </span>
              <span class="font-bold text-on-surface">shift.blade.php</span>
              <span class="text-[11px] text-emerald-800">Merender antarmuka Soft UI</span>
            </div>
          </div>
        </div>

        <!-- Ringkasan Profil -->
        <div class="p-4 rounded-2xl bg-surface-container-lowest border border-slate-100 shadow-sm flex flex-col gap-2">
          <span class="font-bold text-xs uppercase tracking-wider text-on-surface-variant">Verifikasi Data Platform SHIFT</span>
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <div><span class="text-slate-400 block text-[10px]">Aplikasi:</span><strong>{{ $profile['name'] }}</strong></div>
            <div><span class="text-slate-400 block text-[10px]">Koordinator:</span><strong>{{ $profile['coordinator'] }}</strong></div>
            <div><span class="text-slate-400 block text-[10px]">Periode:</span><strong>{{ $profile['period'] }}</strong></div>
            <div><span class="text-slate-400 block text-[10px]">Hotline CS:</span><strong>{{ $profile['csHotline'] }}</strong></div>
          </div>
        </div>

      </div>
    </details>
@endsection
