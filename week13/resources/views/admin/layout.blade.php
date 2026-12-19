@php
    $shift = $shift ?? new \App\Support\ShiftPlatformData();
    $countServices      = \App\Models\Service::count();
    $countMoving        = \App\Models\Service::where('kategori', 'moving')->count();
    $countCleaning      = \App\Models\Service::where('kategori', 'cleaning')->count();
    $countPendingMitra  = \App\Models\MitraApplication::where('status', 'pending')->count();
    $countApprovedMitra = \App\Models\MitraApplication::where('status', 'disetujui')->count();
    $adminEmail         = session('shift_admin_email', 'admin@shift.id');
    $activeMenu         = $activeMenu ?? 'services';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>@yield('title', 'Admin Command Center') &mdash; {{ $shift->name }}</title>

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet"/>
  <!-- Material Symbols Outlined -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

  <!-- Tailwind CSS CDN + SHIFT Design Tokens -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            "background":                  "#faf8ff",
            "surface":                     "#faf8ff",
            "surface-container-lowest":    "#ffffff",
            "surface-container-low":       "#f2f3ff",
            "surface-container":           "#eaedff",
            "surface-container-high":      "#e2e7ff",
            "surface-container-highest":   "#dae2fd",
            "primary":                     "#006194",
            "primary-container":           "#007bb9",
            "primary-fixed":               "#cce5ff",
            "on-primary":                  "#ffffff",
            "secondary":                   "#735c00",
            "secondary-container":         "#fed01b",
            "secondary-fixed":             "#ffe083",
            "on-secondary-container":      "#231b00",
            "tertiary":                    "#006387",
            "tertiary-container":          "#007da9",
            "tertiary-fixed":              "#c4e7ff",
            "on-tertiary":                 "#ffffff",
            "on-surface":                  "#131b2e",
            "on-surface-variant":          "#3f4850",
            "error":                       "#ba1a1a",
            "error-container":             "#ffdad6",
            "on-error-container":          "#93000a"
          },
          fontFamily: {
            "sans": ["Plus Jakarta Sans", "ui-sans-serif", "system-ui"]
          }
        }
      }
    };
  </script>
  <style>
    html { scroll-behavior: smooth; }
    body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui; }
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
      user-select: none;
    }
  </style>
