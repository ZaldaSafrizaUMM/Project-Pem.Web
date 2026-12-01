<!-- ========================================================================= -->
<!-- WEEK 9 - TASK 03: HALAMAN LOGIN ADMIN COMMAND CENTER SHIFT (INVITE-ONLY)  -->
<!-- Sistem akses khusus administrator operasional tanpa registrasi publik     -->
<!-- ========================================================================= -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Login Admin Command Center &mdash; SHIFT Indonesia</title>

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet"/>
  <!-- Material Symbols Outlined -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

  <!-- Tailwind CSS CDN + SHIFT Soft UI Palette -->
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

  <!-- Soft UI Decorative Ambient Orbs -->
  <div class="fixed -top-28 -left-28 w-96 h-96 rounded-full bg-primary-fixed blur-3xl opacity-45 pointer-events-none"></div>
  <div class="fixed top-1/3 -right-28 w-96 h-96 rounded-full bg-secondary-fixed blur-3xl opacity-30 pointer-events-none"></div>

  <!-- Top Bar -->
  <header class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 pt-6 flex items-center justify-between">
    <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
      <div class="w-10 h-10 bg-primary rounded-2xl flex items-center justify-center text-white shadow-[0_4px_12px_rgba(0,97,148,0.25)] group-hover:scale-105 transition-transform">
        <span class="material-symbols-outlined text-[22px]">local_shipping</span>
      </div>
      <div class="flex flex-col">
        <span class="text-base font-extrabold text-primary tracking-tight leading-none">SHIFT</span>
        <span class="text-[11px] text-on-surface-variant font-bold uppercase tracking-wider mt-0.5">Command Center</span>
      </div>
    </a>

    <a href="{{ url('/') }}" class="px-4 py-2 rounded-full bg-surface-container-lowest hover:bg-surface-container text-on-surface-variant hover:text-primary border border-slate-200 text-xs font-bold shadow-sm transition-all flex items-center gap-1.5">
      <span class="material-symbols-outlined text-[16px]">arrow_back</span>
      <span>Kembali ke Halaman Pelanggan</span>
    </a>
  </header>

  <!-- Main Login Card Container -->
  <main class="relative z-10 w-full max-w-md mx-auto px-4 py-8 flex-1 flex items-center justify-center">
    <div class="w-full rounded-3xl bg-surface-container-lowest/95 backdrop-blur-xl p-6 sm:p-8 shadow-2xl border border-slate-100 flex flex-col gap-6">

      <!-- Invite-Only Security Header -->
      <div class="flex flex-col items-center text-center gap-2">
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container/40 text-secondary text-[11px] font-extrabold uppercase tracking-wider border border-secondary-container">
          <span class="material-symbols-outlined text-[15px]">lock_person</span>
          <span>Akses Internal • Invite-Only</span>
        </div>

        <div class="w-14 h-14 rounded-2xl bg-primary text-on-primary flex items-center justify-center shadow-lg shadow-primary/25 mt-1">
          <span class="material-symbols-outlined text-[30px]">admin_panel_settings</span>
        </div>

        <h1 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight mt-1">
          Admin Command Center
        </h1>
        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
          Portal manajemen layanan, penetapan tarif, dispatch armada, dan rekap pembayaran QRIS SHIFT. Khusus personel terotorisasi.
        </p>
      </div>

      <!-- Flash Alert Messages -->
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

      <!-- Login Form (No Public Registration) -->
      <form action="{{ url('/admin/login') }}" method="POST" class="flex flex-col gap-4">
        @csrf

        <div class="flex flex-col gap-1.5">
          <label for="adminEmail" class="text-xs font-bold text-on-surface">Email Administrator</label>
          <div class="relative">
            <span class="material-symbols-outlined text-[18px] text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2">mail</span>
            <input
              type="email"
              id="adminEmail"
              name="email"
              required
              value="{{ old('email', 'admin@shift.id') }}"
              placeholder="admin@shift.id"
              class="w-full pl-10 pr-4 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200 focus:border-primary focus:bg-white focus:outline-none text-xs sm:text-sm font-semibold text-on-surface transition-all"
            />
          </div>
        </div>

        <div class="flex flex-col gap-1.5">
          <label for="adminPassword" class="text-xs font-bold text-on-surface">Kata Sandi Otorisasi</label>
          <div class="relative">
            <span class="material-symbols-outlined text-[18px] text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2">key</span>
            <input
              type="password"
              id="adminPassword"
              name="password"
              required
              value="shiftadmin123"
              placeholder="••••••••••••"
              class="w-full pl-10 pr-4 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200 focus:border-primary focus:bg-white focus:outline-none text-xs sm:text-sm font-semibold text-on-surface transition-all"
            />
          </div>
        </div>

        <button
          type="submit"
          class="mt-1 w-full py-3.5 px-6 rounded-full bg-primary hover:bg-primary-container text-on-primary text-xs sm:text-sm font-extrabold shadow-lg shadow-primary/25 transition-all flex items-center justify-center gap-2 cursor-pointer"
        >
          <span class="material-symbols-outlined text-[19px]">login</span>
          <span>Masuk ke Command Center</span>
        </button>
      </form>

      <!-- Demo Credential Helper Box & Invite-Only Notice -->
      <div class="p-4 rounded-2xl bg-surface-container-low/80 border border-slate-200/80 flex flex-col gap-2 text-xs">
        <div class="flex items-center justify-between">
          <span class="font-extrabold text-primary uppercase tracking-wider text-[11px] flex items-center gap-1">
            <span class="material-symbols-outlined text-[15px]">verified_user</span>
            Akses Cepat Administrator
          </span>
          <button
            type="button"
            onclick="document.getElementById('adminEmail').value='admin@shift.id'; document.getElementById('adminPassword').value='shiftadmin123';"
            class="text-[11px] font-bold text-primary hover:underline cursor-pointer"
          >
            Isi Otomatis
          </button>
        </div>
        <div class="grid grid-cols-2 gap-2 pt-1 text-[11px] text-on-surface-variant">
          <div class="p-2 rounded-xl bg-white border border-slate-200/70">
            <span class="block text-[10px] text-slate-400">Email:</span>
            <code class="font-mono font-bold text-on-surface">admin@shift.id</code>
          </div>
          <div class="p-2 rounded-xl bg-white border border-slate-200/70">
            <span class="block text-[10px] text-slate-400">Password:</span>
            <code class="font-mono font-bold text-on-surface">shiftadmin123</code>
          </div>
        </div>
        <p class="text-[11px] text-slate-500 leading-relaxed pt-1 border-t border-slate-200/60">
          <strong>Kebijakan Keamanan:</strong> Portal ini tidak menyediakan pendaftaran mandiri (*Invite-Only*). Akun admin hanya diterbitkan oleh Divisi IT &amp; Operasional SHIFT.
        </p>
      </div>

    </div>
  </main>

  <!-- Minimal Footer -->
  <footer class="relative z-10 py-4 text-center text-xs text-on-surface-variant">
    © {{ date('Y') }} PT Siap Hadir Fleksibel Tuntas • SHIFT Internal Operations System
  </footer>

</body>
</html>

