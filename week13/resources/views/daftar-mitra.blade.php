<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <meta content="web_standard" name="shell-type"/>
  <title>SHIFT &mdash; Portal Pendaftaran &amp; Verifikasi Mitra Kerja</title>
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  
  <style>
    @layer base {
      html, body { margin: 0; padding: 0; scroll-behavior: smooth; }
      body { overscroll-behavior: none; font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui; }
      main > :first-child { margin-top: 0 !important; }
      main > :last-child { margin-bottom: 0 !important; }
    }
    ::-webkit-scrollbar { display: none; }
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
      user-select: none;
    }
  </style>
  
  <!-- Tailwind CSS CDN & Custom Configuration -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "on-error": "#ffffff",
            "on-tertiary-container": "#fcfcff",
            "surface-container-low": "#f2f3ff",
            "on-secondary-fixed": "#231b00",
            "tertiary-fixed-dim": "#7bd0ff",
            "on-primary-fixed-variant": "#004b73",
            "surface-dim": "#d2d9f4",
            "surface-container-highest": "#dae2fd",
            "background": "#faf8ff",
            "outline-variant": "#bfc7d2",
            "surface-tint": "#006398",
            "on-tertiary-fixed-variant": "#004c69",
            "secondary-fixed-dim": "#eec200",
            "surface-container": "#eaedff",
            "on-secondary-fixed-variant": "#574500",
            "error-container": "#ffdad6",
            "secondary": "#735c00",
            "on-tertiary": "#ffffff",
            "on-primary": "#ffffff",
            "inverse-primary": "#93ccff",
            "surface-container-high": "#e2e7ff",
            "on-secondary": "#ffffff",
            "on-surface": "#131b2e",
            "on-secondary-container": "#6f5900",
            "inverse-on-surface": "#eef0ff",
            "outline": "#707881",
            "on-background": "#131b2e",
            "secondary-container": "#fed01b",
            "primary-fixed": "#cce5ff",
            "tertiary-fixed": "#c4e7ff",
            "inverse-surface": "#283044",
            "on-primary-container": "#fdfcff",
            "tertiary": "#006387",
            "surface-bright": "#faf8ff",
            "on-tertiary-fixed": "#001e2c",
            "primary-container": "#007bb9",
            "primary": "#006194",
            "tertiary-container": "#007da9",
            "primary-fixed-dim": "#93ccff",
            "error": "#ba1a1a",
            "surface-container-lowest": "#ffffff",
            "surface-variant": "#dae2fd",
            "on-error-container": "#93000a",
            "surface": "#faf8ff",
            "on-primary-fixed": "#001d31",
            "on-surface-variant": "#3f4850",
            "secondary-fixed": "#ffe083"
          },
          borderRadius: {
            "DEFAULT": "1rem",
            "lg": "2rem",
            "xl": "3rem",
            "full": "9999px"
          },
          spacing: {
            "space-md": "1rem",
            "space-xs": "0.25rem",
            "margin": "2rem",
            "margin-mobile": "1rem",
            "gutter": "1.5rem",
            "space-sm": "0.5rem",
            "space-lg": "1.5rem",
            "space-xl": "2.5rem",
            "gutter-mobile": "1rem"
          },
          fontFamily: {
            "sans": ["Plus Jakarta Sans", "ui-sans-serif", "system-ui"],
            "headline-sm": ["Plus Jakarta Sans"],
            "label-md": ["Plus Jakarta Sans"],
            "display-mobile": ["Plus Jakarta Sans"],
            "body-lg": ["Plus Jakarta Sans"],
            "headline-lg": ["Plus Jakarta Sans"],
            "headline-md": ["Plus Jakarta Sans"],
            "label-lg": ["Plus Jakarta Sans"],
            "body-md": ["Plus Jakarta Sans"],
            "body-sm": ["Plus Jakarta Sans"],
            "headline-xl": ["Plus Jakarta Sans"],
            "label-sm": ["Plus Jakarta Sans"],
            "display": ["Plus Jakarta Sans"],
            "headline-xl-mobile": ["Plus Jakarta Sans"]
          },
          fontSize: {
            "headline-sm": ["18px", {"lineHeight": "26px", "letterSpacing": "0", "fontWeight": "600"}],
            "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600"}],
            "display-mobile": ["36px", {"lineHeight": "44px", "letterSpacing": "-0.025em", "fontWeight": "800"}],
            "body-lg": ["16px", {"lineHeight": "26px", "letterSpacing": "0", "fontWeight": "400"}],
            "headline-lg": ["28px", {"lineHeight": "36px", "letterSpacing": "-0.015em", "fontWeight": "700"}],
            "headline-md": ["22px", {"lineHeight": "30px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
            "label-lg": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}],
            "body-md": ["14px", {"lineHeight": "22px", "letterSpacing": "0", "fontWeight": "400"}],
            "body-sm": ["12px", {"lineHeight": "18px", "letterSpacing": "0.01em", "fontWeight": "400"}],
            "headline-xl": ["40px", {"lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
            "label-sm": ["10px", {"lineHeight": "14px", "letterSpacing": "0.05em", "fontWeight": "700"}],
            "display": ["56px", {"lineHeight": "64px", "letterSpacing": "-0.03em", "fontWeight": "800"}],
            "headline-xl-mobile": ["28px", {"lineHeight": "36px", "letterSpacing": "-0.02em", "fontWeight": "700"}]
          }
        }
      }
    };
  </script>
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased min-h-screen flex flex-col overflow-x-hidden">

  <!-- Header Navbar with Sticky Blur -->
  <header class="fixed top-0 left-0 right-0 z-50 bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] border-b border-slate-100">
    <div class="h-20 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-2 sm:gap-4">
      <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        <a class="flex items-center gap-2 group shrink-0" href="{{ url('/') }}">
          <div class="w-10 h-10 bg-primary rounded-2xl flex items-center justify-center text-white shadow-[0_4px_12px_rgba(0,97,148,0.25)] shrink-0">
            <span class="material-symbols-outlined text-[24px]">local_shipping</span>
          </div>
          <div class="flex flex-col min-w-0 max-w-[130px] sm:max-w-[200px]">
            <span class="font-headline-sm text-sm sm:text-base font-extrabold text-primary tracking-tight truncate leading-tight">SHIFT</span>
            <span class="font-label-sm text-[10px] sm:text-xs text-on-surface-variant font-semibold uppercase tracking-wider truncate">Pindah &amp; Bersih</span>
          </div>
        </a>
        <div class="hidden lg:flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high/60 shrink-0">
          <span class="material-symbols-outlined text-primary text-[15px]">verified_user</span>
          <span class="font-label-sm text-xs text-on-surface-variant font-medium">SSL Terenkripsi</span>
        </div>
      </div>

      <nav class="hidden md:flex items-center gap-space-sm bg-surface-container-low/80 p-1.5 rounded-full shadow-[0_0_1px_rgba(2,132,199,0.05)]">
        <a class="px-space-md py-1.5 rounded-full font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors" href="{{ url('/') }}">Beranda</a>
        <button type="button" onclick="showMitraStep('step1')" id="navBtnStep1" class="px-space-md py-1.5 rounded-full font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors cursor-pointer">Pilih Spesialisasi</button>
        <button type="button" onclick="showMitraStep('step2')" id="navBtnStep2" class="px-space-md py-1.5 transition-colors bg-surface-container-high text-on-surface font-semibold rounded-full cursor-pointer">Formulir &amp; Unggah Dokumen</button>
        <button type="button" onclick="showMitraStep('status')" id="navBtnStatus" class="px-space-md py-1.5 rounded-full font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors cursor-pointer">Status Pengajuan</button>
      </nav>

      <div class="flex items-center gap-1.5 sm:gap-2">
        @include('partials.navbar-auth')
      </div>
    </div>
  </header>

  <!-- Main View Router Container -->
  <main class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-12 flex-1 flex flex-col justify-center overflow-x-hidden">

    <!-- Flash Message Banner (Setelah Submit Berhasil) -->
    @if (session('success'))
    <div id="flashSuccessMitra" class="mb-6 rounded-3xl bg-emerald-50 border-2 border-emerald-300 p-6 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-start sm:items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-md">
          <span class="material-symbols-outlined text-[28px]">verified</span>
        </div>
        <div>
          <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-700">Pendaftaran Mitra Berhasil Dikirim</span>
          <h3 class="text-base sm:text-lg font-extrabold text-emerald-950 mt-0.5">{{ session('success') }}</h3>
          <p class="text-xs text-emerald-800 mt-1">
            Seluruh biodata, spesifikasi armada, dan dokumen KTP/pendukung Anda telah masuk ke antrean verifikasi Admin SHIFT.
          </p>
        </div>
      </div>
      <div class="flex items-center gap-2 shrink-0">
        <button type="button" onclick="showMitraStep('status')" class="px-4 py-2.5 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-sm transition-all cursor-pointer">
          Lihat Status Pengajuan
        </button>
      </div>
    </div>
    @endif

    @if (isset($errors) && $errors->any())
    <div class="mb-6 rounded-3xl bg-error-container/80 border border-error/30 p-5 shadow-md flex items-start gap-3">
      <div class="w-10 h-10 rounded-xl bg-error text-white flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[22px]">error</span>
      </div>
      <div>
        <span class="text-xs font-extrabold uppercase tracking-wider text-error block">Mohon Lengkapi Data &amp; Berkas Wajib</span>
        <ul class="list-disc list-inside text-xs sm:text-sm font-semibold text-on-error-container mt-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    </div>
    @endif

    <!-- ========================================================================= -->
    <!-- STEP 1: MITRA REGISTRATION - CHOOSE SPECIALIZATION                        -->
    <!-- ========================================================================= -->
    <section id="mitraSpecializationSection" class="hidden flex-col w-full py-space-md relative overflow-hidden">
      <div class="w-full max-w-[1140px] mx-auto flex flex-col gap-space-lg">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
          <div class="flex flex-col gap-space-xs">
            <nav class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant mb-1">
              <span class="text-primary font-semibold">Pendaftaran Mitra Kerja</span>
              <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
              <span class="bg-primary-fixed text-on-primary-fixed-variant px-2.5 py-0.5 rounded-full font-bold">Langkah 1: Pilih Spesialisasi</span>
            </nav>
            <h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight mt-1">
              Pilih 1 dari 3 Spesialisasi Mitra Kerja Anda
            </h1>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter items-stretch mt-space-sm">
          <!-- Card 1: Driver -->
          <label class="group relative cursor-pointer flex flex-col h-full select-none" onclick="selectRole('driver')">
            <input checked class="peer sr-only" name="mitra_role_step1" type="radio" value="driver"/>
            <div class="relative flex flex-col justify-between h-full p-space-lg rounded-lg bg-surface-container-lowest shadow-md peer-checked:shadow-xl peer-checked:bg-gradient-to-b peer-checked:from-surface-container-lowest peer-checked:to-surface-container-low peer-checked:-translate-y-1 border border-slate-100">
              <div class="flex flex-col gap-space-md">
                <div class="flex items-center justify-between">
                  <div class="w-14 h-14 rounded-2xl bg-primary-fixed flex items-center justify-center text-primary font-bold">
                    <span class="material-symbols-outlined text-[32px]">local_shipping</span>
                  </div>
                  <span class="px-3 py-1 rounded-full bg-primary-fixed/60 text-primary text-xs font-bold">Armada Logistik</span>
                </div>
                <div>
                  <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Mitra Driver Logistik</h2>
                  <p class="font-body-md text-body-md text-on-surface-variant mt-1.5 leading-relaxed">Pengemudi armada transportasi seperti Pick-up Bak/Box, Blind Van, atau Truk Engkel CDE.</p>
                </div>
              </div>
            </div>
          </label>

          <!-- Card 2: Helper -->
          <label class="group relative cursor-pointer flex flex-col h-full select-none" onclick="selectRole('helper')">
            <input class="peer sr-only" name="mitra_role_step1" type="radio" value="helper"/>
            <div class="relative flex flex-col justify-between h-full p-space-lg rounded-lg bg-surface-container-lowest shadow-md peer-checked:shadow-xl peer-checked:bg-gradient-to-b peer-checked:from-surface-container-lowest peer-checked:to-surface-container-low peer-checked:-translate-y-1 border border-slate-100">
              <div class="flex flex-col gap-space-md">
                <div class="flex items-center justify-between">
                  <div class="w-14 h-14 rounded-2xl bg-tertiary-fixed flex items-center justify-center text-tertiary font-bold">
                    <span class="material-symbols-outlined text-[32px]">handyman</span>
                  </div>
                  <span class="px-3 py-1 rounded-full bg-tertiary-fixed text-tertiary text-xs font-bold">Tenaga Angkut</span>
                </div>
                <div>
                  <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Mitra Helper Angkut</h2>
                  <p class="font-body-md text-body-md text-on-surface-variant mt-1.5 leading-relaxed">Tenaga profesional bongkar-muat, packing barang pindahan &amp; angkat perabot.</p>
                </div>
              </div>
            </div>
          </label>

          <!-- Card 3: Cleaner -->
          <label class="group relative cursor-pointer flex flex-col h-full select-none" onclick="selectRole('cleaner')">
            <input class="peer sr-only" name="mitra_role_step1" type="radio" value="cleaner"/>
            <div class="relative flex flex-col justify-between h-full p-space-lg rounded-lg bg-surface-container-lowest shadow-md peer-checked:shadow-xl peer-checked:bg-gradient-to-b peer-checked:from-surface-container-lowest peer-checked:to-surface-container-low peer-checked:-translate-y-1 border border-slate-100">
              <div class="flex flex-col gap-space-md">
                <div class="flex items-center justify-between">
                  <div class="w-14 h-14 rounded-2xl bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed font-bold">
                    <span class="material-symbols-outlined text-[32px]">cleaning_services</span>
                  </div>
                  <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-xs font-extrabold">Sanitasi Hunian</span>
                </div>
                <div>
                  <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Spesialis Deep Clean &amp; Sanitasi</h2>
                  <p class="font-body-md text-body-md text-on-surface-variant mt-1.5 leading-relaxed">Tenaga ahli pembersihan mendalam hunian, cuci kasur hidro-vakum, &amp; sanitasi.</p>
                </div>
              </div>
            </div>
          </label>
        </div>

        <div class="mt-space-md p-space-lg rounded-lg bg-surface-container-low flex flex-col sm:flex-row sm:items-center justify-between gap-space-lg border border-slate-100">
          <div>
            <span class="font-headline-sm text-headline-sm text-on-surface font-bold" id="summary-title">Mitra Driver Logistik</span>
            <p class="font-body-sm text-body-sm text-on-surface-variant" id="summary-desc">Langkah selanjutnya: unggah foto SIM, STNK, serta verifikasi kelayakan kendaraan operasional Anda.</p>
          </div>
          <button type="button" class="px-space-xl py-3.5 rounded-full bg-secondary-container text-on-secondary-container font-headline-sm text-headline-sm font-extrabold flex items-center justify-center gap-2 shadow-md hover:bg-secondary-fixed transition-all cursor-pointer" onclick="showMitraStep('step2')">
            <span>Lanjutkan ke Unggah Berkas</span>
            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
          </button>
        </div>
      </div>
    </section>

    <!-- ========================================================================= -->
    <!-- STEP 2: HIGH FIDELITY DRIVER, HELPER, CLEANER & DOKUMEN FORM              -->
    <!-- ========================================================================= -->
    <section id="mitraAuthSection" class="flex flex-col w-full max-w-[1280px] mx-auto py-space-xs">
      
      <!-- Condition A: Mitra Form Wrapper -->
      <div id="mitraFormWrapper" class="flex flex-col w-full gap-8">
        
        <!-- Category Switcher Pill Header & Role Tabs Capsule -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-2">
          <div>
            <div class="flex items-center gap-2 mb-2">
              <span class="px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm tracking-widest uppercase font-bold">Portal Registrasi Mitra SHIFT</span>
              <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
              <span class="font-body-sm text-body-sm text-on-surface-variant font-medium">Verifikasi Identitas, Spesifikasi &amp; Berkas</span>
            </div>
            <p id="formStepTitle" class="font-headline-lg text-headline-lg text-on-surface tracking-tight font-extrabold">Formulir &amp; Dokumen Khusus Driver Logistik</p>
          </div>
          
          <!-- Role Tabs Capsule -->
          <div class="inline-flex flex-wrap p-1.5 rounded-full bg-surface-container shadow-sm self-start md:self-auto border border-slate-200 gap-1">
            <button id="tabCapsuleDriver" onclick="switchRoleTabInForm('driver')" class="px-5 py-2 rounded-full bg-primary text-on-primary font-label-lg text-label-lg shadow-sm flex items-center gap-2 transition-all cursor-pointer" type="button">
              <span class="material-symbols-outlined text-[18px]">local_shipping</span>
              <span>Driver Logistik</span>
            </button>
            <button id="tabCapsuleHelper" onclick="switchRoleTabInForm('helper')" class="px-5 py-2 rounded-full text-on-surface-variant hover:text-on-surface font-label-lg text-label-lg flex items-center gap-2 transition-colors cursor-pointer" type="button">
              <span class="material-symbols-outlined text-[18px]">handyman</span>
              <span>Helper Angkut</span>
            </button>
            <button id="tabCapsuleCleaner" onclick="switchRoleTabInForm('cleaner')" class="px-5 py-2 rounded-full text-on-surface-variant hover:text-on-surface font-label-lg text-label-lg flex items-center gap-2 transition-colors cursor-pointer" type="button">
              <span class="material-symbols-outlined text-[18px]">sanitizer</span>
              <span>Spesialis Deep Clean</span>
            </button>
          </div>
        </div>

        <!-- Critical Requirement Notice Banner -->
        <div id="driverNoticeBanner" class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary/10 via-primary-fixed/20 to-surface-container-high p-5 sm:p-6 shadow-sm border border-slate-200">
          <div class="flex items-start sm:items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-on-primary shrink-0 shadow-sm">
              <span class="material-symbols-outlined text-[24px]">verified</span>
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2 flex-wrap">
                <span id="bannerTitle" class="font-headline-sm text-headline-sm text-primary font-extrabold">Persyaratan Spesifik Driver Logistik</span>
                <span class="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm uppercase font-bold">Wajib Dicek</span>
              </div>
              <p id="bannerDesc" class="font-body-md text-body-md text-on-surface-variant mt-0.5">
                Khusus Mitra Driver: Wajib memiliki KTP Elektronik, SIM A/B1 aktif, STNK aktif, serta kesiapan armada Pick-up, Blind Van, atau Truk Engkel CDE dengan kondisi fisik prima.
              </p>
            </div>
          </div>
        </div>

        <!-- Progress Stepper (4 Steps) -->
        <div class="w-full">
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="flex items-center gap-3 p-3 rounded-2xl bg-surface-container-high/60 backdrop-blur-sm cursor-pointer" onclick="showMitraStep('step1')">
              <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0 font-bold">
                <span class="material-symbols-outlined text-[18px]">check</span>
              </div>
              <div class="min-w-0">
                <p class="font-label-sm text-label-sm text-primary uppercase font-bold">Tahap 1</p>
                <p class="font-label-lg text-label-lg text-on-surface font-semibold truncate">Pilih Kategori</p>
              </div>
            </div>

            <div class="flex items-center gap-3 p-3 rounded-2xl bg-primary-fixed text-on-primary-fixed shadow-md">
              <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0 shadow-sm animate-pulse">
                <span class="material-symbols-outlined text-[18px]">cloud_upload</span>
              </div>
              <div class="min-w-0">
                <p class="font-label-sm text-label-sm text-on-primary-fixed-variant uppercase font-bold">Tahap 2 • Aktif</p>
                <p class="font-label-lg text-label-lg text-on-primary-fixed font-bold truncate">Data &amp; Berkas</p>
              </div>
            </div>

            <div class="flex items-center gap-3 p-3 rounded-2xl bg-surface-container-low opacity-80 cursor-pointer" onclick="showMitraStep('status')">
              <div class="w-9 h-9 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px]">schedule</span>
              </div>
              <div class="min-w-0">
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase font-bold">Tahap 3</p>
                <p class="font-label-lg text-label-lg text-on-surface-variant truncate">Verifikasi Berkas</p>
              </div>
            </div>

            <div class="flex items-center gap-3 p-3 rounded-2xl bg-surface-container-low opacity-60">
              <div class="w-9 h-9 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px]">verified_user</span>
              </div>
              <div class="min-w-0">
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase font-bold">Tahap 4</p>
                <p class="font-label-lg text-label-lg text-on-surface-variant truncate">Uji Fisik &amp; HRD</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Form & Sidebar Bento Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          
          <!-- LEFT COLUMN: FULL FORM SECTIONS (8 Cols) -->
          <form id="driverFullRegistrationForm" method="POST" action="{{ route('mitra.store') }}" enctype="multipart/form-data" class="lg:col-span-8 flex flex-col gap-10">
            @csrf
            <input type="hidden" id="bidangKeahlianInput" name="bidang_keahlian" value="{{ old('bidang_keahlian', 'Kru Pindahan') }}"/>
            <input type="hidden" id="subRoleInput" name="sub_role" value="{{ old('sub_role', 'driver') }}"/>
            <input type="hidden" id="kepemilikanInput" name="kepemilikan_armada" value="{{ old('kepemilikan_armada', 'Milik Sendiri') }}"/>

            <!-- SECTION 1: DATA DIRI & SPESIFIKASI ARMADA -->
            <div class="bg-surface-container-lowest/80 backdrop-blur-xl rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100">
              <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-100">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-2xl bg-primary-fixed flex items-center justify-center text-primary font-bold">
                    <span class="material-symbols-outlined text-[22px]">badge</span>
                  </div>
                  <div>
                    <h2 id="section1Title" class="font-headline-md text-headline-md text-on-surface font-extrabold">Data Pengemudi &amp; Spesifikasi Armada</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Pastikan data sesuai identitas KTP dan kualifikasi operasional Anda</p>
                  </div>
                </div>
                <span class="hidden sm:inline-flex px-3 py-1 rounded-full bg-surface-container-high text-primary font-label-sm text-label-sm font-bold uppercase">Bagian 01/02</span>
              </div>

              <div class="space-y-6">
                <!-- Driver Name & NIK -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                  <div>
                    <label for="mitraFullName" class="block font-label-lg text-label-lg text-on-surface mb-2 font-semibold">Nama Lengkap Sesuai KTP <span class="text-error">*</span></label>
                    <div class="relative">
                      <input id="mitraFullName" name="nama_lengkap" required class="w-full bg-surface-container-low px-4 py-3.5 pl-11 rounded-2xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner border border-slate-200" placeholder="Sesuai KTP &amp; SIM" type="text" value="{{ old('nama_lengkap') }}"/>
                      <span class="material-symbols-outlined absolute left-3.5 top-3.5 text-on-surface-variant text-[20px]">person</span>
                    </div>
                  </div>
                  <div>
                    <label for="driverNIK" class="block font-label-lg text-label-lg text-on-surface mb-2 font-semibold">NIK KTP (16 Digit) <span class="text-error">*</span></label>
                    <div class="relative">
                      <input id="driverNIK" name="nik" required maxlength="16" class="w-full bg-surface-container-low px-4 py-3.5 pl-11 rounded-2xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner font-mono tracking-wider border border-slate-200" placeholder="16 Digit NIK KTP" type="text" value="{{ old('nik') }}"/>
                      <span class="material-symbols-outlined absolute left-3.5 top-3.5 text-on-surface-variant text-[20px]">fingerprint</span>
                    </div>
                  </div>
                </div>

                <!-- Phone & Email -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                  <div>
                    <label for="mitraPhone" class="block font-label-lg text-label-lg text-on-surface mb-2 font-semibold">Nomor WhatsApp Aktif <span class="text-error">*</span></label>
                    <div class="relative">
                      <input id="mitraPhone" name="no_hp" required class="w-full bg-surface-container-low px-4 py-3.5 pl-11 pr-24 rounded-2xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner font-mono border border-slate-200" placeholder="08xxxxxxxxxx" type="tel" value="{{ old('no_hp') }}"/>
                      <span class="material-symbols-outlined absolute left-3.5 top-3.5 text-on-surface-variant text-[20px]">chat</span>
                      <span class="absolute right-3 top-2.5 px-2 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-bold">WhatsApp</span>
                    </div>
                  </div>

                  <div>
                    <label for="mitraEmail" class="block font-label-lg text-label-lg text-on-surface mb-2 font-semibold">Alamat Email Aktif <span class="text-error">*</span></label>
                    <div class="relative">
                      <input id="mitraEmail" name="email" required class="w-full bg-surface-container-low px-4 py-3.5 pl-11 rounded-2xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner border border-slate-200" placeholder="nama.mitra@gmail.com" type="email" value="{{ old('email') }}"/>
                      <span class="material-symbols-outlined absolute left-3.5 top-3.5 text-on-surface-variant text-[20px]">mail</span>
                    </div>
                  </div>
                </div>

                <!-- SIM Type & Area Operasional -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                  <div id="simTypeGroup">
                    <label for="driverSimType" class="block font-label-lg text-label-lg text-on-surface mb-2 font-semibold">Jenis SIM yang Dimiliki <span class="text-error">*</span></label>
                    <div class="relative">
                      <select id="driverSimType" name="jenis_sim" class="w-full bg-surface-container-low px-4 py-3.5 pl-11 rounded-2xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner appearance-none cursor-pointer border border-slate-200">
                        <option value="SIM A" @selected(old('jenis_sim', 'SIM A') === 'SIM A')>SIM A Polos (Mobil Penumpang / Blind Van / Bak)</option>
                        <option value="SIM A Umum" @selected(old('jenis_sim') === 'SIM A Umum')>SIM A Umum</option>
                        <option value="SIM B1" @selected(old('jenis_sim') === 'SIM B1')>SIM B1 (Truk Engkel CDE)</option>
                        <option value="SIM B1 Umum" @selected(old('jenis_sim') === 'SIM B1 Umum')>SIM B1 Umum (Truk Engkel / Box Besar)</option>
                        <option value="SIM C" @selected(old('jenis_sim') === 'SIM C')>SIM C (Motor Operasional)</option>
                      </select>
                      <span class="material-symbols-outlined absolute left-3.5 top-3.5 text-on-surface-variant text-[20px]">card_membership</span>
                      <span class="material-symbols-outlined absolute right-3.5 top-3.5 text-on-surface-variant pointer-events-none">expand_more</span>
                    </div>
                  </div>

                  <div>
                    <label for="mitraCity" class="block font-label-lg text-label-lg text-on-surface mb-2 font-semibold">Area Operasional Utama <span class="text-error">*</span></label>
                    <div class="relative">
                      <select id="mitraCity" name="domisili" class="w-full bg-surface-container-low px-4 py-3.5 pl-11 rounded-2xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest outline-none border border-slate-200 cursor-pointer appearance-none">
                        <option value="Jabodetabek Metro" @selected(old('domisili') === 'Jabodetabek Metro')>Jabodetabek Metro (Jakarta, Bogor, Depok, Tangerang, Bekasi)</option>
                        <option value="Sleman / D.I. Yogyakarta" @selected(old('domisili', 'Sleman / D.I. Yogyakarta') === 'Sleman / D.I. Yogyakarta')>Sleman / D.I. Yogyakarta &amp; Jawa Tengah</option>
                        <option value="Malang & Jawa Timur" @selected(old('domisili') === 'Malang & Jawa Timur')>Malang &amp; Jawa Timur</option>
                        <option value="Bandung Raya" @selected(old('domisili') === 'Bandung Raya')>Bandung Raya</option>
                      </select>
                      <span class="material-symbols-outlined absolute left-3.5 top-3.5 text-on-surface-variant text-[20px]">location_on</span>
                      <span class="material-symbols-outlined absolute right-3.5 top-3.5 text-on-surface-variant pointer-events-none">expand_more</span>
                    </div>
                  </div>
                </div>

                <!-- Armada Selector Cards Grid -->
                <div id="armadaSelectorGroup">
                  <label class="block font-label-lg text-label-lg text-on-surface mb-3 font-semibold">Tipe Armada yang Didaftarkan <span class="text-error">*</span></label>
                  @php $selectedArmada = old('armada', 'Pick-Up Bak'); @endphp
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5" id="armada-selector">
                    
                    <label class="armada-card cursor-pointer p-4 rounded-2xl {{ $selectedArmada === 'Pick-Up Bak' ? 'bg-primary-fixed/30 shadow-sm border-primary/20' : 'bg-surface-container-low hover:bg-surface-container-high border-slate-200' }} flex items-start gap-3 transition-all border">
                      <input @checked($selectedArmada === 'Pick-Up Bak') class="mt-1 accent-primary w-4 h-4 cursor-pointer" name="armada" type="radio" value="Pick-Up Bak"/>
                      <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                          <span class="font-label-lg text-label-lg text-on-surface font-bold">Pick-up Bak Terbuka</span>
                          <span class="px-2 py-0.5 rounded-full bg-primary text-on-primary font-label-sm text-label-sm">Terpal + Tali</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Gran Max / Carry / Traga muat s.d 1.5 ton, kos &amp; furnitur sedang.</p>
                      </div>
                    </label>

                    <label class="armada-card cursor-pointer p-4 rounded-2xl {{ $selectedArmada === 'Blind Van' ? 'bg-primary-fixed/30 shadow-sm border-primary/20' : 'bg-surface-container-low hover:bg-surface-container-high border-slate-200' }} transition-all flex items-start gap-3 border">
                      <input @checked($selectedArmada === 'Blind Van') class="mt-1 accent-primary w-4 h-4 cursor-pointer" name="armada" type="radio" value="Blind Van"/>
                      <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                          <span class="font-label-lg text-label-lg text-on-surface font-semibold">Blind Van Hemat</span>
                          <span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Tahan Hujan</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Gran Max / APV Van muat s.d 800 kg, barang tertutup aman.</p>
                      </div>
                    </label>

                    <label class="armada-card cursor-pointer p-4 rounded-2xl {{ $selectedArmada === 'Pick-Up Box' ? 'bg-primary-fixed/30 shadow-sm border-primary/20' : 'bg-surface-container-low hover:bg-surface-container-high border-slate-200' }} transition-all flex items-start gap-3 border">
                      <input @checked($selectedArmada === 'Pick-Up Box') class="mt-1 accent-primary w-4 h-4 cursor-pointer" name="armada" type="radio" value="Pick-Up Box"/>
                      <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                          <span class="font-label-lg text-label-lg text-on-surface font-semibold">Pick-up Box Tertutup</span>
                          <span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Box Alumunium</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">L300 / Gran Max Box muat kardus &amp; elektronik aman.</p>
                      </div>
                    </label>

                    <label class="armada-card cursor-pointer p-4 rounded-2xl {{ $selectedArmada === 'Truk Engkel' ? 'bg-primary-fixed/30 shadow-sm border-primary/20' : 'bg-surface-container-low hover:bg-surface-container-high border-slate-200' }} transition-all flex items-start gap-3 border">
                      <input @checked($selectedArmada === 'Truk Engkel') class="mt-1 accent-primary w-4 h-4 cursor-pointer" name="armada" type="radio" value="Truk Engkel"/>
                      <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                          <span class="font-label-lg text-label-lg text-on-surface font-semibold">Truk Engkel Box (CDE)</span>
                          <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold">Kapasitas Besar</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">4 Roda kapasitas 2.5 - 3.5 ton, pindahan rumah utuh &amp; kantor.</p>
                      </div>
                    </label>

                  </div>
                </div>

                <!-- Plat Nomor & Kepemilikan (Driver only) -->
                <div id="armadaSpecGroup" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                  <div>
                    <label id="mitraSpecLabel" for="mitraSpecInput" class="block font-label-lg text-label-lg text-on-surface mb-2 font-semibold">Plat Nomor &amp; Model Armada</label>
                    <div class="relative">
                      <input id="mitraSpecInput" name="plat_armada" class="w-full bg-surface-container-low px-4 py-3.5 pl-11 rounded-2xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner font-mono font-medium border border-slate-200" type="text" value="{{ old('plat_armada') }}" placeholder="Contoh: AB 1420 YK - Gran Max 2022"/>
                      <span class="material-symbols-outlined absolute left-3.5 top-3.5 text-on-surface-variant text-[20px]">pin</span>
                    </div>
                  </div>
                  <div>
                    <label class="block font-label-lg text-label-lg text-on-surface mb-2 font-semibold">Status Kepemilikan Armada</label>
                    <div class="grid grid-cols-3 gap-2">
                      <button class="ownership-btn py-3 px-2 rounded-2xl bg-primary text-on-primary font-label-md text-label-md font-semibold text-center transition-all cursor-pointer shadow-sm" type="button" data-val="Milik Sendiri">Milik Sendiri</button>
                      <button class="ownership-btn py-3 px-2 rounded-2xl bg-surface-container-low text-on-surface-variant font-label-md text-label-md font-semibold text-center transition-all hover:bg-surface-container cursor-pointer" type="button" data-val="Sewa / Rental">Sewa / Rental</button>
                      <button class="ownership-btn py-3 px-2 rounded-2xl bg-surface-container-low text-on-surface-variant font-label-md text-label-md font-semibold text-center transition-all hover:bg-surface-container cursor-pointer" type="button" data-val="Perusahaan">Perusahaan</button>
                    </div>
                  </div>
                </div>

                <!-- Helper Physical & Capacity Group (Helper & Cleaner) -->
                <div id="helperPhysicalGroup" class="hidden space-y-5">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                      <label for="helperDob" class="block font-label-lg text-label-lg text-on-surface mb-2 font-semibold">Tanggal Lahir</label>
                      <div class="relative">
                        <input id="helperDob" name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir') }}" class="w-full bg-surface-container-low px-4 py-3.5 pl-11 rounded-2xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner border border-slate-200"/>
                        <span class="material-symbols-outlined absolute left-3.5 top-3.5 text-on-surface-variant text-[20px]">cake</span>
                      </div>
                    </div>
                    <div>
                      <label class="block font-label-lg text-label-lg text-on-surface mb-2 font-semibold">Tinggi &amp; Berat Badan</label>
                      <div class="grid grid-cols-2 gap-2">
                        <div class="relative">
                          <input id="helperHeight" name="tinggi_badan" type="number" min="140" max="220" value="{{ old('tinggi_badan') }}" placeholder="TB (cm)" class="w-full bg-surface-container-low px-3 py-3.5 pl-9 rounded-2xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none border border-slate-200"/>
                          <span class="material-symbols-outlined absolute left-2.5 top-3.5 text-on-surface-variant text-[18px]">height</span>
                        </div>
                        <div class="relative">
                          <input id="helperWeight" name="berat_badan" type="number" min="40" max="150" value="{{ old('berat_badan') }}" placeholder="BB (kg)" class="w-full bg-surface-container-low px-3 py-3.5 pl-9 rounded-2xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none border border-slate-200"/>
                          <span class="material-symbols-outlined absolute left-2.5 top-3.5 text-on-surface-variant text-[18px]">fitness_center</span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div>
                    <label for="helperLiftingCapacity" class="block font-label-lg text-label-lg text-on-surface mb-2 font-semibold">Kapasitas Angkat Beban Mandiri</label>
                    <div class="relative">
                      <select id="helperLiftingCapacity" name="kapasitas_angkat" class="w-full bg-surface-container-low px-4 py-3.5 pl-11 rounded-2xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner appearance-none cursor-pointer border border-slate-200">
                        <option value="25-35 kg" @selected(old('kapasitas_angkat') === '25-35 kg')>25 - 35 kg (Standar Kardus &amp; Box Sedang)</option>
                        <option value="35-50 kg" @selected(old('kapasitas_angkat', '35-50 kg') === '35-50 kg')>35 - 50 kg (Furnitur Sedang, Mesin Cuci, Meja)</option>
                        <option value=">50 kg" @selected(old('kapasitas_angkat') === '>50 kg')>&gt; 50 kg (Lemari Jati, Kulkas 2 Pintu, Brankas)</option>
                      </select>
                      <span class="material-symbols-outlined absolute left-3.5 top-3.5 text-on-surface-variant text-[20px]">sports_gymnastics</span>
                      <span class="material-symbols-outlined absolute right-3.5 top-3.5 text-on-surface-variant pointer-events-none">expand_more</span>
                    </div>
                  </div>
                </div>

                <!-- Cleaner Specialization & Equipment Group (Cleaner Only) -->
                @php
                  $oldCleanerSkills = old('keahlian_cleaner', old('_token') ? [] : ['Deep Clean Kos & Apartemen', 'Cuci Kasur Hidro-Vakum', 'Kerak Kamar Mandi & Porselen']);
                  $oldPeralatan = old('peralatan', 'Starter Kit Mesin dari SHIFT');
                @endphp
                <div id="cleanerSkillsGroup" class="hidden space-y-4 pt-2 border-t border-slate-100">
                  <span class="block font-label-lg text-label-lg text-on-surface font-bold">Keahlian Spesifik Deep Clean (Pilih yang Dikuasai):</span>
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-start gap-3 p-3.5 rounded-2xl bg-surface-container-high/40 hover:bg-surface-container-high/80 transition-all cursor-pointer border border-slate-200">
                      <input name="keahlian_cleaner[]" @checked(in_array('Deep Clean Kos & Apartemen', (array) $oldCleanerSkills, true)) class="mt-1 rounded text-primary focus:ring-0 w-4 h-4 accent-primary cursor-pointer" type="checkbox" value="Deep Clean Kos & Apartemen"/>
                      <div class="flex flex-col">
                        <span class="font-label-lg text-label-lg text-on-surface font-bold">Deep Clean Kos &amp; Apartemen</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Sanitasi perabot, debu furnitur, kaca balkon, dan area sela lemari.</span>
                      </div>
                    </label>

                    <label class="flex items-start gap-3 p-3.5 rounded-2xl bg-surface-container-high/40 hover:bg-surface-container-high/80 transition-all cursor-pointer border border-slate-200">
                      <input name="keahlian_cleaner[]" @checked(in_array('Cuci Kasur Hidro-Vakum', (array) $oldCleanerSkills, true)) class="mt-1 rounded text-primary focus:ring-0 w-4 h-4 accent-primary cursor-pointer" type="checkbox" value="Cuci Kasur Hidro-Vakum"/>
                      <div class="flex flex-col">
                        <span class="font-label-lg text-label-lg text-on-surface font-bold">Cuci Kasur Hidro-Vakum &amp; Tungau</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Hydro-cleaning matras, sofa kain, gordyn, dan sterilisasi UV-C.</span>
                      </div>
                    </label>

                    <label class="flex items-start gap-3 p-3.5 rounded-2xl bg-surface-container-high/40 hover:bg-surface-container-high/80 transition-all cursor-pointer border border-slate-200">
                      <input name="keahlian_cleaner[]" @checked(in_array('Kerak Kamar Mandi & Porselen', (array) $oldCleanerSkills, true)) class="mt-1 rounded text-primary focus:ring-0 w-4 h-4 accent-primary cursor-pointer" type="checkbox" value="Kerak Kamar Mandi & Porselen"/>
                      <div class="flex flex-col">
                        <span class="font-label-lg text-label-lg text-on-surface font-bold">Kerak Kamar Mandi &amp; Porselen</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Penghilangan lumut membandel, noda kalsium, kloset &amp; shower box.</span>
                      </div>
                    </label>

                    <label class="flex items-start gap-3 p-3.5 rounded-2xl bg-surface-container-low/60 hover:bg-surface-container-high/60 transition-all cursor-pointer border border-slate-200">
                      <input name="keahlian_cleaner[]" @checked(in_array('Pembersihan Pasca Renovasi', (array) $oldCleanerSkills, true)) class="mt-1 rounded text-primary focus:ring-0 w-4 h-4 accent-primary cursor-pointer" type="checkbox" value="Pembersihan Pasca Renovasi"/>
                      <div class="flex flex-col">
                        <span class="font-label-lg text-label-lg text-on-surface font-bold">Pembersihan Pasca Renovasi &amp; Cat</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Pengikisan sisa semen, cipratan cat dinding, dan debu gypsum.</span>
                      </div>
                    </label>
                  </div>
                </div>

                <div id="cleanerEquipmentGroup" class="hidden space-y-3 pt-2">
                  <span class="block font-label-lg text-label-lg text-on-surface font-bold">Ketersediaan Mesin &amp; Peralatan:</span>
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="p-4 rounded-2xl bg-surface-container-high/50 flex items-start gap-3 cursor-pointer hover:bg-surface-container-high transition-all border border-slate-200">
                      <input @checked($oldPeralatan === 'Punya Alat Sendiri') class="mt-1 accent-primary w-4 h-4 cursor-pointer" name="peralatan" type="radio" value="Punya Alat Sendiri"/>
                      <div class="flex flex-col">
                        <span class="font-label-lg text-label-lg text-on-surface font-bold">Punya Alat Sendiri</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Memiliki vakum basah/kering industri, steamer uap, atau polisher mini.</span>
                      </div>
                    </label>
                    <label class="p-4 rounded-2xl bg-primary/10 flex items-start gap-3 cursor-pointer transition-all border border-primary/20">
                      <input @checked($oldPeralatan === 'Starter Kit Mesin dari SHIFT') class="mt-1 accent-primary w-4 h-4 cursor-pointer" name="peralatan" type="radio" value="Starter Kit Mesin dari SHIFT"/>
                      <div class="flex flex-col">
                        <span class="font-label-lg text-label-lg text-primary font-bold">Starter Kit Mesin dari SHIFT</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Memerlukan peminjaman Hydro-vacuum dan paket chemical resmi.</span>
                      </div>
                    </label>
                  </div>
                </div>

                <!-- Catatan Tambahan Pelamar -->
                <div>
                  <label for="catatanPelamar" class="block font-label-lg text-label-lg text-on-surface mb-2 font-semibold">Pengalaman Kerja &amp; Catatan Tambahan (Opsional)</label>
                  <textarea id="catatanPelamar" name="catatan_pelamar" rows="2" class="w-full bg-surface-container-low px-4 py-3 rounded-2xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary border border-slate-200" placeholder="Tuliskan pengalaman kerja logistik, pindahan, atau deep cleaning Anda...">{{ old('catatan_pelamar') }}</textarea>
                </div>

              </div>
            </div>

            <!-- SECTION 2: UNGGAH BERKAS LEGALITAS & FOTO MOBIL (LENGKAP 7+ ITEM) -->
            <div class="bg-surface-container-lowest/80 backdrop-blur-xl rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100">
              <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-100">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-2xl bg-secondary-container flex items-center justify-center text-on-secondary-container font-bold">
                    <span class="material-symbols-outlined text-[22px]">folder_special</span>
                  </div>
                  <div>
                    <h2 class="font-headline-md text-headline-md text-on-surface font-extrabold">Unggah Berkas Legalitas &amp; Foto Mobil</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">KTP wajib gambar (JPG/PNG/WEBP) &amp; dokumen pendukung (JPG/PNG/WEBP/PDF), maks. 2 MB (2048 KB) per berkas.</p>
                  </div>
                </div>
                <span class="hidden sm:inline-flex px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold uppercase">Bagian 02/02</span>
              </div>

              <div class="space-y-6">
                
                <!-- Item 1: KTP Elektronik Asli (Wajib) -->
                <div class="p-5 rounded-2xl bg-surface-container-low/70 flex flex-col gap-3 border {{ $errors->has('dokumen_ktp') ? 'border-red-400 bg-red-50/40' : 'border-slate-200' }}">
                  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-start gap-4">
                      <div class="w-12 h-12 rounded-2xl bg-surface-container-highest flex items-center justify-center text-primary shrink-0 font-bold">
                        <span class="material-symbols-outlined text-[24px]">id_card</span>
                      </div>
                      <div>
                        <div class="flex items-center gap-2">
                          <span id="doc1Label" class="font-headline-sm text-headline-sm text-on-surface font-bold">1. KTP Elektronik Asli</span>
                          <span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-bold">Wajib</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Sisi depan terlihat jelas (JPG, PNG, WEBP maks. 2 MB), NIK tidak blur, tidak terpotong sudutnya.</p>
                        <span id="ktpStatus" class="inline-block font-label-sm text-label-sm text-slate-500 bg-slate-100 px-2 py-0.5 rounded font-bold mt-1">Belum Diunggah</span>
                      </div>
                    </div>
                    <div class="flex items-center gap-2 self-end md:self-center shrink-0">
                      <label class="cursor-pointer px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md font-semibold transition-colors flex items-center gap-1.5 shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">upload_file</span>
                        <span>Pilih KTP</span>
                        <input id="fileKtp" name="dokumen_ktp" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="hidden" onchange="updateUploadBadge(this, 'ktpStatus')"/>
                      </label>
                    </div>
                  </div>
                  @error('dokumen_ktp')
                    <p class="text-red-600 text-xs sm:text-sm font-semibold flex items-center gap-1.5 mt-1">
                      <span class="material-symbols-outlined text-[16px]">error</span>
                      <span>{{ $message }}</span>
                    </p>
                  @enderror
                </div>

                <!-- Item 2: SIM Pengemudi Aktif (Driver Only) -->
                <div id="simUploadBox" class="p-5 rounded-2xl bg-surface-container-low/70 flex flex-col gap-4 border {{ $errors->has('dokumen_pendukung') ? 'border-red-400 bg-red-50/40' : 'border-slate-200' }}">
                  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-start gap-4">
                      <div class="w-12 h-12 rounded-2xl bg-surface-container-highest flex items-center justify-center text-primary shrink-0 font-bold">
                        <span class="material-symbols-outlined text-[24px]">directions_car</span>
                      </div>
                      <div>
                        <div class="flex items-center gap-2">
                          <span id="doc3Label" class="font-headline-sm text-headline-sm text-on-surface font-bold">2. SIM Pengemudi Aktif (SIM A/B1)</span>
                          <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold">Dokumen Pendukung</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Unggah foto fisik atau dokumen PDF (JPG, PNG, WEBP, PDF maks. 2 MB).</p>
                        <span id="simStatus" class="inline-block font-label-sm text-label-sm text-slate-500 bg-slate-100 px-2 py-0.5 rounded font-bold mt-1">Belum Diunggah</span>
                      </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                      <label class="cursor-pointer px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md font-semibold transition-colors flex items-center gap-1.5 shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">upload_file</span>
                        <span>Unggah Foto SIM</span>
                        <input id="fileSim" name="dokumen_pendukung" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="hidden" onchange="updateUploadBadge(this, 'simStatus')"/>
                      </label>
                    </div>
                  </div>
                  @error('dokumen_pendukung')
                    <p class="text-red-600 text-xs sm:text-sm font-semibold flex items-center gap-1.5">
                      <span class="material-symbols-outlined text-[16px]">error</span>
                      <span>{{ $message }}</span>
                    </p>
                  @enderror
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                    <div>
                      <span class="block font-label-sm text-label-sm text-on-surface-variant mb-1 font-semibold uppercase">Nomor Seri SIM</span>
                      <input id="simNumberInput" name="nomor_sim" class="w-full bg-surface-container-lowest px-3 py-2 rounded-xl text-on-surface font-body-sm text-body-sm font-mono border border-slate-200 outline-none" placeholder="Contoh: 9812-1409-00021" type="text" value="{{ old('nomor_sim') }}"/>
                    </div>
                    <div>
                      <span class="block font-label-sm text-label-sm text-on-surface-variant mb-1 font-semibold uppercase">Masa Berlaku SIM</span>
                      <input id="simExpiryInput" name="masa_berlaku_sim" class="w-full bg-surface-container-lowest px-3 py-2 rounded-xl text-on-surface font-body-sm text-body-sm font-mono border border-slate-200 outline-none" type="date" value="{{ old('masa_berlaku_sim') }}"/>
                    </div>
                  </div>
                </div>

                <!-- Item 3: STNK Depan-Belakang Pajak Hidup (Driver Only) -->
                <div id="stnkUploadBox" class="p-5 rounded-2xl bg-surface-container-low/70 flex flex-col gap-4 border border-slate-200">
                  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-start gap-4">
                      <div class="w-12 h-12 rounded-2xl bg-surface-container-highest flex items-center justify-center text-primary shrink-0 font-bold">
                        <span class="material-symbols-outlined text-[24px]">receipt_long</span>
                      </div>
                      <div>
                        <div class="flex items-center gap-2">
                          <span id="doc4Label" class="font-headline-sm text-headline-sm text-on-surface font-bold">3. STNK Depan-Belakang (Pajak Hidup)</span>
                          <span class="px-2 py-0.5 rounded-full bg-surface-container-high text-primary font-label-sm text-label-sm font-bold">Legalitas Armada</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Lembar identitas kendaraan dan lembar ketetapan pajak aktif.</p>
                        <span id="stnkStatus" class="inline-block font-label-sm text-label-sm text-slate-500 bg-slate-100 px-2 py-0.5 rounded font-bold mt-1">Belum Diunggah</span>
                      </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                      <label class="cursor-pointer px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md font-semibold transition-colors flex items-center gap-1.5 shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">upload_file</span>
                        <span>Unggah STNK</span>
                        <input id="fileStnk" name="file_stnk" type="file" accept=".jpg,.jpeg,.png,.webp,.svg,.pdf" class="hidden" onchange="updateUploadBadge(this, 'stnkStatus')"/>
                      </label>
                    </div>
                  </div>
                  <div class="pt-2">
                    <span class="block font-label-sm text-label-sm text-on-surface-variant mb-1 font-semibold uppercase">Masa Berlaku Pajak Tahunan STNK</span>
                    <input id="stnkExpiryInput" name="masa_berlaku_stnk" class="w-full sm:w-1/2 bg-surface-container-lowest px-3 py-2 rounded-xl text-on-surface font-body-sm text-body-sm font-mono border border-slate-200 outline-none" type="date" value="{{ old('masa_berlaku_stnk') }}"/>
                  </div>
                </div>

                <!-- Item 4 & 5: Foto Fisik Mobil (Tampak Depan + Samping/Bak) (Driver Only) -->
                <div id="armadaPhotosGrid" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <!-- Foto Depan -->
                  <div class="p-5 rounded-2xl bg-surface-container-low/70 flex flex-col justify-between border border-slate-200">
                    <div>
                      <div class="flex items-center justify-between mb-2">
                        <span class="font-label-lg text-label-lg text-on-surface font-bold">4. Mobil Tampak Depan</span>
                        <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-bold">Fisik Armada</span>
                      </div>
                      <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Plat nomor dan grill tampak jelas tanpa terpotong.</p>
                      <span id="fotoDepanStatus" class="inline-block font-label-sm text-label-sm text-slate-500 bg-slate-100 px-2 py-0.5 rounded font-bold mb-3">Belum Diunggah</span>
                    </div>
                    <label class="relative w-full h-32 rounded-xl overflow-hidden group bg-surface-container flex items-center justify-center border border-dashed border-slate-300 cursor-pointer hover:border-primary transition-all">
                      <div class="flex flex-col items-center gap-1 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[32px] text-primary">add_a_photo</span>
                        <span class="font-label-sm text-label-sm">Klik Pilih Foto Depan</span>
                      </div>
                      <input id="fileFotoMobilDepan" name="foto_depan" type="file" accept="image/*" class="hidden" onchange="updateUploadBadge(this, 'fotoDepanStatus')"/>
                    </label>
                  </div>

                  <!-- Foto Samping/Bak -->
                  <div class="p-5 rounded-2xl bg-surface-container-low/70 flex flex-col justify-between border border-slate-200">
                    <div>
                      <div class="flex items-center justify-between mb-2">
                        <span class="font-label-lg text-label-lg text-on-surface font-bold">5. Tampak Samping &amp; Bak/Box</span>
                        <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-bold">Fisik Armada</span>
                      </div>
                      <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">Memperlihatkan kondisi volume ruang muatan dan terpal.</p>
                      <span id="fotoSampingStatus" class="inline-block font-label-sm text-label-sm text-slate-500 bg-slate-100 px-2 py-0.5 rounded font-bold mb-3">Belum Diunggah</span>
                    </div>
                    <label class="relative w-full h-32 rounded-xl overflow-hidden group bg-surface-container flex items-center justify-center border border-dashed border-slate-300 cursor-pointer hover:border-primary transition-all">
                      <div class="flex flex-col items-center gap-1 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[32px] text-primary">add_a_photo</span>
                        <span class="font-label-sm text-label-sm">Klik Pilih Foto Samping</span>
                      </div>
                      <input id="fileFotoMobilSamping" name="foto_samping" type="file" accept="image/*" class="hidden" onchange="updateUploadBadge(this, 'fotoSampingStatus')"/>
                    </label>
                  </div>
                </div>

                <!-- Item 6: SKCK Kepolisian Aktif -->
                <div class="p-5 rounded-2xl bg-surface-container-low/70 flex flex-col md:flex-row md:items-center justify-between gap-4 border border-slate-200">
                  <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-surface-container-highest flex items-center justify-center text-primary shrink-0 font-bold">
                      <span class="material-symbols-outlined text-[24px]">policy</span>
                    </div>
                    <div>
                      <div class="flex items-center gap-2">
                        <span class="font-headline-sm text-headline-sm text-on-surface font-bold">SKCK Kepolisian Aktif</span>
                        <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold">Pendukung</span>
                      </div>
                      <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Masa berlaku aktif minimal 1 bulan ke depan demi keamanan barang pelanggan SHIFT.</p>
                      <span id="skckStatus" class="inline-block font-label-sm text-label-sm text-slate-500 bg-slate-100 px-2 py-0.5 rounded font-bold mt-1">Belum Diunggah</span>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 shrink-0">
                    <label class="cursor-pointer px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md font-semibold transition-colors flex items-center gap-1.5 shadow-sm">
                      <span class="material-symbols-outlined text-[18px]">upload_file</span>
                      <span>Unggah SKCK</span>
                      <input id="fileSkck" name="file_skck" type="file" accept=".jpg,.jpeg,.png,.webp,.svg,.pdf" class="hidden" onchange="updateUploadBadge(this, 'skckStatus')"/>
                    </label>
                  </div>
                </div>

                <!-- Helper Specific Uploads Group (Surat Sehat, Pas Foto, CV, Sertifikat K3) -->
                <div id="helperUploadsGroup" class="hidden space-y-4">
                  
                  <!-- Surat Sehat -->
                  <div class="p-5 rounded-2xl bg-surface-container-low/70 flex flex-col md:flex-row md:items-center justify-between gap-4 border border-slate-200">
                    <div class="flex items-start gap-4">
                      <div class="w-12 h-12 rounded-2xl bg-surface-container-highest flex items-center justify-center text-primary shrink-0 font-bold">
                        <span class="material-symbols-outlined text-[24px]">health_and_safety</span>
                      </div>
                      <div>
                        <div class="flex items-center gap-2">
                          <span class="font-headline-sm text-headline-sm text-on-surface font-bold">Surat Keterangan Sehat Jasmani</span>
                          <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-bold">Disarankan</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Surat dokter/klinik menyatakan fisik prima untuk operasional lapangan.</p>
                        <span id="sehatStatus" class="inline-block font-label-sm text-label-sm text-slate-500 bg-slate-100 px-2 py-0.5 rounded font-bold mt-1">Belum Diunggah</span>
                      </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                      <label class="cursor-pointer px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md font-semibold transition-colors flex items-center gap-1.5 shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">upload_file</span>
                        <span>Unggah Surat Sehat</span>
                        <input id="sehat-input" name="file_sehat" type="file" accept=".jpg,.jpeg,.png,.webp,.svg,.pdf" class="hidden" onchange="updateUploadBadge(this, 'sehatStatus')"/>
                      </label>
                    </div>
                  </div>

                  <!-- Pas Foto Formal -->
                  <div class="p-5 rounded-2xl bg-surface-container-low/70 flex flex-col md:flex-row md:items-center justify-between gap-4 border border-slate-200">
                    <div class="flex items-start gap-4">
                      <div class="w-12 h-12 rounded-2xl bg-surface-container-highest flex items-center justify-center text-primary shrink-0 font-bold">
                        <span class="material-symbols-outlined text-[24px]">account_box</span>
                      </div>
                      <div>
                        <div class="flex items-center gap-2">
                          <span class="font-headline-sm text-headline-sm text-on-surface font-bold">Pas Foto Formal Wajah</span>
                          <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold">Identitas Profil</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Latar belakang polos, pakaian rapi/berkerah, tanpa kacamata hitam.</p>
                        <span id="fotoStatus" class="inline-block font-label-sm text-label-sm text-slate-500 bg-slate-100 px-2 py-0.5 rounded font-bold mt-1">Belum Diunggah</span>
                      </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                      <label class="cursor-pointer px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md font-semibold transition-colors flex items-center gap-1.5 shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">upload_file</span>
                        <span>Unggah Pas Foto</span>
                        <input id="foto-input" name="file_foto_diri" type="file" accept="image/*" class="hidden" onchange="updateUploadBadge(this, 'fotoStatus')"/>
                      </label>
                    </div>
                  </div>

                  <!-- CV / Catatan Pengalaman -->
                  <div class="p-5 rounded-2xl bg-surface-container-low/70 flex flex-col md:flex-row md:items-center justify-between gap-4 border border-slate-200">
                    <div class="flex items-start gap-4">
                      <div class="w-12 h-12 rounded-2xl bg-surface-container-highest flex items-center justify-center text-primary shrink-0 font-bold">
                        <span class="material-symbols-outlined text-[24px]">description</span>
                      </div>
                      <div>
                        <div class="flex items-center gap-2">
                          <span class="font-headline-sm text-headline-sm text-on-surface font-bold">CV / Portofolio Pengalaman</span>
                          <span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-bold">Opsional</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Riwayat pekerjaan bongkar muat rumah, gudang logistik, atau housekeeping.</p>
                        <span id="cvStatus" class="inline-block font-label-sm text-label-sm text-slate-500 bg-slate-100 px-2 py-0.5 rounded font-bold mt-1">Opsional / Belum Diunggah</span>
                      </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                      <label class="cursor-pointer px-5 py-2.5 rounded-full bg-surface-container-high text-primary hover:bg-surface-variant font-label-md text-label-md font-semibold transition-colors flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">upload_file</span>
                        <span>Unggah CV</span>
                        <input id="cv-input" name="file_cv" type="file" accept=".pdf,.doc,.docx,image/*" class="hidden" onchange="updateUploadBadge(this, 'cvStatus')"/>
                      </label>
                    </div>
                  </div>

                  <!-- Sertifikat K3 / Ergonomic Lifting -->
                  <div class="p-5 rounded-2xl bg-surface-container-low/70 flex flex-col md:flex-row md:items-center justify-between gap-4 border border-slate-200">
                    <div class="flex items-start gap-4">
                      <div class="w-12 h-12 rounded-2xl bg-surface-container-highest flex items-center justify-center text-primary shrink-0 font-bold">
                        <span class="material-symbols-outlined text-[24px]">workspace_premium</span>
                      </div>
                      <div>
                        <div class="flex items-center gap-2">
                          <span class="font-headline-sm text-headline-sm text-on-surface font-bold">Sertifikat K3 / Pelatihan Keahlian</span>
                          <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-bold">Opsional / Prioritas Job</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Pelatihan angkat-angkut manual, handling barang pecah belah, atau BNSP.</p>
                        <span id="certStatus" class="inline-block font-label-sm text-label-sm text-slate-500 bg-slate-100 px-2 py-0.5 rounded font-bold mt-1">Opsional / Belum Diunggah</span>
                      </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                      <label class="cursor-pointer px-5 py-2.5 rounded-full bg-surface-container-high text-primary hover:bg-surface-variant font-label-md text-label-md font-semibold transition-colors flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">upload_file</span>
                        <span>Unggah Sertifikat</span>
                        <input id="cert-input" name="file_sertifikat" type="file" accept="image/*,.pdf" class="hidden" onchange="updateUploadBadge(this, 'certStatus')"/>
                      </label>
                    </div>
                  </div>

                </div>

                <!-- Item 7: Uji KIR Kendaraan (Opsional / Khusus Truk CDE - Driver Only) -->
                <div id="kirUploadBox" class="p-5 rounded-2xl bg-surface-container-low/70 flex flex-col md:flex-row md:items-center justify-between gap-4 border border-slate-200">
                  <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-surface-container-highest flex items-center justify-center text-on-surface-variant shrink-0 font-bold">
                      <span class="material-symbols-outlined text-[24px]">fact_check</span>
                    </div>
                    <div>
                      <div class="flex items-center gap-2">
                        <span class="font-headline-sm text-headline-sm text-on-surface font-bold">7. Buku / Kartu Uji KIR Kendaraan</span>
                        <span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm font-bold">Opsional / Truk Box</span>
                      </div>
                      <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Khusus armada Truk Engkel CDE dan kendaraan berplat kuning/box besar.</p>
                      <span id="kirStatus" class="inline-block font-label-sm text-label-sm text-slate-500 bg-slate-100 px-2 py-0.5 rounded font-bold mt-1">Opsional / Belum Diunggah</span>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 shrink-0">
                    <label class="cursor-pointer px-5 py-2.5 rounded-full bg-surface-container-high text-primary hover:bg-surface-variant font-label-md text-label-md font-semibold transition-colors flex items-center gap-1.5">
                      <span class="material-symbols-outlined text-[18px]">upload_file</span>
                      <span>Unggah Bukti KIR</span>
                      <input id="fileKir" name="file_kir" type="file" accept="image/*,.pdf" class="hidden" onchange="updateUploadBadge(this, 'kirStatus')"/>
                    </label>
                  </div>
                </div>

                <!-- Pakta Integritas & Keselamatan Checkbox -->
                <div class="mt-8 pt-6 border-t border-slate-100">
                  <label class="flex items-start gap-3 cursor-pointer group">
                    <input id="agreementCheckbox" checked required class="mt-1 accent-primary w-5 h-5 rounded cursor-pointer" type="checkbox"/>
                    <span class="font-body-sm text-body-sm text-on-surface">
                      Saya menyatakan bahwa seluruh data diri, fisik, dan legalitas yang saya unggah adalah sah, asli, serta berkomitmen mematuhi <strong>Standar Ergonomis Tandem Lifting</strong>, menjaga keutuhan barang pelanggan, dan mematuhi SOP Kemitraan SHIFT tanpa kompromi.
                    </span>
                  </label>

                  <!-- CTA Submit Button -->
                  <div class="mt-6 flex flex-col sm:flex-row items-center gap-4">
                    <button id="btnSubmitDriverForm" type="submit" class="w-full sm:w-auto px-8 py-4 rounded-full bg-gradient-to-r from-secondary-container to-secondary-fixed text-on-secondary-container font-headline-sm text-headline-sm font-extrabold shadow-md hover:shadow-lg hover:scale-[1.01] active:scale-[0.99] transition-all flex items-center justify-center gap-3 cursor-pointer">
                      <span>Kirimkan Berkas Mitra &amp; Mulai Verifikasi</span>
                      <span class="material-symbols-outlined text-[22px]">arrow_forward</span>
                    </button>
                    <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
                      <span class="material-symbols-outlined text-primary text-[18px]">shield</span>
                      <span>Data &amp; dokumen terenkripsi aman di server SHIFT</span>
                    </div>
                  </div>
                </div>

              </div>
            </div>

          </form>

          <!-- RIGHT COLUMN: SIDEBAR PERKS & GUIDANCE (4 Cols) -->
          <div class="lg:col-span-4 flex flex-col gap-6">
            
            <!-- Card 1: Potensi Penghasilan Driver -->
            <div class="bg-gradient-to-br from-primary via-primary-container to-on-primary-fixed-variant text-on-primary rounded-3xl p-6 shadow-md relative overflow-hidden">
              <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
              <div class="flex items-center justify-between mb-4">
                <span class="px-3 py-1 rounded-full bg-white/20 backdrop-blur-md font-label-sm text-label-sm font-bold uppercase tracking-wider text-white">Estimasi Penghasilan</span>
                <span class="material-symbols-outlined text-secondary-fixed text-[24px]">payments</span>
              </div>
              <p class="font-label-md text-label-md text-primary-fixed uppercase tracking-wider font-semibold">Potensi Penghasilan Mitra</p>
              <p class="font-headline-xl text-headline-xl text-white font-extrabold tracking-tight mt-1">Rp 7,5 - 12 Jt</p>
              <p class="font-body-sm text-body-sm text-primary-fixed mt-1">per bulan • Ritase harian + bonus jam sibuk weekend</p>
              <div class="mt-6 pt-5 bg-white/10 rounded-2xl p-4 space-y-2">
                <div class="flex justify-between items-center text-body-sm">
                  <span class="text-white/80">Skema Pencairan:</span>
                  <span class="font-semibold text-white">Harian (Instant H+0)</span>
                </div>
                <div class="flex justify-between items-center text-body-sm">
                  <span class="text-white/80">Insentif Khusus:</span>
                  <span class="font-semibold text-secondary-fixed">Bonus Akhir Bulan s.d Rp 1,5 Jt</span>
                </div>
              </div>
            </div>

            <!-- Card 2: Standar Keamanan & Perlengkapan Armada -->
            <div class="bg-surface-container-lowest/80 backdrop-blur-xl rounded-3xl p-6 shadow-sm border border-slate-100">
              <div class="flex items-center gap-3 mb-4">
                <div class="w-9 h-9 rounded-xl bg-primary-fixed flex items-center justify-center text-primary font-bold">
                  <span class="material-symbols-outlined text-[20px]">handyman</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface font-extrabold">Standar Alat Wajib Mitra</h3>
              </div>
              <p class="font-body-sm text-body-sm text-on-surface-variant mb-4">
                Armada wajib membawa perlengkapan ini saat uji fisik kendaraan di kantor cabang:
              </p>
              <ul class="space-y-3 font-body-sm text-body-sm text-on-surface">
                <li class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-primary text-[18px] mt-0.5">check_circle</span>
                  <span><strong>Tali Ratchet Tie-Down</strong> min. 2 set pengikat kargo kuat.</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-primary text-[18px] mt-0.5">check_circle</span>
                  <span><strong>Terpal Tebal Anti-Air</strong> (khusus bak terbuka, bebas lubang).</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-primary text-[18px] mt-0.5">check_circle</span>
                  <span><strong>Selimut / Foam Pelindung</strong> furniture dari gesekan jalanan.</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="material-symbols-outlined text-primary text-[18px] mt-0.5">check_circle</span>
                  <span><strong>Troli Dorong Lipat</strong> untuk efisiensi bongkar muat.</span>
                </li>
              </ul>
            </div>

            <!-- Card 3: Verifikasi Cepat & Tim Onboarding -->
            <div class="bg-surface-container-high/60 backdrop-blur-xl rounded-3xl p-6 shadow-sm border border-slate-100">
              <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-xl bg-secondary-container flex items-center justify-center text-on-secondary-container font-bold">
                  <span class="material-symbols-outlined text-[20px]">bolt</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface font-extrabold">Verifikasi Cepat 1x24 Jam</h3>
              </div>
              <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Tim Admin Command Center SHIFT akan langsung memeriksa dokumen KTP dan berkas pendukung Anda. Jika seluruh berkas jelas, verifikasi selesai dalam maksimal 1x24 jam kerja.
              </p>
            </div>

            <!-- Card 4: Tombol Bantuan WhatsApp 24/7 -->
            <div class="p-6 rounded-3xl bg-surface-container-lowest/80 backdrop-blur-xl shadow-sm text-center border border-slate-100">
              <p class="font-headline-sm text-headline-sm text-on-surface font-extrabold">Butuh Bantuan Unggah?</p>
              <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 mb-5">Tim HRD &amp; Support Mitra kami siap memandu proses legalitas kendaraan Anda.</p>
              <a class="inline-flex w-full items-center justify-center gap-2.5 px-6 py-3.5 rounded-full bg-surface-container text-primary hover:bg-primary-fixed hover:text-on-primary-fixed font-label-lg text-label-lg font-bold transition-all shadow-sm" href="https://wa.me/628111223344" rel="noopener noreferrer" target="_blank">
                <span class="material-symbols-outlined text-[20px]">call</span>
                <span>WhatsApp Mitra: 0811-122-3344</span>
              </a>
            </div>

          </div>

        </div>

      </div>

      <!-- ========================================================================= -->
      <!-- CONDITION B: PORTAL PELACAKAN STATUS PENGAJUAN & VERIFIKASI MITRA         -->
      <!-- ========================================================================= -->
      <div id="mitraApprovalGateBox" class="hidden flex-col w-full gap-8">
        @php
          $latestApp = \App\Models\MitraApplication::latest()->first();
        @endphp
        <div class="w-full rounded-2xl bg-surface-container-lowest/80 backdrop-blur-xl p-6 lg:p-8 shadow-xl shadow-primary/5 border border-slate-100">
          <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div class="flex flex-col gap-1">
              <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary/10 text-primary font-label-md text-label-md font-bold">
                  <span class="material-symbols-outlined text-[14px]">track_changes</span>
                  <span>Portal Pelacakan Real-time</span>
                </span>
              </div>
              <h1 class="font-headline-lg text-headline-lg text-on-surface font-extrabold">Status Pengajuan &amp; Verifikasi Mitra</h1>
              <p class="font-body-md text-body-md text-on-surface-variant">Lacak proses inspeksi berkas KTP/SIM, kurasi wawancara daring, dan jadwal pembagian starter-kit operasional.</p>
            </div>

            <button type="button" onclick="showMitraStep('step2')" class="px-5 py-2.5 rounded-full bg-primary text-on-primary font-bold text-xs flex items-center gap-2 cursor-pointer">
              <span class="material-symbols-outlined text-[18px]">edit_document</span>
              <span>Kembali ke Formulir Pendaftaran</span>
            </button>
          </div>
        </div>

        @if ($latestApp)
        <div class="rounded-2xl bg-surface-container-lowest/90 backdrop-blur-xl p-6 lg:p-8 shadow-xl border border-slate-100 flex flex-col gap-6">
          <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-slate-100">
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 rounded-2xl bg-primary-fixed flex items-center justify-center text-primary font-headline-md text-headline-md font-extrabold">
                {{ strtoupper(substr($latestApp->nama_lengkap, 0, 2)) }}
              </div>
              <div>
                <div class="flex items-center gap-2 flex-wrap">
                  <span class="font-headline-md text-headline-md text-on-surface font-extrabold">{{ $latestApp->nama_lengkap }}</span>
                  <span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-primary font-label-sm text-label-sm font-bold">#REG-SHIFT-{{ sprintf('%04d', $latestApp->id) }}</span>
                </div>
                <p class="text-xs text-on-surface-variant mt-1">{{ $latestApp->bidang_keahlian }} • Armada: {{ $latestApp->armada ?: 'Tidak Ada' }} • {{ $latestApp->domisili }}</p>
              </div>
            </div>

            <div>
              @if ($latestApp->status === 'disetujui')
                <span class="px-4 py-1.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-xs uppercase">Disetujui (Mitra Aktif)</span>
              @elseif ($latestApp->status === 'ditolak')
                <span class="px-4 py-1.5 rounded-full bg-error-container text-on-error-container font-extrabold text-xs uppercase">Ditolak</span>
              @else
                <span class="px-4 py-1.5 rounded-full bg-secondary-container text-on-secondary-container font-extrabold text-xs uppercase">Sedang Ditinjau Admin (Pending)</span>
              @endif
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-xs">
            <div class="p-4 rounded-2xl bg-surface-container-low border border-slate-200">
              <span class="font-extrabold text-primary block">1. Pengisian Biodata</span>
              <span class="text-emerald-700 font-bold mt-1 block">✓ Tercatat Lengkap</span>
            </div>
            <div class="p-4 rounded-2xl bg-surface-container-low border border-slate-200">
              <span class="font-extrabold text-primary block">2. Unggah Dokumen KTP</span>
              <span class="text-emerald-700 font-bold mt-1 block">✓ File Tersimpan</span>
            </div>
            <div class="p-4 rounded-2xl bg-surface-container-low border border-slate-200">
              <span class="font-extrabold text-primary block">3. Verifikasi Admin SHIFT</span>
              <span class="font-bold mt-1 block {{ $latestApp->status === 'disetujui' ? 'text-emerald-700' : 'text-secondary' }}">
                {{ $latestApp->status === 'disetujui' ? '✓ Lulus Verifikasi' : '⏳ Menunggu Cek Admin' }}
              </span>
            </div>
            <div class="p-4 rounded-2xl bg-surface-container-low border border-slate-200">
              <span class="font-extrabold text-primary block">4. Aktivasi Mitra Lapangan</span>
              <span class="font-bold mt-1 block {{ $latestApp->status === 'disetujui' ? 'text-emerald-700' : 'text-slate-400' }}">
                {{ $latestApp->status === 'disetujui' ? '✓ Siap Bertugas' : 'Menunggu Persetujuan' }}
              </span>
            </div>
          </div>
        </div>
        @endif
      </div>

    </section>

  </main>

  <!-- Footer -->
  <footer class="w-full bg-surface-container-low/70 mt-auto border-t border-slate-200">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 font-body-sm text-body-sm text-on-surface-variant">
      <div class="flex items-center gap-space-xs">
        <span class="material-symbols-outlined text-primary text-[16px]">lock</span>
        <span>Sesi Portal Aman • © {{ date('Y') }} SHIFT Indonesia. Siap Hadir, Instan, Fleksibel, Tuntas.</span>
      </div>
      <div class="flex items-center gap-space-lg font-label-md text-label-md">
        <a class="text-on-surface-variant hover:text-on-surface transition-colors" href="{{ url('/') }}">Beranda Pelanggan</a>
        <a class="text-on-surface-variant hover:text-on-surface transition-colors" href="{{ route('login') }}">Sign In</a>
        <a class="text-on-surface-variant hover:text-on-surface transition-colors" href="{{ asset('history.html') }}">Pusat Bantuan</a>
      </div>
    </div>
  </footer>

  <!-- Interactive Script for Role Tabs, Armada Cards, Ownership & Upload Status -->
  <script>
    function showMitraStep(step) {
      const sec1 = document.getElementById('mitraSpecializationSection');
      const sec2 = document.getElementById('mitraFormWrapper');
      const secStatus = document.getElementById('mitraApprovalGateBox');

      const btn1 = document.getElementById('navBtnStep1');
      const btn2 = document.getElementById('navBtnStep2');
      const btnSt = document.getElementById('navBtnStatus');

      [btn1, btn2, btnSt].forEach(b => {
        if (b) b.className = 'px-space-md py-1.5 rounded-full font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors cursor-pointer';
      });

      if (step === 'step1') {
        sec1.classList.remove('hidden');
        sec1.classList.add('flex');
        sec2.classList.add('hidden');
        secStatus.classList.add('hidden');
        if (btn1) btn1.className = 'px-space-md py-1.5 transition-colors bg-surface-container-high text-on-surface font-semibold rounded-full cursor-pointer';
      } else if (step === 'status') {
        sec1.classList.add('hidden');
        sec2.classList.add('hidden');
        secStatus.classList.remove('hidden');
        secStatus.classList.add('flex');
        if (btnSt) btnSt.className = 'px-space-md py-1.5 transition-colors bg-surface-container-high text-on-surface font-semibold rounded-full cursor-pointer';
      } else {
        sec1.classList.add('hidden');
        sec2.classList.remove('hidden');
        secStatus.classList.add('hidden');
        if (btn2) btn2.className = 'px-space-md py-1.5 transition-colors bg-surface-container-high text-on-surface font-semibold rounded-full cursor-pointer';
      }
    }

    function selectRole(roleKey) {
      const infoMap = {
        driver: {
          title: 'Mitra Driver Logistik',
          desc: 'Langkah selanjutnya: unggah foto KTP, SIM, STNK, serta verifikasi kelayakan kendaraan operasional Anda.'
        },
        helper: {
          title: 'Mitra Helper Angkut',
          desc: 'Langkah selanjutnya: unggah data KTP, riwayat pengalaman fisik/logistik, dan SKCK kepolisian.'
        },
        cleaner: {
          title: 'Spesialis Deep Clean & Sanitasi',
          desc: 'Langkah selanjutnya: isi keahlian sanitasi ruangan, KTP, dan ketersediaan peralatan pembersihan.'
        }
      };
      const info = infoMap[roleKey] || infoMap.driver;
      document.getElementById('summary-title').textContent = info.title;
      document.getElementById('summary-desc').textContent = info.desc;
      switchRoleTabInForm(roleKey);
    }

    function switchRoleTabInForm(roleKey) {
      const tabDriver = document.getElementById('tabCapsuleDriver');
      const tabHelper = document.getElementById('tabCapsuleHelper');
      const tabCleaner = document.getElementById('tabCapsuleCleaner');

      const activeClass = 'px-5 py-2 rounded-full bg-primary text-on-primary font-label-lg text-label-lg shadow-sm flex items-center gap-2 transition-all cursor-pointer';
      const inactiveClass = 'px-5 py-2 rounded-full text-on-surface-variant hover:text-on-surface font-label-lg text-label-lg flex items-center gap-2 transition-colors cursor-pointer';

      if (tabDriver) tabDriver.className = (roleKey === 'driver') ? activeClass : inactiveClass;
      if (tabHelper) tabHelper.className = (roleKey === 'helper') ? activeClass : inactiveClass;
      if (tabCleaner) tabCleaner.className = (roleKey === 'cleaner') ? activeClass : inactiveClass;

      const bidangInput = document.getElementById('bidangKeahlianInput');
      const subRoleInput = document.getElementById('subRoleInput');
      const formStepTitle = document.getElementById('formStepTitle');
      const bannerTitle = document.getElementById('bannerTitle');
      const bannerDesc = document.getElementById('bannerDesc');

      const simTypeGroup = document.getElementById('simTypeGroup');
      const armadaSelectorGroup = document.getElementById('armadaSelectorGroup');
      const armadaSpecGroup = document.getElementById('armadaSpecGroup');
      const helperPhysicalGroup = document.getElementById('helperPhysicalGroup');
      const cleanerSkillsGroup = document.getElementById('cleanerSkillsGroup');
      const cleanerEquipmentGroup = document.getElementById('cleanerEquipmentGroup');

      const simUploadBox = document.getElementById('simUploadBox');
      const stnkUploadBox = document.getElementById('stnkUploadBox');
      const armadaPhotosGrid = document.getElementById('armadaPhotosGrid');
      const helperUploadsGroup = document.getElementById('helperUploadsGroup');
      const kirUploadBox = document.getElementById('kirUploadBox');

      if (subRoleInput) subRoleInput.value = roleKey;

      if (roleKey === 'driver') {
        if (bidangInput) bidangInput.value = 'Kru Pindahan';
        if (formStepTitle) formStepTitle.textContent = 'Formulir & Dokumen Khusus Driver Logistik';
        if (bannerTitle) bannerTitle.textContent = 'Persyaratan Spesifik Driver Logistik';
        if (bannerDesc) bannerDesc.textContent = 'Khusus Mitra Driver: Wajib memiliki KTP Elektronik, SIM A/B1 aktif, STNK aktif, serta kesiapan armada Pick-up, Blind Van, atau Truk Engkel CDE.';
        simTypeGroup?.classList.remove('hidden');
        armadaSelectorGroup?.classList.remove('hidden');
        armadaSpecGroup?.classList.remove('hidden');
        helperPhysicalGroup?.classList.add('hidden');
        cleanerSkillsGroup?.classList.add('hidden');
        cleanerEquipmentGroup?.classList.add('hidden');
        simUploadBox?.classList.remove('hidden');
        stnkUploadBox?.classList.remove('hidden');
        armadaPhotosGrid?.classList.remove('hidden');
        helperUploadsGroup?.classList.add('hidden');
        kirUploadBox?.classList.remove('hidden');
      } else if (roleKey === 'helper') {
        if (bidangInput) bidangInput.value = 'Kru Pindahan';
        if (formStepTitle) formStepTitle.textContent = 'Formulir & Dokumen Khusus Mitra Helper Angkut';
        if (bannerTitle) bannerTitle.textContent = 'Persyaratan Spesifik Helper Angkut';
        if (bannerDesc) bannerDesc.textContent = 'Khusus Mitra Helper: Mengutamakan ketahanan fisik prima, keterampilan bongkar-pasang perabot, dan teknik packing aman tanpa harus memiliki kendaraan armada.';
        simTypeGroup?.classList.add('hidden');
        armadaSelectorGroup?.classList.add('hidden');
        armadaSpecGroup?.classList.add('hidden');
        helperPhysicalGroup?.classList.remove('hidden');
        cleanerSkillsGroup?.classList.add('hidden');
        cleanerEquipmentGroup?.classList.add('hidden');
        simUploadBox?.classList.add('hidden');
        stnkUploadBox?.classList.add('hidden');
        armadaPhotosGrid?.classList.add('hidden');
        helperUploadsGroup?.classList.remove('hidden');
        kirUploadBox?.classList.add('hidden');
      } else if (roleKey === 'cleaner') {
        if (bidangInput) bidangInput.value = 'Cleaner / Bersih-Bersih';
        if (formStepTitle) formStepTitle.textContent = 'Formulir & Dokumen Spesialis Deep Clean & Sanitasi';
        if (bannerTitle) bannerTitle.textContent = 'Persyaratan Spesifik Teknisi Deep Clean';
        if (bannerDesc) bannerDesc.textContent = 'Khusus Spesialis Deep Clean: Menguasai prosedur sanitasi ruangan, penggunaan hydro-vacuum tungau, atau pembersihan kerak kamar mandi sesuai standar SHIFT.';
        simTypeGroup?.classList.add('hidden');
        armadaSelectorGroup?.classList.add('hidden');
        armadaSpecGroup?.classList.add('hidden');
        helperPhysicalGroup?.classList.remove('hidden');
        cleanerSkillsGroup?.classList.remove('hidden');
        cleanerEquipmentGroup?.classList.remove('hidden');
        simUploadBox?.classList.add('hidden');
        stnkUploadBox?.classList.add('hidden');
        armadaPhotosGrid?.classList.add('hidden');
        helperUploadsGroup?.classList.remove('hidden');
        kirUploadBox?.classList.add('hidden');
      }
    }

    // Ownership Buttons
    document.querySelectorAll('.ownership-btn').forEach(button => {
      button.addEventListener('click', () => {
        document.querySelectorAll('.ownership-btn').forEach(btn => {
          btn.classList.remove('bg-primary', 'text-on-primary', 'shadow-sm');
          btn.classList.add('bg-surface-container-low', 'text-on-surface-variant');
        });
        button.classList.add('bg-primary', 'text-on-primary', 'shadow-sm');
        button.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
        const val = button.getAttribute('data-val') || button.textContent.trim();
        document.getElementById('kepemilikanInput').value = val;
      });
    });

    // Highlight selected armada card
    document.querySelectorAll('input[name="armada"]').forEach(radio => {
      radio.addEventListener('change', (e) => {
        document.querySelectorAll('.armada-card').forEach(card => {
          card.classList.remove('bg-primary-fixed/30', 'shadow-sm', 'border-primary/20');
          card.classList.add('bg-surface-container-low', 'border-slate-200');
        });
        const selectedParent = e.target.closest('.armada-card');
        if (selectedParent) {
          selectedParent.classList.add('bg-primary-fixed/30', 'shadow-sm', 'border-primary/20');
          selectedParent.classList.remove('bg-surface-container-low', 'border-slate-200');
        }
      });
    });

    // Update Upload Badge Status when file is selected
    function updateUploadBadge(input, badgeId) {
      const badge = document.getElementById(badgeId);
      if (!badge || !input.files || !input.files[0]) return;
      const file = input.files[0];
      const sizeKb = Math.round(file.size / 1024);
      badge.textContent = '✓ Siap Diunggah: ' + file.name + ' (' + sizeKb + ' KB)';
      badge.className = 'inline-block font-label-sm text-label-sm text-emerald-800 bg-emerald-100 px-2.5 py-0.5 rounded-full font-bold mt-1';
    }

    // Pulihkan tab spesialisasi & status kepemilikan dari nilai old() setelah redirect validasi
    document.addEventListener('DOMContentLoaded', () => {
      const savedSubRole = document.getElementById('subRoleInput')?.value;
      if (savedSubRole && savedSubRole !== 'driver') {
        switchRoleTabInForm(savedSubRole);
      }

      const savedOwnership = document.getElementById('kepemilikanInput')?.value;
      if (savedOwnership) {
        document.querySelectorAll('.ownership-btn').forEach(btn => {
          const val = btn.getAttribute('data-val') || btn.textContent.trim();
          if (val === savedOwnership) {
            btn.classList.add('bg-primary', 'text-on-primary', 'shadow-sm');
            btn.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
          } else {
            btn.classList.remove('bg-primary', 'text-on-primary', 'shadow-sm');
            btn.classList.add('bg-surface-container-low', 'text-on-surface-variant');
          }
        });
      }
    });
  </script>
</body>
</html>
