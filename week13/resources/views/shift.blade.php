@php
    /*
     * =========================================================================
     * IMPLEMENTASI WEEK 9 - HALAMAN DEPAN PELANGGAN SHIFT (CUSTOMER VIEW)
     * // WEEK 9 - TASK 01: Tabel 'services' di database via Laravel Migration
     * // WEEK 9 - TASK 02: Eloquent Model Service (Service::all())
     * // WEEK 9 - TASK 03: Katalog Layanan Pelanggan 100% Dinamis dari Database
     * =========================================================================
     */

    // WEEK 9 - TASK 02 & TASK 03: Mengambil data layanan 100% dari database via Eloquent Model Service
    $shift = $shift ?? new \App\Support\ShiftPlatformData();
    $selectedCategory = isset($selectedCategory) ? strtolower(trim((string) $selectedCategory)) : strtolower(trim((string) request()->query('category', 'all')));
    if (!in_array($selectedCategory, ['all', 'moving', 'cleaning'])) {
        $selectedCategory = 'all';
    }
    $profile = $profile ?? $shift->getProfile();

    if (!isset($services)) {
        // WEEK 9 - TASK 02: Penggunaan Service::all() / Eloquent query dari database
        $services = ($selectedCategory === 'all')
            ? \App\Models\Service::all()
            : \App\Models\Service::where('kategori', $selectedCategory)->get();
    }

    $countAll      = $countAll ?? \App\Models\Service::count();
    $countMoving   = $countMoving ?? \App\Models\Service::where('kategori', 'moving')->count();
    $countCleaning = $countCleaning ?? \App\Models\Service::where('kategori', 'cleaning')->count();
    $totalServices = $totalServices ?? $services->count();

    $fleetSpecs = $fleetSpecs ?? $shift->getFleetSpecs();
    $trustBadges = $trustBadges ?? $shift->getTrustBadges();
    $whyChooseFeatures = $whyChooseFeatures ?? $shift->getWhyChooseFeatures();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <meta content="web_standard" name="shell-type"/>
  <title>SHIFT &mdash; Jasa Pindahan &amp; Deep Cleaning Profesional</title>
  <meta name="description" content="{{ $shift->tagline }} - Layanan pindahan kos, rumah, apartemen, dan deep cleaning profesional."/>

  <!-- Google Fonts: Plus Jakarta Sans (SHIFT Typography) -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet"/>
  <!-- Material Symbols Outlined (SHIFT Icon Library) -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

  <!-- Tailwind CSS CDN + Custom SHIFT Design Token Config -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "on-error":                    "#ffffff",
            "on-tertiary-container":       "#fcfcff",
            "surface-container-low":       "#f2f3ff",
            "on-secondary-fixed":          "#231b00",
            "tertiary-fixed-dim":          "#7bd0ff",
            "on-primary-fixed-variant":    "#004b73",
            "surface-dim":                 "#d2d9f4",
            "surface-container-highest":   "#dae2fd",
            "background":                  "#faf8ff",
            "outline-variant":             "#bfc7d2",
            "surface-tint":                "#006398",
            "on-tertiary-fixed-variant":   "#004c69",
            "secondary-fixed-dim":         "#eec200",
            "surface-container":           "#eaedff",
            "on-secondary-fixed-variant":  "#574500",
            "error-container":             "#ffdad6",
            "secondary":                   "#735c00",
            "on-tertiary":                 "#ffffff",
            "on-primary":                  "#ffffff",
            "inverse-primary":             "#93ccff",
            "surface-container-high":      "#e2e7ff",
            "on-secondary":                "#ffffff",
            "on-surface":                  "#131b2e",
            "on-secondary-container":      "#6f5900",
            "inverse-on-surface":          "#eef0ff",
            "outline":                     "#707881",
            "on-background":               "#131b2e",
            "secondary-container":         "#fed01b",
            "primary-fixed":               "#cce5ff",
            "tertiary-fixed":              "#c4e7ff",
            "inverse-surface":             "#283044",
            "on-primary-container":        "#fdfcff",
            "tertiary":                    "#006387",
            "surface-bright":              "#faf8ff",
            "on-tertiary-fixed":           "#001e2c",
            "primary-container":           "#007bb9",
            "primary":                     "#006194",
            "tertiary-container":          "#007da9",
            "primary-fixed-dim":           "#93ccff",
            "error":                       "#ba1a1a",
            "surface-container-lowest":    "#ffffff",
            "surface-variant":             "#dae2fd",
            "on-error-container":          "#93000a",
            "surface":                     "#faf8ff",
            "on-primary-fixed":            "#001d31",
            "on-surface-variant":          "#3f4850",
            "secondary-fixed":             "#ffe083"
          },
          borderRadius: {
            "DEFAULT": "1rem",
            "lg":      "2rem",
            "xl":      "3rem",
            "full":    "9999px"
          },
          fontFamily: {
            "sans":        ["Plus Jakarta Sans", "ui-sans-serif", "system-ui"],
            "headline-sm": ["Plus Jakarta Sans"],
            "label-md":    ["Plus Jakarta Sans"],
            "body-lg":     ["Plus Jakarta Sans"],
            "headline-lg": ["Plus Jakarta Sans"],
            "headline-md": ["Plus Jakarta Sans"],
            "label-lg":    ["Plus Jakarta Sans"],
            "body-md":     ["Plus Jakarta Sans"],
            "body-sm":     ["Plus Jakarta Sans"],
            "headline-xl": ["Plus Jakarta Sans"],
            "label-sm":    ["Plus Jakarta Sans"],
            "display":     ["Plus Jakarta Sans"]
          }
        }
      }
    };
  </script>

  <style>
    @layer base {
      html, body { margin: 0; padding: 0; scroll-behavior: smooth; }
      body { overscroll-behavior: none; font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui; }
      main > :first-child { margin-top: 0 !important; }
      main > :last-child { margin-bottom: 0 !important; }
    }
    ::-webkit-scrollbar { display: none; }
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      user-select: none;
    }
  </style>