</head>
<body class="bg-background text-on-surface antialiased min-h-screen flex flex-col lg:flex-row">

  <!-- ========================================================================= -->
  <!-- SIDEBAR KIRI ADMIN COMMAND CENTER (6 MENU OPERASIONAL + WEBSITE + LOGOUT) -->
  <!-- ========================================================================= -->
  <aside class="w-full lg:w-72 bg-surface-container-lowest border-b lg:border-b-0 lg:border-r border-slate-200/80 lg:min-h-screen lg:sticky lg:top-0 lg:h-screen flex flex-col justify-between p-4 sm:p-5 shrink-0 z-40 shadow-sm overflow-y-auto">
    <div class="flex flex-col gap-5">
      <!-- Brand Identity -->
      <div class="flex items-center justify-between">
        <a href="{{ url('/admin/services') }}" class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-2xl bg-primary text-on-primary flex items-center justify-center shadow-[0_4px_12px_rgba(0,97,148,0.25)] shrink-0">
            <span class="material-symbols-outlined text-[24px]">admin_panel_settings</span>
          </div>
          <div class="flex flex-col">
            <span class="text-base font-extrabold text-primary tracking-tight leading-none">SHIFT ADMIN</span>
            <span class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider mt-1">Command Center</span>
          </div>
        </a>
        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-extrabold uppercase tracking-wider border border-emerald-200">
          Online
        </span>
      </div>

      <!-- Active Admin Session Card -->
      <div class="p-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-secondary-container text-on-secondary-container flex items-center justify-center font-extrabold text-xs shrink-0">
          AD
        </div>
        <div class="min-w-0 flex-1">
          <span class="text-xs font-extrabold text-on-surface block truncate">Administrator SHIFT</span>
          <span class="text-[11px] text-on-surface-variant block truncate">{{ $adminEmail }}</span>
        </div>
        <span class="material-symbols-outlined text-primary text-[18px]" title="Invite-Only Verified">verified</span>
      </div>

      <!-- Sidebar Navigation Menu -->
      <nav class="flex flex-col gap-1">
        <span class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 mb-1">Menu Command Center</span>

        <!-- 1. Manajemen Layanan & Tarif -->
        <a href="{{ url('/admin/services') }}"
           class="px-3.5 py-2.5 rounded-2xl font-bold text-xs sm:text-sm flex items-center justify-between transition-all {{ $activeMenu === 'services' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-primary' }}">
          <span class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[20px]">inventory_2</span>
            <span>Manajemen Layanan &amp; Tarif</span>
          </span>
          <span id="adminSidebarServiceCount" class="px-2 py-0.5 rounded-full {{ $activeMenu === 'services' ? 'bg-white/20 text-white' : 'bg-primary-fixed/70 text-primary' }} text-[11px] font-extrabold">{{ $countServices }}</span>
        </a>

        <!-- 2. Pendaftar Mitra (Dengan Badge Angka Pending) -->
        <a href="{{ url('/admin/mitra') }}"
           class="px-3.5 py-2.5 rounded-2xl font-bold text-xs sm:text-sm flex items-center justify-between transition-all {{ $activeMenu === 'mitra' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-primary' }}">
          <span class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[20px]">person_Search</span>
            <span>Pendaftar Mitra</span>
          </span>
          <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-extrabold shadow-sm" title="Jumlah pelamar berstatus pending">
            {{ $countPendingMitra }}
          </span>
        </a>

        <!-- 3. Pesanan & Live Dispatch -->
        <a href="{{ url('/admin/orders') }}"
           class="px-3.5 py-2.5 rounded-2xl font-bold text-xs sm:text-sm flex items-center justify-between transition-all {{ $activeMenu === 'orders' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-primary' }}">
          <span class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[20px]">radar</span>
            <span>Pesanan &amp; Dispatch</span>
          </span>
          <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
        </a>

        <!-- 4. Mitra Aktif & Armada -->
        <a href="{{ url('/admin/staff') }}"
           class="px-3.5 py-2.5 rounded-2xl font-bold text-xs sm:text-sm flex items-center justify-between transition-all {{ $activeMenu === 'staff' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-primary' }}">
          <span class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[20px]">local_shipping</span>
            <span>Mitra &amp; Armada</span>
          </span>
          <span class="px-2 py-0.5 rounded-full {{ $activeMenu === 'staff' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }} text-[11px] font-extrabold">{{ $countApprovedMitra }}</span>
        </a>

        <!-- 5. Keuangan QRIS & Promo -->
        <a href="{{ url('/admin/finance') }}"
           class="px-3.5 py-2.5 rounded-2xl font-bold text-xs sm:text-sm flex items-center justify-between transition-all {{ $activeMenu === 'finance' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-primary' }}">
          <span class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[20px]">qr_code_2</span>
            <span>Keuangan QRIS</span>
          </span>
        </a>

        <!-- 6. Ulasan & Komplain Pelanggan -->
        <a href="{{ url('/admin/feedback') }}"
           class="px-3.5 py-2.5 rounded-2xl font-bold text-xs sm:text-sm flex items-center justify-between transition-all {{ $activeMenu === 'feedback' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-primary' }}">
          <span class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[20px]">reviews</span>
            <span>Ulasan &amp; Komplain</span>
          </span>
        </a>
      </nav>
    </div>

    <!-- Bottom Action Buttons: Lihat Website & Logout -->
    <div class="flex flex-col gap-2 pt-4 mt-4 border-t border-slate-200/80">
      <a href="{{ url('/') }}" class="w-full py-2.5 px-4 rounded-2xl bg-surface-container hover:bg-surface-container-high text-primary font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all">
        <span class="material-symbols-outlined text-[18px]">open_in_new</span>
        <span>Lihat Website</span>
      </a>

      <form action="{{ route('logout') }}" method="POST" class="w-full" onsubmit="try { localStorage.removeItem('access_token'); localStorage.removeItem('shift_jwt_token'); } catch(e) {}">
        @csrf
        <button type="submit" class="w-full py-2.5 px-4 rounded-2xl bg-error-container/60 hover:bg-error hover:text-white text-error font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all cursor-pointer">
          <span class="material-symbols-outlined text-[18px]">logout</span>
          <span>Logout</span>
        </button>
      </form>
    </div>
  </aside>

  <!-- ========================================================================= -->
  <!-- KONTEN UTAMA DASHBOARD ADMIN COMMAND CENTER                               -->
  <!-- ========================================================================= -->
  <div class="flex-1 flex flex-col min-w-0">

    <!-- Top Header Bar -->
    <header class="bg-surface/90 backdrop-blur-xl border-b border-slate-200/70 px-4 sm:px-8 py-4 sticky top-0 z-30 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <div class="flex items-center gap-2">
          <span class="text-xs font-extrabold uppercase tracking-wider text-primary">SHIFT Command Center</span>
          <span class="text-slate-300">•</span>
          <span class="text-xs font-semibold text-on-surface-variant">@yield('subtitle', 'Manajemen Operasional Terpadu')</span>
        </div>
        <h1 class="text-lg sm:text-2xl font-extrabold text-on-surface tracking-tight">
          @yield('header_title', 'Dashboard Operasional SHIFT')
        </h1>
      </div>

      <div class="flex items-center gap-2.5 self-start sm:self-auto">
        @yield('header_actions')
      </div>
    </header>

    <!-- Main Dashboard Body -->
    <main class="p-4 sm:p-8 flex-1 flex flex-col gap-7 max-w-7xl w-full mx-auto">

      <!-- FLASH MESSAGE & VALIDATION BANNER -->
      @if (session('success'))
      <div id="flashSuccessBanner" class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 sm:px-6 flex items-center justify-between gap-4 shadow-md">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[22px]">check_circle</span>
          </div>
          <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-700 block">Operasi Berhasil</span>
            <p class="text-xs sm:text-sm font-bold text-emerald-950">{{ session('success') }}</p>
          </div>
        </div>
        <button type="button" onclick="document.getElementById('flashSuccessBanner').remove()" class="w-8 h-8 rounded-lg hover:bg-emerald-100 text-emerald-700 flex items-center justify-center cursor-pointer shrink-0">
          <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
      </div>
      @endif

      @if (isset($errors) && $errors->any())
      <div id="flashErrorBanner" class="rounded-2xl bg-error-container/70 border border-error/30 p-4 sm:px-6 flex items-start justify-between gap-4 shadow-md">
        <div class="flex items-start gap-3">
          <div class="w-10 h-10 rounded-xl bg-error text-white flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[22px]">error</span>
          </div>
          <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-error block">Validasi Input Gagal</span>
            <ul class="list-disc list-inside text-xs sm:text-sm font-medium text-on-error-container mt-1">
              @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        </div>
        <button type="button" onclick="document.getElementById('flashErrorBanner').remove()" class="w-8 h-8 rounded-lg hover:bg-error/10 text-error flex items-center justify-center cursor-pointer shrink-0">
          <span class="material-symbols-outlined text-[18px]">close</span>
        </button>
      </div>
      @endif

      <!-- 4 KARTU RINGKASAN METRIK ATAS -->
      <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <a href="{{ url('/admin/services') }}" class="p-5 rounded-3xl bg-surface-container-lowest border border-slate-200/80 hover:border-primary/40 shadow-sm flex flex-col justify-between gap-3 transition-all">
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-on-surface-variant">Total Layanan Aktif</span>
            <div class="w-10 h-10 rounded-2xl bg-primary-fixed/60 text-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-[22px]">database</span>
            </div>
          </div>
          <div>
            <span id="adminSummaryServiceTotal" class="text-2xl sm:text-3xl font-extrabold text-primary">{{ $countServices }} Layanan</span>
            <p id="adminSummaryServiceSplit" class="text-[11px] font-semibold text-on-surface-variant mt-1">
              {{ $countMoving }} Pindahan • {{ $countCleaning }} Deep Cleaning
            </p>
          </div>
        </a>

        <a href="{{ url('/admin/mitra') }}" class="p-5 rounded-3xl bg-surface-container-lowest border border-slate-200/80 hover:border-secondary-container shadow-sm flex flex-col justify-between gap-3 transition-all">
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-on-surface-variant">Pendaftar Mitra Baru</span>
            <div class="w-10 h-10 rounded-2xl bg-secondary-fixed/70 text-secondary flex items-center justify-center">
              <span class="material-symbols-outlined text-[22px]">person_add</span>
            </div>
          </div>
          <div>
            <span class="text-2xl sm:text-3xl font-extrabold text-on-surface">{{ $countPendingMitra }} Pending</span>
            <p class="text-[11px] font-semibold text-secondary mt-1">
              Menunggu Cek Dokumen KTP/SIM
            </p>
          </div>
        </a>

        <a href="{{ url('/admin/staff') }}" class="p-5 rounded-3xl bg-surface-container-lowest border border-slate-200/80 hover:border-tertiary/40 shadow-sm flex flex-col justify-between gap-3 transition-all">
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-on-surface-variant">Mitra Aktif (Disetujui)</span>
            <div class="w-10 h-10 rounded-2xl bg-tertiary-fixed/70 text-tertiary flex items-center justify-center">
              <span class="material-symbols-outlined text-[22px]">engineering</span>
            </div>
          </div>
          <div>
            <span class="text-2xl sm:text-3xl font-extrabold text-on-surface">{{ $countApprovedMitra }} Mitra</span>
            <p class="text-[11px] font-semibold text-emerald-700 mt-1 flex items-center gap-1">
              <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
              Terverifikasi &amp; Siap Bertugas
            </p>
          </div>
        </a>

        <a href="{{ url('/admin/finance') }}" class="p-5 rounded-3xl bg-surface-container-lowest border border-slate-200/80 hover:border-emerald-300 shadow-sm flex flex-col justify-between gap-3 transition-all">
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-on-surface-variant">Transaksi QRIS Harian</span>
            <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center">
              <span class="material-symbols-outlined text-[22px]">qr_code_scanner</span>
            </div>
          </div>
          <div>
            <span class="text-2xl sm:text-3xl font-extrabold text-emerald-700">Rp 6.850.000</span>
            <p class="text-[11px] font-semibold text-on-surface-variant mt-1">
              42 Pesanan • Settlement Otomatis
            </p>
          </div>
        </a>
      </section>

      @yield('content')

    </main>

    <!-- Admin Footer -->
    <footer class="bg-surface-container-lowest border-t border-slate-200/70 py-4 px-8 text-xs text-on-surface-variant flex flex-col sm:flex-row items-center justify-between gap-2 mt-auto">
      <span>© {{ date('Y') }} {{ $shift->companyName }} • SHIFT Admin Command Center</span>
      <div class="flex items-center gap-4">
        <a href="{{ url('/daftar-mitra') }}" class="font-bold text-secondary hover:underline">Form Daftar Mitra</a>
        <a href="{{ url('/') }}" class="font-bold text-primary hover:underline">Buka Website Pelanggan (&rarr;)</a>
      </div>
    </footer>

  </div>

</body>
</html>

