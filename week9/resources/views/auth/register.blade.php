<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Sign Up &mdash; Daftar Akun Pelanggan &amp; Mitra SHIFT</title>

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

  <!-- Main Content -->
  <main class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 pt-28 pb-16 flex-1 flex flex-col items-center">

    <!-- Header Section -->
    <div class="text-center max-w-2xl flex flex-col items-center gap-2">
      <div class="inline-flex items-center gap-1.5 px-4 py-1 rounded-full bg-surface-container-high/80 text-primary text-xs font-extrabold uppercase tracking-wider">
        <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
        <span>Pendaftaran Akun Baru SHIFT</span>
      </div>
      <h1 class="text-2xl sm:text-4xl font-extrabold text-on-surface tracking-tight mt-1">
        Pilih Peran Anda di Ekosistem <span class="text-primary">SHIFT</span>
      </h1>
      <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
        Pendaftaran publik tersedia untuk <strong>Pelanggan</strong> dan <strong>Mitra Kerja Lapangan</strong>. (Akses Administrator bersifat internal <em>Invite-Only</em>).
      </p>
    </div>

    <!-- Role Selection Cards (2 Public Roles: Pelanggan vs Mitra Lapangan) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full mt-8">

      <!-- Card 1: Daftar Sebagai Pelanggan -->
      <div class="group relative rounded-3xl bg-surface-container-lowest/95 backdrop-blur-2xl p-6 sm:p-8 shadow-xl border-2 border-primary/20 flex flex-col justify-between gap-6">
        <div class="flex flex-col gap-5">
          <div class="flex items-start justify-between gap-4">
            <div class="w-14 h-14 rounded-2xl bg-primary text-on-primary flex items-center justify-center shadow-md shrink-0">
              <span class="material-symbols-outlined text-[30px]">person_pin_circle</span>
            </div>
            <span class="px-3 py-1 rounded-full bg-primary-fixed text-primary text-xs font-extrabold uppercase tracking-wider">
              Akun Pelanggan
            </span>
          </div>

          <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface">Daftar Sebagai Pelanggan</h2>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">
              Buat akun instan untuk memesan armada pindahan kos/rumah/apartemen atau layanan deep cleaning &amp; sanitasi hunian.
            </p>
          </div>

          @if (isset($errors) && $errors->any())
          <div class="p-3.5 rounded-2xl bg-error-container/80 border border-error/30 text-on-error-container text-xs font-bold">
            @foreach ($errors->all() as $error)
              <div>• {{ $error }}</div>
            @endforeach
          </div>
          @endif

          <!-- Form Sign Up Pelanggan -->
          <form action="{{ route('register.submit') }}" method="POST" class="flex flex-col gap-3.5">
            @csrf

            <div>
              <label for="regName" class="text-xs font-bold text-on-surface block mb-1">Nama Lengkap <span class="text-error">*</span></label>
              <input
                type="text"
                id="regName"
                name="name"
                required
                value="{{ old('name') }}"
                placeholder="Contoh: Dimas Aditya Pratama"
                class="w-full px-4 py-3 rounded-2xl bg-surface-container-low border border-slate-200 focus:border-primary focus:bg-white focus:outline-none text-xs sm:text-sm font-semibold text-on-surface"
              />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label for="regEmail" class="text-xs font-bold text-on-surface block mb-1">Alamat Email <span class="text-error">*</span></label>
                <input
                  type="email"
                  id="regEmail"
                  name="email"
                  required
                  value="{{ old('email') }}"
                  placeholder="nama@gmail.com"
                  class="w-full px-4 py-3 rounded-2xl bg-surface-container-low border border-slate-200 focus:border-primary focus:bg-white focus:outline-none text-xs sm:text-sm font-semibold text-on-surface"
                />
              </div>

              <div>
                <label for="regPhone" class="text-xs font-bold text-on-surface block mb-1">Nomor WhatsApp <span class="text-error">*</span></label>
                <input
                  type="tel"
                  id="regPhone"
                  name="phone"
                  required
                  value="{{ old('phone') }}"
                  placeholder="0812xxxxxxxx"
                  class="w-full px-4 py-3 rounded-2xl bg-surface-container-low border border-slate-200 focus:border-primary focus:bg-white focus:outline-none text-xs sm:text-sm font-semibold text-on-surface"
                />
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label for="regPassword" class="text-xs font-bold text-on-surface block mb-1">Kata Sandi <span class="text-error">*</span></label>
                <input
                  type="password"
                  id="regPassword"
                  name="password"
                  required
                  minlength="6"
                  placeholder="Minimal 6 karakter"
                  class="w-full px-4 py-3 rounded-2xl bg-surface-container-low border border-slate-200 focus:border-primary focus:bg-white focus:outline-none text-xs sm:text-sm font-semibold text-on-surface"
                />
              </div>

              <div>
                <label for="regPasswordConfirm" class="text-xs font-bold text-on-surface block mb-1">Konfirmasi Sandi <span class="text-error">*</span></label>
                <input
                  type="password"
                  id="regPasswordConfirm"
                  name="password_confirmation"
                  required
                  minlength="6"
                  placeholder="Ulangi kata sandi"
                  class="w-full px-4 py-3 rounded-2xl bg-surface-container-low border border-slate-200 focus:border-primary focus:bg-white focus:outline-none text-xs sm:text-sm font-semibold text-on-surface"
                />
              </div>
            </div>

            <button
              type="submit"
              class="mt-2 w-full py-3.5 px-6 rounded-full bg-primary hover:bg-primary-container text-on-primary text-xs sm:text-sm font-extrabold shadow-lg shadow-primary/20 transition-all flex items-center justify-between cursor-pointer"
            >
              <span>Daftar Akun Pelanggan Sekarang</span>
              <span class="w-7 h-7 rounded-full bg-white/15 flex items-center justify-center">
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
              </span>
            </button>
          </form>
        </div>
      </div>

      <!-- Card 2: Daftar Sebagai Mitra Kerja Lapangan -->
      <div class="group relative rounded-3xl bg-surface-container-lowest/95 backdrop-blur-2xl p-6 sm:p-8 shadow-xl border border-slate-200 flex flex-col justify-between gap-6">
        <div class="flex flex-col gap-5">
          <div class="flex items-start justify-between gap-4">
            <div class="w-14 h-14 rounded-2xl bg-secondary-container text-on-secondary-container flex items-center justify-center shadow-md shrink-0">
              <span class="material-symbols-outlined text-[30px]">handyman</span>
            </div>
            <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-xs font-extrabold uppercase tracking-wider flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">stars</span>
              <span>3 Spesialisasi Mitra</span>
            </span>
          </div>

          <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-on-surface">Daftar Sebagai Mitra Kerja Lapangan</h2>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">
              Untuk pengemudi armada (Pick-up/Van/Truk Engkel), tenaga helper angkut profesional, atau teknisi spesialis deep cleaning &amp; sanitasi.
            </p>
          </div>

          <!-- Perks Summary List -->
          <div class="p-4 rounded-2xl bg-surface-container-low/70 border border-slate-200/80 flex flex-col gap-3 text-xs">
            <div class="flex items-center gap-2.5">
              <span class="material-symbols-outlined text-primary text-[20px]">local_shipping</span>
              <div>
                <span class="font-extrabold text-on-surface block">1. Mitra Driver Logistik</span>
                <span class="text-on-surface-variant">Armada Pick-Up Bak, Blind Van, Pick-Up Box, &amp; Truk Engkel CDE</span>
              </div>
            </div>
            <div class="flex items-center gap-2.5">
              <span class="material-symbols-outlined text-tertiary text-[20px]">engineering</span>
              <div>
                <span class="font-extrabold text-on-surface block">2. Mitra Helper Angkut</span>
                <span class="text-on-surface-variant">Bongkar-muat, packing barang pindahan, &amp; penataan perabot</span>
              </div>
            </div>
            <div class="flex items-center gap-2.5">
              <span class="material-symbols-outlined text-secondary text-[20px]">cleaning_services</span>
              <div>
                <span class="font-extrabold text-on-surface block">3. Spesialis Deep Clean &amp; Sanitasi</span>
                <span class="text-on-surface-variant">Pembersihan hunian, cuci kasur hydro-vacuum, &amp; sterilisasi UV-C</span>
              </div>
            </div>
          </div>

          <div class="p-4 rounded-2xl bg-secondary-fixed/30 border border-secondary-container text-xs text-on-surface-variant leading-relaxed">
            <strong class="text-on-surface">Tahap Verifikasi Mitra:</strong> Pendaftaran mitra membutuhkan pengisian spesifikasi armada/keahlian serta unggah berkas <strong>KTP Elektronik</strong> dan dokumen pendukung (SIM/STNK/SKCK) untuk diverifikasi Tim Admin SHIFT.
          </div>
        </div>

        <a
          href="{{ url('/daftar-mitra') }}"
          class="w-full py-3.5 px-6 rounded-full bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container text-xs sm:text-sm font-extrabold shadow-lg transition-all flex items-center justify-between"
        >
          <span>Buka Formulir Lengkap &amp; Unggah Berkas Mitra</span>
          <span class="w-7 h-7 rounded-full bg-on-secondary-container/10 flex items-center justify-center">
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
          </span>
        </a>
      </div>

    </div>

    <div class="mt-8 text-center text-xs text-on-surface-variant">
      Sudah memiliki akun terdaftar?
      <a href="{{ route('login') }}" class="font-extrabold text-primary hover:underline ml-1">Masuk ke Akun Anda (Sign In) &rarr;</a>
    </div>

  </main>

  <footer class="relative z-10 py-4 text-center text-xs text-on-surface-variant border-t border-slate-100 bg-surface-container-lowest">
    © {{ date('Y') }} PT Siap Hadir Fleksibel Tuntas • SHIFT Indonesia
  </footer>

</body>
</html>

