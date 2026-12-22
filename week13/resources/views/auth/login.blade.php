<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Sign In &mdash; SHIFT Indonesia</title>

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
    body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui; }
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
      user-select: none;
    }
  </style>
</head>
<body class="bg-background text-on-surface antialiased min-h-screen flex flex-col justify-between relative overflow-x-hidden">

  <!-- Soft UI Decorative Orbs -->
  <div class="fixed -top-28 -left-28 w-96 h-96 rounded-full bg-primary-fixed blur-3xl opacity-45 pointer-events-none"></div>
  <div class="fixed top-1/3 -right-28 w-96 h-96 rounded-full bg-secondary-fixed blur-3xl opacity-30 pointer-events-none"></div>

  <!-- Navbar -->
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
        <a href="{{ url('/daftar-mitra') }}" class="px-4 py-1.5 rounded-full text-xs sm:text-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors">Daftar Mitra</a>
      </nav>

      <div class="flex items-center gap-2">
        @include('partials.navbar-auth')
      </div>
    </div>
  </header>

  <!-- Main Sign In Card -->
  <main class="relative z-10 w-full max-w-lg mx-auto px-4 pt-28 pb-12 flex-1 flex items-center justify-center">
    <div class="w-full rounded-3xl bg-surface-container-lowest/95 backdrop-blur-xl p-6 sm:p-9 shadow-2xl border border-slate-100 flex flex-col gap-6">

      <!-- Mode Switcher Pill (Sign In / Sign Up) -->
      <div class="p-1.5 rounded-full bg-surface-container-high/70 flex items-center gap-1">
        <a href="{{ route('login') }}" class="flex-1 py-2.5 px-4 rounded-full bg-primary text-on-primary text-xs sm:text-sm font-extrabold shadow-sm flex items-center justify-center gap-1.5">
          <span class="material-symbols-outlined text-[18px]">login</span>
          <span>Masuk (Sign In)</span>
        </a>
        <a href="{{ route('register') }}" class="flex-1 py-2.5 px-4 rounded-full text-on-surface-variant hover:text-on-surface text-xs sm:text-sm font-bold flex items-center justify-center gap-1.5 transition-all">
          <span class="material-symbols-outlined text-[18px]">person_add</span>
          <span>Daftar Baru (Sign Up)</span>
        </a>
      </div>

      <!-- Header -->
      <div class="flex flex-col items-center text-center gap-1.5">
        <div class="w-14 h-14 rounded-2xl bg-primary-fixed/70 text-primary flex items-center justify-center shadow-inner">
          <span class="material-symbols-outlined text-[30px]">shield_person</span>
        </div>
        <h1 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight mt-1">
          Masuk ke Akun SHIFT Anda
        </h1>
        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
          Satu pintu masuk terpadu untuk <strong>Pelanggan</strong>, <strong>Mitra Lapangan</strong>, maupun <strong>Administrator</strong>. Sistem otomatis mengarahkan ke halaman sesuai peran Anda.
        </p>
      </div>

      <!-- Flash Alerts -->
      @if (session('error'))
      <div class="p-3.5 rounded-2xl bg-error-container/80 border border-error/30 text-on-error-container text-xs font-bold flex items-center gap-2.5">
        <span class="material-symbols-outlined text-error text-[20px] shrink-0">gpp_maybe</span>
        <span>{{ session('error') }}</span>
      </div>
      @endif

      @if (session('success'))
      <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center gap-2.5">
        <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0">check_circle</span>
        <span>{{ session('success') }}</span>
      </div>
      @endif

      @if (isset($errors) && $errors->any())
      <div class="p-3.5 rounded-2xl bg-error-container/80 border border-error/30 text-on-error-container text-xs font-bold">
        @foreach ($errors->all() as $error)
          <div>• {{ $error }}</div>
        @endforeach
      </div>
      @endif

      <!-- Universal Login Form -->
      <form action="{{ route('login.submit') }}" method="POST" class="flex flex-col gap-4">
        @csrf

        <div class="flex flex-col gap-1.5">
          <label for="loginEmail" class="text-xs font-bold text-on-surface">Alamat Email / Nomor WhatsApp</label>
          <div class="relative">
            <span class="material-symbols-outlined text-[18px] text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2">person</span>
            <input
              type="text"
              id="loginEmail"
              name="email"
              required
              value="{{ old('email') }}"
              placeholder="nama@email.com atau 0812xxxxxxxx"
              class="w-full pl-10 pr-4 py-3.5 rounded-2xl bg-surface-container-low/80 border border-slate-200 focus:border-primary focus:bg-white focus:outline-none text-xs sm:text-sm font-semibold text-on-surface transition-all"
            />
          </div>
        </div>

        <div class="flex flex-col gap-1.5">
          <label for="loginPassword" class="text-xs font-bold text-on-surface">Kata Sandi / PIN</label>
          <div class="relative">
            <span class="material-symbols-outlined text-[18px] text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2">key</span>
            <input
              type="password"
              id="loginPassword"
              name="password"
              required
              placeholder="Masukkan kata sandi akun Anda"
              class="w-full pl-10 pr-4 py-3.5 rounded-2xl bg-surface-container-low/80 border border-slate-200 focus:border-primary focus:bg-white focus:outline-none text-xs sm:text-sm font-semibold text-on-surface transition-all"
            />
          </div>
        </div>

        <button
          type="submit"
          class="mt-1 w-full py-3.5 px-6 rounded-full bg-primary hover:bg-primary-container text-on-primary text-xs sm:text-sm font-extrabold shadow-lg shadow-primary/25 transition-all flex items-center justify-center gap-2 cursor-pointer"
        >
          <span class="material-symbols-outlined text-[19px]">login</span>
          <span>Sign In Sekarang</span>
        </button>
      </form>

      <!-- Quick Role Demo Fill Buttons -->
      <div class="p-4 rounded-2xl bg-surface-container-low/80 border border-slate-200/80 flex flex-col gap-2.5 text-xs">
        <span class="font-extrabold text-primary uppercase tracking-wider text-[11px] flex items-center gap-1.5">
          <span class="material-symbols-outlined text-[15px]">bolt</span>
          Akses Cepat Akun Terdaftar
        </span>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
          <button
            type="button"
            onclick="fillLogin('pelanggan@shift.id', 'pelanggan123')"
            class="p-2.5 rounded-xl bg-white hover:bg-primary-fixed/40 border border-slate-200 text-left transition-all cursor-pointer"
          >
            <span class="font-extrabold text-primary block text-[11px]">1. Pelanggan</span>
            <span class="font-mono text-[10px] text-slate-500 block truncate">pelanggan@shift.id</span>
          </button>

          <button
            type="button"
            onclick="fillLogin('budi.santoso@shift.id', 'mitra123')"
            class="p-2.5 rounded-xl bg-white hover:bg-secondary-fixed/40 border border-slate-200 text-left transition-all cursor-pointer"
          >
            <span class="font-extrabold text-secondary block text-[11px]">2. Mitra Pindahan</span>
            <span class="font-mono text-[10px] text-slate-500 block truncate">budi.santoso@shift.id</span>
          </button>

          <button
            type="button"
            onclick="fillLogin('siti.maryam@shift.id', 'mitra123')"
            class="p-2.5 rounded-xl bg-white hover:bg-tertiary-fixed/50 border border-slate-200 text-left transition-all cursor-pointer"
          >
            <span class="font-extrabold text-tertiary block text-[11px]">3. Mitra Bersih-Bersih</span>
            <span class="font-mono text-[10px] text-slate-500 block truncate">siti.maryam@shift.id</span>
          </button>

          <button
            type="button"
            onclick="fillLogin('admin@shift.id', 'shiftadmin123')"
            class="p-2.5 rounded-xl bg-white hover:bg-emerald-50 border border-slate-200 text-left transition-all cursor-pointer"
          >
            <span class="font-extrabold text-emerald-700 block text-[11px]">4. Admin (Invite)</span>
            <span class="font-mono text-[10px] text-slate-500 block truncate">admin@shift.id</span>
          </button>
        </div>
      </div>

      <!-- Footer Link to Sign Up -->
      <div class="pt-3 border-t border-slate-100 text-center text-xs text-on-surface-variant">
        Belum memiliki akun pelanggan atau ingin bergabung jadi mitra?
        <a href="{{ route('register') }}" class="font-extrabold text-primary hover:underline ml-1">Daftar Akun Baru (Sign Up) &rarr;</a>
      </div>

    </div>
  </main>

  <footer class="relative z-10 py-4 text-center text-xs text-on-surface-variant">
    © {{ date('Y') }} PT Siap Hadir Fleksibel Tuntas • SHIFT Indonesia
  </footer>

  <script>
    function fillLogin(email, pass) {
      document.getElementById('loginEmail').value = email;
      document.getElementById('loginPassword').value = pass;
    }
  </script>
</body>
</html>

