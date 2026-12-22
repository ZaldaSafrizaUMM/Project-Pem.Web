@php
    $roleKey = strtolower((string) ($authUser['role'] ?? 'pelanggan'));
    $isMitraRole = str_starts_with($roleKey, 'mitra');
    $mitraCategory = $isMitraRole ? \App\Http\Controllers\MitraPortalController::resolveMitraCategory($authUser) : null;
    $roleLabel = match (true) {
        $roleKey === 'admin'                         => 'Administrator Command Center',
        $isMitraRole && $mitraCategory === 'cleaning' => 'Mitra Bersih-Bersih SHIFT',
        $isMitraRole                                  => 'Mitra Pindahan SHIFT',
        default                                       => 'Pelanggan SHIFT',
    };
    $roleBadgeClass = match (true) {
        $roleKey === 'admin' => 'bg-secondary-container text-on-secondary-container',
        $isMitraRole         => 'bg-tertiary-fixed text-tertiary',
        default              => 'bg-primary-fixed text-primary',
    };
    $initial = strtoupper(substr(trim($authUser['name'] ?? 'U'), 0, 1));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Profil Akun &mdash; {{ $authUser['name'] }} | SHIFT</title>

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <!-- Material Symbols Outlined -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

  <!-- Tailwind CSS CDN + SHIFT Design Tokens -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            "background":                "#faf8ff",
            "surface":                   "#faf8ff",
            "surface-container-lowest":  "#ffffff",
            "surface-container-low":     "#f2f3ff",
            "surface-container":         "#eaedff",
            "surface-container-high":    "#e2e7ff",
            "surface-container-highest": "#dae2fd",
            "primary":                   "#006194",
            "primary-container":         "#007bb9",
            "primary-fixed":             "#cce5ff",
            "on-primary":                "#ffffff",
            "secondary":                 "#735c00",
            "secondary-container":       "#fed01b",
            "secondary-fixed":           "#ffe083",
            "on-secondary-container":    "#231b00",
            "tertiary":                  "#006387",
            "tertiary-fixed":            "#c4e7ff",
            "on-surface":                "#131b2e",
            "on-surface-variant":        "#3f4850",
            "error":                     "#ba1a1a",
            "error-container":           "#ffdad6",
            "on-error-container":        "#93000a"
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
<body class="bg-background text-on-surface antialiased min-h-screen flex flex-col justify-between relative overflow-x-hidden">

  <!-- Ambient Orbs -->
  <div class="fixed -top-24 -left-24 w-96 h-96 rounded-full bg-primary-fixed blur-3xl opacity-40 pointer-events-none"></div>
  <div class="fixed top-1/2 -right-32 w-[32rem] h-[32rem] rounded-full bg-tertiary-fixed blur-3xl opacity-35 pointer-events-none"></div>

  <!-- Header Navbar -->
  <header class="fixed top-0 left-0 right-0 z-50 bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] border-b border-slate-100">
    <div class="h-20 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
      <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
        <div class="w-10 h-10 bg-primary rounded-2xl flex items-center justify-center text-white shadow-[0_4px_12px_rgba(0,97,148,0.25)] group-hover:scale-105 transition-transform">
          <span class="material-symbols-outlined text-[24px]">local_shipping</span>
        </div>
        <div class="flex flex-col">
          <span class="text-base font-extrabold text-primary tracking-tight leading-none">SHIFT</span>
          <span class="text-[11px] text-on-surface-variant font-bold uppercase tracking-wider mt-0.5">Pindah &amp; Bersih</span>
        </div>
      </a>

      <nav class="hidden md:flex items-center gap-1.5 bg-surface-container-low/80 p-1.5 rounded-full">
        <a href="{{ url('/') }}" class="px-4 py-1.5 rounded-full text-xs sm:text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors">Beranda</a>
        <a href="{{ url('/') }}#katalog-layanan" class="px-4 py-1.5 rounded-full text-xs sm:text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors">Katalog Layanan</a>
        <a href="{{ asset('history.html') }}" class="px-4 py-1.5 rounded-full text-xs sm:text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors">Riwayat Pesanan</a>
        <a href="{{ route('profile') }}" class="px-4 py-1.5 rounded-full text-xs sm:text-sm bg-primary text-on-primary font-bold shadow-sm">Profil Saya</a>
      </nav>

      <div class="flex items-center gap-2">
        @include('partials.navbar-auth')
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 pt-28 pb-16 flex-1 flex flex-col gap-6">

    @if (session('success'))
      <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex items-center gap-3 text-emerald-950 shadow-sm">
        <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]">check_circle</span>
        </div>
        <p class="text-xs sm:text-sm font-bold">{{ session('success') }}</p>
      </div>
    @endif

    @if (isset($errors) && $errors->any())
      <div class="rounded-2xl bg-error-container/80 border border-error/30 p-4 flex items-start gap-3 text-on-error-container shadow-sm">
        <div class="w-9 h-9 rounded-xl bg-error text-white flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]">error</span>
        </div>
        <div class="text-xs sm:text-sm font-bold">
          @foreach ($errors->all() as $err)
            <p>{{ $err }}</p>
          @endforeach
        </div>
      </div>
    @endif

    <!-- PROFILE HERO CARD -->
    <section class="rounded-3xl bg-surface-container-lowest/95 backdrop-blur-2xl p-6 sm:p-8 shadow-[0_20px_50px_rgba(0,97,148,0.1)] border border-slate-200/80 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
      <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
        <!-- Big Avatar Circle -->
        <div class="relative shrink-0">
          <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-gradient-to-br from-primary-container to-primary text-on-primary flex items-center justify-center text-3xl sm:text-4xl font-extrabold shadow-[0_12px_28px_rgba(0,97,148,0.28)]">
            {{ $initial }}
          </div>
          <span class="absolute -bottom-1 -right-1 px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container text-[10px] font-extrabold uppercase tracking-wider shadow-sm flex items-center gap-0.5">
            <span class="material-symbols-outlined text-[13px]">verified</span>
            Aktif
          </span>
        </div>

        <!-- Account Summary -->
        <div class="flex flex-col gap-1.5">
          <div class="flex flex-wrap items-center gap-2">
            <h1 class="text-xl sm:text-2xl font-extrabold text-on-surface">{{ $authUser['name'] }}</h1>
            <span class="px-3 py-1 rounded-full {{ $roleBadgeClass }} text-xs font-extrabold uppercase tracking-wider">
              {{ $roleLabel }}
            </span>
          </div>
          <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm text-on-surface-variant font-medium">
            <span class="flex items-center gap-1.5">
              <span class="material-symbols-outlined text-primary text-[17px]">mail</span>
              <span>{{ $authUser['email'] }}</span>
            </span>
            @if (!empty($authUser['phone']))
              <span class="text-slate-300">•</span>
              <span class="flex items-center gap-1.5">
                <span class="material-symbols-outlined text-primary text-[17px]">call</span>
                <span>{{ $authUser['phone'] }}</span>
              </span>
            @endif
          </div>
        </div>
      </div>

      <!-- Role Action & Logout Buttons inside /profile -->
      <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto justify-start lg:justify-end">
        @if ($roleKey === 'admin')
          <a href="{{ route('admin.services.index') }}" class="px-5 py-3 rounded-full bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container text-xs sm:text-sm font-extrabold shadow-md transition-all flex items-center gap-2">
            <span class="material-symbols-outlined text-[19px]">admin_panel_settings</span>
            <span>Buka Panel Admin</span>
          </a>
        @elseif ($isMitraRole)
          @php $mitraRoute = $mitraCategory === 'cleaning' ? route('mitra.bersih') : route('mitra.pindahan'); @endphp
          <a href="{{ $mitraRoute }}" class="px-5 py-3 rounded-full bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container text-xs sm:text-sm font-extrabold shadow-md transition-all flex items-center gap-2">
            <span class="material-symbols-outlined text-[19px]">{{ $mitraCategory === 'cleaning' ? 'cleaning_services' : 'local_shipping' }}</span>
            <span>{{ $mitraCategory === 'cleaning' ? 'Portal Mitra Bersih-Bersih' : 'Portal Mitra Pindahan' }}</span>
          </a>
        @else
          <a href="{{ url('/') }}#katalog-layanan" class="px-5 py-3 rounded-full bg-primary hover:bg-primary-container text-on-primary text-xs sm:text-sm font-extrabold shadow-md transition-all flex items-center gap-2">
            <span class="material-symbols-outlined text-[19px]">local_shipping</span>
            <span>Pesan Layanan</span>
          </a>
        @endif

        <!-- TOMBOL LOGOUT RESMI DI DALAM HALAMAN /profile -->
        <form action="{{ route('logout') }}" method="POST" class="inline" onsubmit="try { localStorage.removeItem('access_token'); localStorage.removeItem('shift_jwt_token'); } catch(e) {}">
          @csrf
          <button type="submit" class="px-5 py-3 rounded-full bg-error-container/80 hover:bg-error hover:text-white text-error text-xs sm:text-sm font-extrabold shadow-sm transition-all flex items-center gap-2 cursor-pointer">
            <span class="material-symbols-outlined text-[19px]">logout</span>
            <span>Logout</span>
          </button>
        </form>
      </div>
    </section>

    <!-- DETAIL INFORMASI AKUN & PENGATURAN -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

      <!-- Left Column (8 Cols): Form Informasi Akun -->
      <div class="lg:col-span-8 rounded-3xl bg-surface-container-lowest/95 backdrop-blur-xl p-6 sm:p-8 shadow-md border border-slate-200/80 flex flex-col gap-6">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
          <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-primary">Informasi Akun Pengguna</span>
            <h2 class="text-lg sm:text-xl font-extrabold text-on-surface mt-0.5">Data Diri &amp; Kontak Terdaftar</h2>
          </div>
          <span class="px-3 py-1 rounded-full bg-surface-container-high text-primary text-xs font-bold flex items-center gap-1">
            <span class="material-symbols-outlined text-[15px]">shield_lock</span>
            <span>Sesi Terverifikasi</span>
          </span>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          @csrf

          <!-- Nama Lengkap -->
          <div class="sm:col-span-2 flex flex-col gap-1.5">
            <label for="profileName" class="text-xs font-bold text-on-surface">Nama Lengkap</label>
            <div class="relative">
              <span class="material-symbols-outlined text-[19px] text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2">person</span>
              <input
                type="text"
                id="profileName"
                name="name"
                required
                value="{{ old('name', $authUser['name'] ?? '') }}"
                class="w-full pl-11 pr-4 py-3 rounded-2xl bg-surface-container-low/70 border border-slate-200 focus:border-primary focus:bg-white focus:outline-none text-xs sm:text-sm font-semibold text-on-surface"
              />
            </div>
          </div>

          <!-- Email -->
          <div class="flex flex-col gap-1.5">
            <label for="profileEmail" class="text-xs font-bold text-on-surface">Alamat Email</label>
            <div class="relative">
              <span class="material-symbols-outlined text-[19px] text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2">mail</span>
              <input
                type="email"
                id="profileEmail"
                name="email"
                required
                value="{{ old('email', $authUser['email'] ?? '') }}"
                class="w-full pl-11 pr-4 py-3 rounded-2xl bg-surface-container-low/70 border border-slate-200 focus:border-primary focus:bg-white focus:outline-none text-xs sm:text-sm font-semibold text-on-surface"
              />
            </div>
          </div>

          <!-- Nomor WhatsApp -->
          <div class="flex flex-col gap-1.5">
            <label for="profilePhone" class="text-xs font-bold text-on-surface">Nomor WhatsApp</label>
            <div class="relative">
              <span class="material-symbols-outlined text-[19px] text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2">call</span>
              <input
                type="text"
                id="profilePhone"
                name="phone"
                value="{{ old('phone', $authUser['phone'] ?? '') }}"
                placeholder="0812xxxxxxxx"
                class="w-full pl-11 pr-4 py-3 rounded-2xl bg-surface-container-low/70 border border-slate-200 focus:border-primary focus:bg-white focus:outline-none text-xs sm:text-sm font-semibold text-on-surface"
              />
            </div>
          </div>

          <!-- Role (Read-only display) -->
          <div class="sm:col-span-2 flex flex-col gap-1.5">
            <label class="text-xs font-bold text-on-surface">Role / Peran Akun di SHIFT</label>
            <div class="px-4 py-3 rounded-2xl bg-surface-container-low/60 border border-slate-200 flex items-center justify-between">
              <span class="text-xs sm:text-sm font-extrabold text-primary">{{ $roleLabel }} ({{ strtoupper($roleKey) }})</span>
              <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">Aktif</span>
            </div>
          </div>

          <div class="sm:col-span-2 pt-2 flex justify-end">
            <button type="submit" class="px-6 py-3 rounded-full bg-primary hover:bg-primary-container text-on-primary text-xs sm:text-sm font-extrabold shadow-md transition-all flex items-center gap-2 cursor-pointer">
              <span class="material-symbols-outlined text-[18px]">save</span>
              <span>Simpan Perubahan Profil</span>
            </button>
          </div>
        </form>
      </div>

      <!-- Right Column (4 Cols): Akses Cepat & Keamanan Sesi -->
      <div class="lg:col-span-4 flex flex-col gap-6">
        <div class="rounded-3xl bg-surface-container-lowest/95 backdrop-blur-xl p-6 shadow-md border border-slate-200/80 flex flex-col gap-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-primary-fixed text-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[22px]">dashboard</span>
            </div>
            <div>
              <h3 class="text-sm sm:text-base font-extrabold text-on-surface">Navigasi Cepat Akun</h3>
              <p class="text-xs text-on-surface-variant">Akses langsung fitur sesuai peran Anda</p>
            </div>
          </div>

          <div class="flex flex-col gap-2.5">
            <a href="{{ url('/') }}" class="p-3.5 rounded-2xl bg-surface-container-low/70 hover:bg-surface-container text-xs sm:text-sm font-bold text-on-surface flex items-center justify-between transition-all">
              <span class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-primary text-[19px]">home</span>
                <span>Beranda &amp; Katalog Layanan</span>
              </span>
              <span class="material-symbols-outlined text-[18px] text-slate-400">chevron_right</span>
            </a>

            @if ($roleKey === 'admin')
              <a href="{{ route('admin.services.index') }}" class="p-3.5 rounded-2xl bg-secondary-container/40 hover:bg-secondary-container text-xs sm:text-sm font-extrabold text-on-secondary-container flex items-center justify-between transition-all">
                <span class="flex items-center gap-2.5">
                  <span class="material-symbols-outlined text-[19px]">admin_panel_settings</span>
                  <span>Panel Admin Command Center</span>
                </span>
                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
              </a>
            @endif

            <a href="{{ asset('history.html') }}" class="p-3.5 rounded-2xl bg-surface-container-low/70 hover:bg-surface-container text-xs sm:text-sm font-bold text-on-surface flex items-center justify-between transition-all">
              <span class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-primary text-[19px]">receipt_long</span>
                <span>Riwayat Pesanan Saya</span>
              </span>
              <span class="material-symbols-outlined text-[18px] text-slate-400">chevron_right</span>
            </a>

            <a href="{{ route('mitra.register.form') }}" class="p-3.5 rounded-2xl bg-surface-container-low/70 hover:bg-surface-container text-xs sm:text-sm font-bold text-on-surface flex items-center justify-between transition-all">
              <span class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-primary text-[19px]">badge</span>
                <span>Pendaftaran &amp; Status Mitra</span>
              </span>
              <span class="material-symbols-outlined text-[18px] text-slate-400">chevron_right</span>
            </a>
          </div>
        </div>

        <!-- Card Keluar Sesi (Logout) -->
        <div class="rounded-3xl bg-error-container/30 p-6 border border-error/20 flex flex-col gap-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-error text-white flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[20px]">power_settings_new</span>
            </div>
            <div>
              <h3 class="text-sm sm:text-base font-extrabold text-on-error-container">Akhiri Sesi Login</h3>
              <p class="text-xs text-on-surface-variant">Keluar dari akun SHIFT di perangkat ini</p>
            </div>
          </div>

          <form action="{{ route('logout') }}" method="POST" onsubmit="try { localStorage.removeItem('access_token'); localStorage.removeItem('shift_jwt_token'); } catch(e) {}">
            @csrf
            <button type="submit" class="w-full py-3 px-5 rounded-full bg-error hover:bg-red-700 text-white text-xs sm:text-sm font-extrabold shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
              <span class="material-symbols-outlined text-[18px]">logout</span>
              <span>Logout dari Akun SHIFT</span>
            </button>
          </form>
        </div>
      </div>

    </div>

  </main>

  <!-- Footer -->
  <footer class="relative z-10 bg-surface-container-lowest border-t border-slate-100 py-5">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-on-surface-variant">
      <span class="font-bold text-on-surface">SHIFT &mdash; Jasa Pindahan &amp; Bersih-Bersih</span>
      <span>&copy; {{ date('Y') }} PT Siap Hadir Fleksibel Tuntas. All Rights Reserved.</span>
    </div>
  </footer>

</body>
</html>