</head>
<body class="bg-background font-sans text-on-surface antialiased min-h-screen flex flex-col overflow-x-hidden">

  <!-- HEADER NAVBAR WITH STICKY BLUR -->
  <header class="fixed top-0 left-0 right-0 z-50 bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] border-b border-slate-100">
    <div class="h-20 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-2 sm:gap-4">
      
      <!-- Brand Logo -->
      <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        <a class="flex items-center gap-2 group shrink-0" href="{{ url('/') }}">
          <div class="w-10 h-10 bg-primary rounded-2xl flex items-center justify-center text-white shadow-[0_4px_12px_rgba(0,97,148,0.25)] shrink-0 group-hover:scale-105 transition-transform">
            <span class="material-symbols-outlined text-[24px]">local_shipping</span>
          </div>
          <div class="flex flex-col min-w-0 max-w-[130px] sm:max-w-[200px]">
            <span class="font-headline-sm text-sm sm:text-base font-extrabold text-primary tracking-tight truncate leading-tight">SHIFT</span>
            <span class="font-label-sm text-[10px] sm:text-xs text-on-surface-variant font-semibold uppercase tracking-wider truncate">Pindah &amp; Bersih</span>
          </div>
        </a>
        <div class="hidden lg:flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high/60 shrink-0">
          <span class="material-symbols-outlined text-primary text-[15px]">verified_user</span>
          <span class="font-label-sm text-xs text-on-surface-variant font-medium">Layanan Terjamin</span>
        </div>
      </div>

      <!-- Main Navigation Links (Desktop) -->
      <nav class="hidden md:flex items-center gap-1.5 bg-surface-container-low/80 p-1.5 rounded-full shadow-[0_0_1px_rgba(2,132,199,0.05)]">
        <a aria-current="page" class="px-4 py-1.5 transition-colors {{ ($selectedCategory === 'all') ? 'bg-surface-container-high text-on-surface font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }} rounded-full text-xs sm:text-sm" href="{{ url('/') }}?category=all">Beranda</a>
        <a class="px-4 py-1.5 rounded-full text-xs sm:text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors" href="{{ url('/') }}#katalog-layanan">Katalog Layanan</a>
        <a class="px-4 py-1.5 rounded-full text-xs sm:text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors cursor-pointer" onclick="selectServiceCategory('moving')">Layanan Pindahan</a>
        <a class="px-4 py-1.5 rounded-full text-xs sm:text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors cursor-pointer" onclick="selectServiceCategory('cleaning')">Layanan Deep Clean</a>
        <a class="px-4 py-1.5 rounded-full text-xs sm:text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors" href="{{ asset('history.html') }}">Riwayat &amp; Bantuan</a>
        <a class="px-4 py-1.5 rounded-full text-xs sm:text-sm text-primary font-bold hover:bg-primary-fixed/40 transition-colors" href="{{ url('/daftar-mitra') }}">Daftar Mitra</a>
      </nav>

      <!-- Right Action Controls -->
      <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
        @include('partials.navbar-auth')

        <button id="mobileMenuBtn" type="button" class="md:hidden w-10 h-10 rounded-xl bg-surface-container hover:bg-surface-container-high flex items-center justify-center text-on-surface transition-all cursor-pointer shrink-0" aria-label="Buka Menu Navigasi" onclick="toggleMobileNav()">
          <span id="mobileMenuIcon" class="material-symbols-outlined text-[24px]">menu</span>
        </button>
      </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobileNavMenu" class="hidden md:hidden border-t border-slate-100 bg-surface/95 backdrop-blur-2xl px-4 py-4 shadow-xl flex flex-col gap-2 transition-all duration-300">
      <a class="px-4 py-2.5 rounded-xl font-medium text-sm transition-colors {{ ($selectedCategory === 'all') ? 'bg-primary-fixed/50 text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-high' }} flex items-center gap-2" href="{{ url('/') }}?category=all">
        <span class="material-symbols-outlined text-[20px]">home</span> Beranda (Semua)
      </a>
      <a class="px-4 py-2.5 rounded-xl font-medium text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors flex items-center gap-2" href="{{ url('/') }}#katalog-layanan" onclick="toggleMobileNav();">
        <span class="material-symbols-outlined text-[20px]">category</span> Katalog Layanan
      </a>
      <a class="px-4 py-2.5 rounded-xl font-medium text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors flex items-center gap-2 cursor-pointer" onclick="toggleMobileNav(); selectServiceCategory('moving');">
        <span class="material-symbols-outlined text-[20px]">local_shipping</span> Layanan Pindahan
      </a>
      <a class="px-4 py-2.5 rounded-xl font-medium text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors flex items-center gap-2 cursor-pointer" onclick="toggleMobileNav(); selectServiceCategory('cleaning');">
        <span class="material-symbols-outlined text-[20px]">cleaning_services</span> Layanan Deep Clean
      </a>
      <a class="px-4 py-2.5 rounded-xl font-medium text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors flex items-center gap-2" href="{{ asset('history.html') }}">
        <span class="material-symbols-outlined text-[20px]">history</span> Riwayat &amp; Bantuan
      </a>
      <a class="px-4 py-2.5 rounded-xl font-medium text-sm text-primary font-bold hover:bg-primary-fixed/40 transition-colors flex items-center gap-2" href="{{ url('/daftar-mitra') }}">
        <span class="material-symbols-outlined text-[20px]">badge</span> Daftar Mitra
      </a>
      <div class="pt-2 border-t border-slate-100">
        @include('partials.navbar-auth')
      </div>
    </div>
  </header>

  <!-- MAIN VIEW CONTAINER -->
  <main class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16 flex-1 flex flex-col gap-8 sm:gap-12">

    @if (session('success'))
    <div id="homeFlashBanner" class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 sm:px-6 flex items-center justify-between gap-4 shadow-md">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[22px]">check_circle</span>
        </div>
        <p class="text-xs sm:text-sm font-bold text-emerald-950">{{ session('success') }}</p>
      </div>
      <button type="button" onclick="document.getElementById('homeFlashBanner').remove()" class="w-8 h-8 rounded-lg hover:bg-emerald-100 text-emerald-700 flex items-center justify-center cursor-pointer shrink-0">
        <span class="material-symbols-outlined text-[18px]">close</span>
      </button>
    </div>
    @endif

    <!-- HERO BANNER SECTION -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-b from-surface-container-lowest via-surface-container-low/70 to-surface-container/40 p-5 sm:p-8 md:p-12 border border-slate-100 shadow-xl">
      <div class="absolute -top-24 -left-24 w-72 sm:w-96 h-72 sm:h-96 rounded-full bg-primary-fixed blur-3xl opacity-40 pointer-events-none"></div>
      <div class="absolute top-1/2 -right-32 w-72 sm:w-[32rem] h-72 sm:h-[32rem] rounded-full bg-tertiary-fixed blur-3xl opacity-35 pointer-events-none"></div>
      <div class="absolute -bottom-20 left-1/3 w-64 sm:w-80 h-64 sm:h-80 rounded-full bg-secondary-fixed blur-3xl opacity-20 pointer-events-none"></div>

      <div class="relative z-10 max-w-4xl mx-auto flex flex-col items-center text-center py-2 sm:py-4">
        
        <!-- Live Status Pill -->
        <div class="inline-flex flex-wrap items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-1.5 rounded-2xl sm:rounded-full bg-surface-container-high/90 backdrop-blur-md shadow-sm mb-4 border border-slate-200/70 max-w-full text-center">
          <span class="inline-flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span class="text-xs sm:text-sm text-primary tracking-wide uppercase font-extrabold break-words">Operasional 24/7 • Armada &amp; Teknisi Siaga</span>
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
        <div class="flex flex-col sm:flex-row items-center gap-3 sm:gap-4 mt-6 w-full justify-center max-w-md">
          <button onclick="selectServiceCategory('moving')" type="button" class="w-full sm:w-auto px-6 py-3.5 rounded-full bg-primary hover:bg-primary-container text-on-primary text-sm sm:text-base font-bold shadow-lg shadow-primary/25 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2 cursor-pointer">
            <span class="material-symbols-outlined text-[20px] sm:text-[22px]">local_shipping</span>
            <span>Pesan Jasa Pindahan</span>
          </button>

          <button onclick="selectServiceCategory('cleaning')" type="button" class="w-full sm:w-auto px-6 py-3.5 rounded-full bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container text-sm sm:text-base font-bold shadow-lg shadow-secondary/25 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2 cursor-pointer">
            <span class="material-symbols-outlined text-[20px] sm:text-[22px]">cleaning_services</span>
            <span>Pesan Deep Cleaning</span>
          </button>
        </div>

        <!-- Informasi Utama Platform SHIFT -->
        <div class="w-full max-w-3xl mt-6 p-4 sm:p-6 rounded-2xl bg-surface-container-lowest/90 backdrop-blur-md shadow-md border border-slate-200/80 text-left">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-primary-fixed/60 text-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">verified</span>
              </div>
              <div class="min-w-0">
                <span class="text-sm sm:text-base font-bold text-on-surface truncate block">Layanan On-Demand Terintegrasi</span>
                <span class="block text-xs text-on-surface-variant font-medium">Pindahan Kos, Rumah, Apartemen &amp; Deep Cleaning Bersertifikasi</span>
              </div>
            </div>
            <div class="flex items-center gap-2 bg-surface-container-high/60 px-3 py-1.5 rounded-full self-start sm:self-auto shrink-0">
              <span class="text-xs text-on-surface-variant font-medium">Status Katalog:</span>
              <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-emerald-700">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                {{ $countAll }} Layanan Tersedia
              </span>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4 pt-3">
            <div class="flex flex-col min-w-0">
              <span class="text-xs text-on-surface-variant font-medium">Platform Resmi:</span>
              <span class="text-xs sm:text-sm md:text-base font-extrabold text-primary leading-tight mt-0.5 break-words">
                {{ $shift->name }}
              </span>
            </div>
            <div class="flex flex-col min-w-0">
              <span class="text-xs text-on-surface-variant font-medium">Jaminan Kualitas:</span>
              <span class="text-xs sm:text-sm md:text-base font-bold text-on-surface leading-tight mt-0.5 break-words">
                Asuransi Kargo &amp; Garansi Bersih
              </span>
            </div>
            <div class="flex flex-col min-w-0 sm:col-span-2 md:col-span-1">
              <span class="text-xs text-on-surface-variant font-medium">Jam Operasional:</span>
              <span class="text-xs sm:text-sm md:text-base font-bold text-secondary leading-tight mt-0.5 break-words">
                Setiap Hari (24/7 Nonstop)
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

    <!-- KATALOG LAYANAN PELANGGAN -->
    <section class="flex flex-col gap-6" id="katalog-layanan">
      
      <!-- Catalog Header & Filter Control Buttons -->
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
          <span class="text-xs sm:text-sm text-primary font-bold uppercase tracking-wider">Katalog Layanan SHIFT</span>
          <h2 class="text-xl sm:text-2xl md:text-3xl text-on-surface font-extrabold tracking-tight mt-1 break-words">
            Pilihan Layanan Siap Dipesan
          </h2>
          <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
            Pilih paket layanan pindahan armada maupun deep cleaning sesuai kebutuhan hunian Anda dengan tarif transparan.
          </p>
        </div>

        <!-- Filter Pill Buttons -->
        {{-- // WEEK 13 - TASK 02: Filter kategori dinamis terhubung ke data layanan dari /api/services --}}
        <div class="flex flex-wrap items-center gap-1.5 bg-surface-container-low/80 p-1.5 rounded-full border border-slate-200 self-start md:self-auto shrink-0 shadow-sm">
          
          <!-- Filter: Semua -->
          <a href="{{ url('/') }}?category=all#katalog-layanan"
             data-filter-category="all"
             onclick="return handleCatalogCategoryClick(event, 'all')"
             class="catalog-filter-btn px-3.5 py-1.5 rounded-full text-xs font-bold transition-all flex items-center gap-1.5 {{ ($selectedCategory === 'all') ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
            <span class="material-symbols-outlined text-[16px]">widgets</span>
            <span>Semua (<span id="countAllBadge">{{ $countAll }}</span>)</span>
          </a>

          <!-- Filter: Pindahan -->
          <a href="{{ url('/') }}?category=moving#katalog-layanan"
             data-filter-category="moving"
             onclick="return handleCatalogCategoryClick(event, 'moving')"
             class="catalog-filter-btn px-3.5 py-1.5 rounded-full text-xs font-bold transition-all flex items-center gap-1.5 {{ ($selectedCategory === 'moving') ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
            <span class="material-symbols-outlined text-[16px]">local_shipping</span>
            <span>Pindahan &amp; Armada (<span id="countMovingBadge">{{ $countMoving }}</span>)</span>
          </a>

          <!-- Filter: Deep Cleaning -->
          <a href="{{ url('/') }}?category=cleaning#katalog-layanan"
             data-filter-category="cleaning"
             onclick="return handleCatalogCategoryClick(event, 'cleaning')"
             class="catalog-filter-btn px-3.5 py-1.5 rounded-full text-xs font-bold transition-all flex items-center gap-1.5 {{ ($selectedCategory === 'cleaning') ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
            <span class="material-symbols-outlined text-[16px]">cleaning_services</span>
            <span>Deep Cleaning (<span id="countCleaningBadge">{{ $countCleaning }}</span>)</span>
          </a>

        </div>
      </div>

      <!-- Result Counter Banner -->
      <div class="flex items-center justify-between gap-2 px-4 py-2.5 rounded-2xl bg-surface-container-low/60 border border-slate-100 text-xs text-on-surface-variant">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[18px]">filter_list</span>
          <span>Menampilkan <strong id="servicesTotalCount" class="text-on-surface">{{ $totalServices }} Layanan</strong> untuk kategori <span id="servicesActiveCategoryLabel" class="font-extrabold text-primary uppercase">{{ $selectedCategory === 'all' ? 'Semua Layanan' : ($selectedCategory === 'cleaning' ? 'Deep Cleaning' : 'Pindahan & Armada') }}</span></span>
        </div>
        <button type="button" onclick="loadServicesCatalog(true)" class="text-[11px] font-bold text-primary hover:underline inline-flex items-center gap-1 cursor-pointer">
          <span class="material-symbols-outlined text-[14px]">refresh</span>
          <span class="hidden sm:inline">Perbarui Katalog</span>
        </button>
      </div>

      {{-- // WEEK 13 - TASK 02: Indikator Loading Ringan saat mengambil data layanan --}}
      <div id="servicesLoadingState" class="hidden rounded-2xl bg-surface-container-low/80 border border-primary/15 px-4 py-3 flex items-center justify-center gap-2.5 text-xs sm:text-sm font-semibold text-primary">
        <span class="w-4 h-4 rounded-full border-2 border-primary border-t-transparent animate-spin shrink-0"></span>
        <span>Memuat daftar layanan terbaru...</span>
      </div>

      {{-- // WEEK 13 - TASK 02: Pesan Error Ramah jika permintaan layanan gagal --}}
      <div id="servicesErrorState" class="hidden rounded-3xl bg-error-container/50 border border-error/25 p-6 text-center flex flex-col items-center gap-3">
        <div class="w-12 h-12 rounded-2xl bg-error/10 text-error flex items-center justify-center">
          <span class="material-symbols-outlined text-[26px]">cloud_off</span>
        </div>
        <div class="max-w-md">
          <h3 class="text-sm sm:text-base font-extrabold text-on-error-container">Gagal Memuat Daftar Layanan</h3>
          <p id="servicesErrorMessage" class="text-xs sm:text-sm text-on-error-container/90 mt-1">
            Terjadi kendala saat mengambil data layanan terbaru. Silakan coba beberapa saat lagi.
          </p>
        </div>
        <button type="button" onclick="loadServicesCatalog(true)" class="px-5 py-2.5 rounded-full bg-primary hover:bg-primary-container text-on-primary text-xs font-bold shadow-sm transition-all inline-flex items-center gap-1.5 cursor-pointer">
          <span class="material-symbols-outlined text-[16px]">refresh</span>
          <span>Coba Lagi</span>
        </button>
      </div>

      <!-- DYNAMIC SERVICE CARDS GRID -->
      <div id="servicesEmptyState" class="{{ $services->isEmpty() ? '' : 'hidden' }} rounded-3xl bg-surface-container-lowest border border-slate-200 p-8 sm:p-12 text-center flex flex-col items-center justify-center gap-4 shadow-sm">
        <div class="w-16 h-16 rounded-2xl bg-primary-fixed/50 text-primary flex items-center justify-center">
          <span class="material-symbols-outlined text-[34px]">inventory_2</span>
        </div>
        <div class="max-w-md">
          <h3 class="text-lg font-extrabold text-on-surface">Belum Ada Layanan Tersedia</h3>
          <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
            Layanan untuk kategori ini sedang diperbarui. Silakan cek kategori lainnya atau hubungi layanan pelanggan kami.
          </p>
        </div>
        <a href="{{ url('/') }}?category=all#katalog-layanan" onclick="return handleCatalogCategoryClick(event, 'all')" class="px-6 py-3 rounded-full bg-primary hover:bg-primary-container text-on-primary text-xs sm:text-sm font-bold shadow-md transition-all flex items-center gap-2">
          <span class="material-symbols-outlined text-[18px]">widgets</span>
          <span>Lihat Semua Layanan</span>
        </a>
      </div>

      <div id="servicesCatalogGrid" class="{{ $services->isEmpty() ? 'hidden ' : '' }}grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        @foreach ($services as $index => $service)
          @php
            $theme = $service->card_theme;
            $nomorFormatted = sprintf('%02d', $index + 1);
          @endphp
        <div class="group relative rounded-3xl bg-surface-container-lowest/90 backdrop-blur-xl p-5 sm:p-6 shadow-xl hover:shadow-2xl transition-all duration-300 flex flex-col justify-between border border-slate-100 overflow-hidden">

          <div class="flex flex-col gap-4 relative z-10">
            <!-- Header: Ikon & Badge Kategori -->
            <div class="flex items-start justify-between gap-2 flex-wrap sm:flex-nowrap">
              <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl {{ $theme['icon_bg'] }} flex items-center justify-center shadow-inner transition-colors duration-300 shrink-0">
                <span class="material-symbols-outlined text-[28px] sm:text-[32px]">{{ $service->ikon ?: 'local_shipping' }}</span>
              </div>
              <div class="flex items-center gap-1.5 flex-wrap justify-end">
                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-extrabold">#{{ $nomorFormatted }}</span>
                <span class="px-2.5 py-1 rounded-full {{ $theme['badge_color'] }} text-xs font-extrabold uppercase tracking-wider">{{ $service->badge ?: 'Tersedia 24/7' }}</span>
              </div>
            </div>

            <!-- Konten: Label, Judul & Deskripsi -->
            <div>
              <span class="text-xs font-extrabold text-primary uppercase tracking-wider">{{ $service->display_category_label }}</span>
              <h3 class="text-lg sm:text-xl text-on-surface font-extrabold {{ $theme['hover_text'] }} transition-colors mt-0.5 break-words leading-snug">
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
                @foreach ($service->features_list as $feature)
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

          <!-- Tombol CTA Pesan Layanan -->
          <div class="pt-4 mt-4 border-t border-slate-100 relative z-10">
            <a href="{{ $theme['link'] }}"
               onclick="{{ $theme['action_onclick'] }}; return false;"
               class="w-full py-3 sm:py-3.5 px-4 rounded-full {{ $theme['btn_class'] }} text-xs sm:text-sm font-bold flex items-center justify-between shadow-md transition-all cursor-pointer">
              <span class="truncate pr-2">{{ $theme['btn_text'] }}</span>
              <span class="w-7 h-7 rounded-full bg-current/15 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
              </span>
            </a>
          </div>

        </div>
        @endforeach
      </div>

    </section>

    <!-- SECTION: Spesifikasi Armada Logistik SHIFT -->
    <section class="flex flex-col gap-4 sm:gap-6">
      <div>
        <span class="text-xs sm:text-sm text-primary font-bold uppercase tracking-wider">Spesifikasi Armada Logistik</span>
        <h2 class="text-xl sm:text-2xl md:text-3xl text-on-surface font-extrabold tracking-tight mt-1">Armada Siap Jalan 24/7</h2>
        <p class="text-xs sm:text-sm text-on-surface-variant mt-1">Pilihan ukuran armada lengkap dari motor kargo hingga truk engkel box tertutup sesuai volume barang pindahan Anda.</p>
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

    <!-- SEKSI KEUNGGULAN SHIFT (WHY CHOOSE US) -->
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

    <!-- SEKSI GERBANG MITRA KERJA (JOIN PARTNER SECTION) -->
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

      <a href="{{ url('/daftar-mitra') }}" class="w-full md:w-auto px-6 py-3.5 rounded-full bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container text-sm sm:text-base font-extrabold shadow-md transition-all shrink-0 cursor-pointer text-center flex items-center justify-center gap-2">
        <span>Daftar Mitra SHIFT Sekarang</span>
        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
      </a>
    </section>

  </main>

  <!-- FOOTER MODERN -->
  <footer class="bg-surface-container-lowest border-t border-slate-100 py-6 mt-auto">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-on-surface-variant text-xs sm:text-sm text-center sm:text-left">
      <div class="flex flex-col sm:flex-row items-center gap-2">
        <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center text-on-primary shrink-0">
          <span class="material-symbols-outlined text-[14px]">local_shipping</span>
        </div>
        <span class="font-bold text-on-surface">SHIFT &mdash; Jasa Pindahan &amp; Bersih-Bersih</span>
        <span class="text-slate-400 hidden sm:inline">•</span>
        <span>© {{ date('Y') }} {{ $shift->companyName }}. All Rights Reserved.</span>
      </div>

      <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6">
        <a href="{{ url('/admin/services') }}" class="hover:text-primary transition-colors font-semibold">Panel Admin</a>
        <a href="{{ route('login') }}" class="hover:text-primary transition-colors font-semibold">Portal Akses</a>
        <a href="{{ url('/daftar-mitra') }}" class="hover:text-primary transition-colors font-semibold">Daftar Mitra</a>
        <a href="{{ asset('history.html') }}" class="hover:text-primary transition-colors font-semibold">Pusat Bantuan</a>
        <a href="#" onclick="if(typeof openWhatsAppCS==='function') openWhatsAppCS(); return false;" class="hover:text-primary transition-colors font-semibold">Hubungi CS ({{ $shift->csHotline }})</a>
      </div>
    </div>
  </footer>

  <!-- Script Helper for Mobile Nav & Dynamic Catalog -->
  <script>
    function toggleMobileNav() {
      const menu = document.getElementById('mobileNavMenu');
      const icon = document.getElementById('mobileMenuIcon');
      if (!menu) return;
      const isHidden = menu.classList.contains('hidden');
      if (isHidden) {
        menu.classList.remove('hidden');
        if (icon) icon.textContent = 'close';
      } else {
        menu.classList.add('hidden');
        if (icon) icon.textContent = 'menu';
      }
    }

    // WEEK 13 - TASK 02: Konsumsi Endpoint /api/services via JavaScript fetch()
    const SHIFT_API_SERVICES_URL = @json(url('/api/services'));
    let activeCatalogCategory = @json($selectedCategory);
    let cachedApiServices = null;

    function escapeHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function formatRupiah(amount) {
      const numeric = Number.parseInt(amount, 10);
      const safe = Number.isNaN(numeric) ? 0 : numeric;
      return 'Rp ' + safe.toLocaleString('id-ID');
    }

    function resolveServiceFeatures(service) {
      const rawFitur = String(service.fitur || '').trim();
      if (rawFitur !== '') {
        const list = rawFitur.split(/\r\n|\r|\n|,/).map(function (item) { return item.trim(); }).filter(Boolean);
        if (list.length > 0) return list;
      }

      if (service.kategori === 'cleaning') {
        return [
          'Sterilisasi Sinar UV-C & Sanitasi',
          'Hydro-Vacuum Tungau & Debu Halus',
          'Cairan Eco-Friendly Bersertifikasi SNI',
          'Garansi Kebersihan Hunian 100%'
        ];
      }

      return [
        'Armada Logistik & Kru Siap 24/7',
        'Pelacakan Live GPS Real-Time',
        'Penanganan Barang Aman & Protektif',
        'Tarif Transparan Kalkulasi Presisi'
      ];
    }

    function resolveServiceTheme(service) {
      if (service.kategori === 'cleaning') {
        return {
          badgeColor: 'bg-secondary-container text-on-secondary-container',
          iconBg: 'bg-secondary-fixed/60 text-on-secondary-fixed group-hover:bg-secondary-container group-hover:text-on-secondary-container',
          hoverText: 'group-hover:text-secondary',
          btnText: 'Pesan Deep Cleaning',
          btnClass: 'bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container font-extrabold',
          link: './cleaning.html',
          actionCategory: 'cleaning'
        };
      }

      return {
        badgeColor: 'bg-primary-fixed/60 text-primary',
        iconBg: 'bg-primary-fixed/60 text-primary group-hover:bg-primary group-hover:text-on-primary',
        hoverText: 'group-hover:text-primary',
        btnText: 'Pesan Jasa Pindahan',
        btnClass: 'bg-primary hover:bg-primary-container text-on-primary font-bold',
        link: './booking.html?service=moving',
        actionCategory: 'moving'
      };
    }

    function buildServiceCardHtml(service, index) {
      const theme = resolveServiceTheme(service);
      const nomorFormatted = String(index + 1).padStart(2, '0');
      const categoryLabel = service.kategori_label || (service.kategori === 'cleaning' ? 'Deep Cleaning & Sanitasi' : 'Pindahan & Logistik');
      const iconName = service.ikon || (service.kategori === 'cleaning' ? 'cleaning_services' : 'local_shipping');
      const badgeText = service.badge || 'Tersedia 24/7';
      const features = resolveServiceFeatures(service);
      const imageUrl = service.gambar || service.image_url || service.image || '';

      const imageBlock = imageUrl
        ? `<div class="rounded-2xl overflow-hidden border border-slate-100 bg-surface-container-low/50 h-40">
             <img src="${escapeHtml(imageUrl)}" alt="${escapeHtml(service.nama)}" class="w-full h-full object-cover" loading="lazy"/>
           </div>`
        : '';

      const featuresHtml = features.map(function (feature) {
        return `<li class="flex items-center gap-2 text-xs text-on-surface-variant">
                  <span class="material-symbols-outlined text-[15px] text-emerald-500 shrink-0">check_circle</span>
                  <span class="truncate">${escapeHtml(feature)}</span>
                </li>`;
      }).join('');

      return `
        <div class="group relative rounded-3xl bg-surface-container-lowest/90 backdrop-blur-xl p-5 sm:p-6 shadow-xl hover:shadow-2xl transition-all duration-300 flex flex-col justify-between border border-slate-100 overflow-hidden">
          <div class="flex flex-col gap-4 relative z-10">
            <div class="flex items-start justify-between gap-2 flex-wrap sm:flex-nowrap">
              <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl ${theme.iconBg} flex items-center justify-center shadow-inner transition-colors duration-300 shrink-0">
                <span class="material-symbols-outlined text-[28px] sm:text-[32px]">${escapeHtml(iconName)}</span>
              </div>
              <div class="flex items-center gap-1.5 flex-wrap justify-end">
                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-extrabold">#${nomorFormatted}</span>
                <span class="px-2.5 py-1 rounded-full ${theme.badgeColor} text-xs font-extrabold uppercase tracking-wider">${escapeHtml(badgeText)}</span>
              </div>
            </div>

            ${imageBlock}

            <div>
              <span class="text-xs font-extrabold text-primary uppercase tracking-wider">${escapeHtml(categoryLabel)}</span>
              <h3 class="text-lg sm:text-xl text-on-surface font-extrabold ${theme.hoverText} transition-colors mt-0.5 break-words leading-snug">
                ${escapeHtml(service.nama)}
              </h3>
              <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mt-2 line-clamp-3">
                ${escapeHtml(service.deskripsi)}
              </p>
            </div>

            <div class="p-3 rounded-2xl bg-surface-container-low/60 border border-slate-100">
              <span class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider block mb-1.5">Fitur Unggulan:</span>
              <ul class="flex flex-col gap-1">
                ${featuresHtml}
              </ul>
            </div>

            <div class="p-3 sm:p-3.5 rounded-2xl bg-surface-container-low/70 border border-slate-100 flex items-center justify-between gap-2 flex-wrap">
              <div class="flex flex-col min-w-0">
                <span class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">Tarif Mulai Dari</span>
                <span class="text-base sm:text-lg font-extrabold text-primary">${formatRupiah(service.harga)}</span>
              </div>
              <span class="inline-flex items-center gap-1 text-xs text-emerald-700 font-bold bg-emerald-50 px-2.5 py-1 rounded-full shrink-0">
                <span class="material-symbols-outlined text-[14px]">verified</span> Terverifikasi
              </span>
            </div>
          </div>

          <div class="pt-4 mt-4 border-t border-slate-100 relative z-10">
            <a href="${theme.link}"
               onclick="selectServiceCategory('${theme.actionCategory}'); return false;"
               class="w-full py-3 sm:py-3.5 px-4 rounded-full ${theme.btnClass} text-xs sm:text-sm font-bold flex items-center justify-between shadow-md transition-all cursor-pointer">
              <span class="truncate pr-2">${theme.btnText}</span>
              <span class="w-7 h-7 rounded-full bg-current/15 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
              </span>
            </a>
          </div>
        </div>
      `;
    }

    function updateFilterUiState(allServices, category) {
      const countAll = allServices.length;
      const countMoving = allServices.filter(function (s) { return s.kategori === 'moving'; }).length;
      const countCleaning = allServices.filter(function (s) { return s.kategori === 'cleaning'; }).length;

      const allBadge = document.getElementById('countAllBadge');
      const movingBadge = document.getElementById('countMovingBadge');
      const cleaningBadge = document.getElementById('countCleaningBadge');
      if (allBadge) allBadge.textContent = String(countAll);
      if (movingBadge) movingBadge.textContent = String(countMoving);
      if (cleaningBadge) cleaningBadge.textContent = String(countCleaning);

      document.querySelectorAll('.catalog-filter-btn').forEach(function (btn) {
        const isActive = btn.dataset.filterCategory === category;
        btn.classList.toggle('bg-primary', isActive);
        btn.classList.toggle('text-on-primary', isActive);
        btn.classList.toggle('shadow-sm', isActive);
        btn.classList.toggle('text-on-surface-variant', !isActive);
        btn.classList.toggle('hover:text-on-surface', !isActive);
        btn.classList.toggle('hover:bg-surface-container-high', !isActive);
      });
    }

    function renderServicesCatalog(allServices, category) {
      const grid = document.getElementById('servicesCatalogGrid');
      const emptyState = document.getElementById('servicesEmptyState');
      const totalCountEl = document.getElementById('servicesTotalCount');
      const categoryLabelEl = document.getElementById('servicesActiveCategoryLabel');
      if (!grid || !emptyState) return;

      const normalizedCategory = ['all', 'moving', 'cleaning'].includes(category) ? category : 'all';
      const filtered = normalizedCategory === 'all'
        ? allServices
        : allServices.filter(function (item) { return item.kategori === normalizedCategory; });

      updateFilterUiState(allServices, normalizedCategory);

      if (totalCountEl) {
        totalCountEl.textContent = filtered.length + ' Layanan';
      }
      if (categoryLabelEl) {
        categoryLabelEl.textContent = normalizedCategory === 'all'
          ? 'Semua Layanan'
          : (normalizedCategory === 'cleaning' ? 'Deep Cleaning' : 'Pindahan & Armada');
      }

      if (filtered.length === 0) {
        grid.innerHTML = '';
        grid.classList.add('hidden');
        emptyState.classList.remove('hidden');
        return;
      }

      emptyState.classList.add('hidden');
      grid.classList.remove('hidden');
      grid.innerHTML = filtered.map(function (service, index) {
        return buildServiceCardHtml(service, index);
      }).join('');
    }

    // WEEK 13 - TASK 02: Fungsi async fetch() ke /api/services dengan loading & error handling
    async function loadServicesCatalog(forceRefresh = false) {
      const loadingEl = document.getElementById('servicesLoadingState');
      const errorEl = document.getElementById('servicesErrorState');
      const errorMsgEl = document.getElementById('servicesErrorMessage');

      if (!forceRefresh && Array.isArray(cachedApiServices)) {
        renderServicesCatalog(cachedApiServices, activeCatalogCategory);
        return;
      }

      if (errorEl) errorEl.classList.add('hidden');
      if (loadingEl) loadingEl.classList.remove('hidden');

      try {
        const response = await fetch(SHIFT_API_SERVICES_URL, {
          method: 'GET',
          headers: {
            'Accept': 'application/json'
          }
        });

        if (!response.ok) {
          throw new Error('Permintaan layanan gagal dengan status ' + response.status + '.');
        }

        const payload = await response.json();
        const services = Array.isArray(payload?.data) ? payload.data : [];
        cachedApiServices = services;

        renderServicesCatalog(services, activeCatalogCategory);
      } catch (error) {
        if (errorMsgEl) {
          errorMsgEl.textContent = 'Tidak dapat memuat daftar layanan terbaru saat ini. Silakan klik Coba Lagi.';
        }
        if (errorEl) errorEl.classList.remove('hidden');
      } finally {
        if (loadingEl) loadingEl.classList.add('hidden');
      }
    }

    function handleCatalogCategoryClick(event, category) {
      if (event) event.preventDefault();
      activeCatalogCategory = ['all', 'moving', 'cleaning'].includes(category) ? category : 'all';

      if (window.history && typeof window.history.replaceState === 'function') {
        const nextUrl = '{{ url('/') }}?category=' + encodeURIComponent(activeCatalogCategory) + '#katalog-layanan';
        window.history.replaceState(null, '', nextUrl);
      }

      loadServicesCatalog(false);
      return false;
    }

    document.addEventListener('DOMContentLoaded', function () {
      loadServicesCatalog(true);
    });
  </script>

  <!-- Supabase JS SDK CDN -->
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <!-- Central Shift Core Data Handler -->
  <script src="{{ asset('src/shift-core.js') }}"></script>
  <!-- App Dynamic Engine Script -->
  <script src="{{ asset('src/app.js') }}"></script>
</body>
</html>
