@php
    // // WEEK 9 - TASK 03: Inisialisasi profil platform SHIFT untuk layout bersama
    $shift = $shift ?? new \App\Support\ShiftPlatformData();
    $selectedCategory = isset($selectedCategory)
        ? strtolower(trim((string) $selectedCategory))
        : strtolower(trim((string) request()->query('category', 'all')));
    $isHomeRoute = request()->routeIs('shift.home') || request()->is('/') || request()->is('index.html');
    $isCrudRoute = request()->routeIs('services.*');
@endphp
{{-- // WEEK 9 - TASK 03: Shared Soft UI Layout SHIFT (Plus Jakarta Sans, Primary #006194, Secondary #fed01b) --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <meta content="web_standard" name="shell-type"/>
  <title>@yield('title', $shift->name . ' — ' . $shift->tagline)</title>
  <meta name="description" content="{{ $shift->tagline }} - Platform Laravel SHIFT dengan integrasi Database & Eloquent CRUD."/>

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
      html, body { margin: 0; padding: 0; }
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
  @stack('styles')
</head>
<body class="bg-background font-sans text-on-surface antialiased min-h-screen flex flex-col overflow-x-hidden">

  <!-- ========================================================================= -->
  <!-- HEADER NAVBAR WITH STICKY BLUR (SOFT UI NAVIGATION)                       -->
  <!-- ========================================================================= -->
  <header class="fixed top-0 left-0 right-0 z-50 bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] border-b border-slate-100">
    <div class="h-20 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-2 sm:gap-4">

      <!-- Brand Logo -->
      <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        <a class="flex items-center gap-2 group shrink-0" href="{{ route('shift.home') }}">
          <div class="w-10 h-10 bg-primary rounded-2xl flex items-center justify-center text-white shadow-[0_4px_12px_rgba(0,97,148,0.25)] shrink-0 group-hover:scale-105 transition-transform">
            <span class="material-symbols-outlined text-[24px]">local_shipping</span>
          </div>
          <div class="flex flex-col min-w-0 max-w-[130px] sm:max-w-[200px]">
            <span class="font-headline-sm text-sm sm:text-base font-extrabold text-primary tracking-tight truncate leading-tight">SHIFT</span>
            <span class="font-label-sm text-[10px] sm:text-xs text-on-surface-variant font-semibold uppercase tracking-wider truncate">Pindah &amp; Bersih</span>
          </div>
        </a>
        <div class="hidden xl:flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high/60 shrink-0">
          <span class="material-symbols-outlined text-primary text-[15px]">verified_user</span>
          <span class="font-label-sm text-xs text-on-surface-variant font-medium">SSL Terenkripsi</span>
        </div>
      </div>

      <!-- Main Navigation Links (Desktop) -->
      <nav class="hidden lg:flex items-center gap-1 bg-surface-container-low/80 p-1.5 rounded-full shadow-[0_0_1px_rgba(2,132,199,0.05)]">
        <a @if($isHomeRoute && $selectedCategory === 'all') aria-current="page" @endif class="px-3.5 py-1.5 transition-colors whitespace-nowrap {{ ($isHomeRoute && $selectedCategory === 'all') ? 'bg-surface-container-high text-on-surface font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }} rounded-full text-xs xl:text-sm" href="{{ route('shift.home') }}?category=all">Beranda</a>
        <a class="px-3.5 py-1.5 rounded-full text-xs xl:text-sm whitespace-nowrap text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors" href="{{ route('shift.home') }}#katalog-mvc">Katalog Layanan</a>
        <a class="px-3.5 py-1.5 rounded-full text-xs xl:text-sm whitespace-nowrap text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors cursor-pointer" onclick="selectServiceCategory('moving')">Layanan Pindahan</a>
        <a class="px-3.5 py-1.5 rounded-full text-xs xl:text-sm whitespace-nowrap text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors cursor-pointer" onclick="selectServiceCategory('cleaning')">Layanan Deep Clean</a>
        <a class="px-3.5 py-1.5 rounded-full text-xs xl:text-sm whitespace-nowrap text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors" href="{{ asset('history.html') }}">Riwayat &amp; Bantuan</a>
        <a class="px-3.5 py-1.5 rounded-full text-xs xl:text-sm whitespace-nowrap text-primary font-bold hover:bg-primary-fixed/40 transition-colors" href="{{ asset('mitra.html') }}">Portal Mitra</a>
        {{-- // WEEK 9 - TASK 03: Navigasi Manajemen Layanan (CRUD) --}}
        <a @if($isCrudRoute) aria-current="page" @endif class="px-3.5 py-1.5 rounded-full text-xs xl:text-sm whitespace-nowrap font-bold transition-all flex items-center gap-1 {{ $isCrudRoute ? 'bg-primary text-on-primary shadow-sm' : 'bg-secondary-container/70 text-on-secondary-container hover:bg-secondary-container' }}" href="{{ route('services.index') }}">
          <span class="material-symbols-outlined text-[15px]">tune</span>
          <span>Manajemen Layanan</span>
        </a>
      </nav>

      <!-- Right Action Controls (CS Button, Dynamic Auth Header Nav & Mobile Hamburger) -->
      <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
        <a class="hidden sm:flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-full bg-surface-container hover:bg-surface-container-high transition-all text-on-surface text-xs sm:text-sm font-semibold cursor-pointer" href="#" onclick="if(typeof openWhatsAppCS==='function') openWhatsAppCS(); return false;">
          <span class="material-symbols-outlined text-primary text-[18px]">support_agent</span>
          <span class="hidden xl:inline">Bantuan 24/7</span>
        </a>

        <!-- Dynamic Header Nav Container: Populated by app.js renderAuthHeaderNav() -->
        <div id="authHeaderNav" class="flex items-center gap-1.5"></div>

        <!-- Mobile Menu Hamburger Button -->
        <button id="mobileMenuBtn" type="button" class="lg:hidden w-10 h-10 rounded-xl bg-surface-container hover:bg-surface-container-high flex items-center justify-center text-on-surface transition-all cursor-pointer shrink-0" aria-label="Buka Menu Navigasi" onclick="toggleMobileNav()">
          <span id="mobileMenuIcon" class="material-symbols-outlined text-[24px]">menu</span>
        </button>
      </div>
    </div>

    <!-- Mobile Navigation Drawer / Dropdown -->
    <div id="mobileNavMenu" class="hidden lg:hidden border-t border-slate-100 bg-surface/95 backdrop-blur-2xl px-4 py-4 shadow-xl flex flex-col gap-2 transition-all duration-300">
      <a class="px-4 py-2.5 rounded-xl font-medium text-sm transition-colors {{ ($isHomeRoute && $selectedCategory === 'all') ? 'bg-primary-fixed/50 text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-high' }} flex items-center gap-2" href="{{ route('shift.home') }}?category=all">
        <span class="material-symbols-outlined text-[20px]">home</span> Beranda (Semua)
      </a>
      <a class="px-4 py-2.5 rounded-xl font-medium text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors flex items-center gap-2" href="{{ route('shift.home') }}#katalog-mvc">
        <span class="material-symbols-outlined text-[20px]">category</span> Katalog Layanan
      </a>
      {{-- // WEEK 9 - TASK 03: Navigasi Mobile Manajemen Layanan (CRUD) --}}
      <a class="px-4 py-2.5 rounded-xl font-bold text-sm transition-colors {{ $isCrudRoute ? 'bg-primary text-on-primary' : 'bg-secondary-container/70 text-on-secondary-container hover:bg-secondary-container' }} flex items-center gap-2" href="{{ route('services.index') }}">
        <span class="material-symbols-outlined text-[20px]">tune</span> Manajemen Layanan (CRUD)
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
      <a class="px-4 py-2.5 rounded-xl font-medium text-sm text-primary font-bold hover:bg-primary-fixed/40 transition-colors flex items-center gap-2" href="{{ asset('mitra.html') }}">
        <span class="material-symbols-outlined text-[20px]">badge</span> Portal Mitra
      </a>
      <a class="px-4 py-2.5 rounded-xl font-medium text-sm text-on-surface bg-surface-container hover:bg-surface-container-high transition-colors flex items-center gap-2 cursor-pointer" href="#" onclick="if(typeof openWhatsAppCS==='function') openWhatsAppCS(); return false;">
        <span class="material-symbols-outlined text-primary text-[20px]">support_agent</span> Bantuan CS WhatsApp 24/7
      </a>
    </div>
  </header>

  <!-- ========================================================================= -->
  <!-- MAIN VIEW CONTAINER                                                       -->
  <!-- ========================================================================= -->
  <main class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16 flex-1 flex flex-col gap-8 sm:gap-12">
    @yield('content')
  </main>

  <!-- ========================================================================= -->
  <!-- FOOTER MODERN (SOFT UI DYNAMIC FOOTER)                                    -->
  <!-- ========================================================================= -->
  <footer class="bg-surface-container-lowest border-t border-slate-100 py-6 mt-auto">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-on-surface-variant text-xs sm:text-sm text-center sm:text-left">
      <div class="flex flex-col sm:flex-row items-center gap-2">
        <div class="w-6 h-6 rounded-full bg-primary flex items-center justify-center text-on-primary shrink-0">
          <span class="material-symbols-outlined text-[14px]">local_shipping</span>
        </div>
        <span class="font-bold text-on-surface">{{ $shift->name }} Platform {{ $shift->appVersion }}</span>
        <span class="text-slate-400 hidden sm:inline">•</span>
        <span>© {{ date('Y') }} {{ $shift->companyName }}. All Rights Reserved.</span>
      </div>

      <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6">
        <a href="{{ route('services.index') }}" class="hover:text-primary transition-colors font-semibold">Manajemen Layanan</a>
        <a href="{{ asset('auth.html') }}?path=role-selection" class="hover:text-primary transition-colors font-semibold">Portal Akses</a>
        <a href="{{ asset('mitra.html') }}" class="hover:text-primary transition-colors font-semibold">Portal Mitra</a>
        <a href="{{ asset('history.html') }}" class="hover:text-primary transition-colors font-semibold">Pusat Bantuan</a>
        <a href="#" onclick="if(typeof openWhatsAppCS==='function') openWhatsAppCS(); return false;" class="hover:text-primary transition-colors font-semibold">Hubungi CS ({{ $shift->csHotline }})</a>
      </div>
    </div>
  </footer>

  <!-- Script Helper for Mobile Nav -->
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
  </script>

  <!-- Supabase JS SDK CDN -->
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <!-- Central Shift Core Data Handler -->
  <script src="{{ asset('src/shift-core.js') }}"></script>
  <!-- App Dynamic Engine Script -->
  <script src="{{ asset('src/app.js') }}"></script>
  @stack('scripts')
</body>
</html>
