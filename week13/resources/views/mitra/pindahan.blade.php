{{-- // WEEK 13 - SPLIT MITRA PORTAL: Portal Khusus Mitra Pindahan (Moving / Angkat Barang) --}}
@php
    $mitraName = $mitra['name'] ?? 'Mitra Pindahan';
    $initial   = strtoupper(substr(trim($mitraName), 0, 1));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  <title>Portal Mitra Pindahan | SHIFT</title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#006194',
            'primary-container': '#007bb9',
            'primary-fixed': '#cde5ff',
            secondary: '#745b00',
            'secondary-container': '#fed01b',
            'on-secondary-container': '#231b00',
            background: '#faf8ff',
            'surface-low': '#f2f3ff',
            'surface-container': '#eaedff',
            'on-surface': '#131b2e'
          },
          fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] }
        }
      }
    };
  </script>
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    .material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 500; vertical-align: middle; }
    .soft-shadow { box-shadow: 0 8px 28px rgba(0, 97, 148, 0.08); }
    .spin { animation: spin 0.8s linear infinite; } @keyframes spin { to { transform: rotate(360deg); } }
  </style>
</head>
<body class="bg-background text-on-surface min-h-screen pb-24">

  <!-- Header -->
  <header class="bg-white/90 backdrop-blur sticky top-0 z-30 border-b border-surface-container">
    <div class="max-w-xl mx-auto px-4 py-3 flex items-center justify-between gap-2">
      <a href="{{ route('shift.home') }}" class="flex items-center gap-2">
        <span class="w-9 h-9 rounded-2xl bg-primary text-white flex items-center justify-center shadow-sm">
          <span class="material-symbols-outlined text-[20px]">local_shipping</span>
        </span>
        <div class="leading-tight">
          <span class="text-base font-extrabold text-primary tracking-tight block">SHIFT</span>
          <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Mitra Pindahan</span>
        </div>
      </a>
      <a href="{{ route('profile') }}" class="flex items-center gap-2 bg-surface-low hover:bg-primary-fixed/60 rounded-full pl-1 pr-3 py-1 transition-colors">
        <span class="w-8 h-8 rounded-full bg-primary text-white text-sm font-extrabold flex items-center justify-center">{{ $initial }}</span>
        <span class="text-xs font-bold truncate max-w-[120px]">{{ $mitraName }}</span>
      </a>
    </div>
  </header>

  <main class="max-w-xl mx-auto px-4 pt-5 space-y-5">

    @if (!empty($isAdmin))
      <!-- Switcher pratinjau khusus Admin -->
      <div class="p-1.5 rounded-full bg-surface-container flex items-center gap-1 text-xs font-extrabold">
        <span class="flex-1 text-center py-2 rounded-full bg-primary text-white shadow-sm">Portal Pindahan</span>
        <a href="{{ route('mitra.bersih') }}" class="flex-1 text-center py-2 rounded-full text-slate-600 hover:text-primary transition-colors">Portal Bersih-Bersih</a>
      </div>
    @endif

    <div class="flex items-start justify-between gap-3">
      <div>
        <span class="inline-flex items-center gap-1 text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full bg-primary-fixed text-primary">
          <span class="material-symbols-outlined text-[14px]">local_shipping</span>
          Divisi Pindahan &amp; Angkut
        </span>
        <h1 class="text-2xl font-extrabold mt-2">Halo, {{ $mitraName }}</h1>
        <p class="text-xs text-slate-500 mt-0.5">
          {{ $armada ? "Armada terdaftar: {$armada}" : 'Siap membantu pindahan barang dengan aman' }}
        </p>
      </div>
    </div>

    <!-- Flash / Toast -->
    @if (session('success'))
      <div class="rounded-2xl px-4 py-3 text-sm font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">{{ session('success') }}</div>
    @endif
    @if (session('info'))
      <div class="rounded-2xl px-4 py-3 text-sm font-bold bg-sky-50 text-sky-800 border border-sky-200">{{ session('info') }}</div>
    @endif
    <div id="toast" class="hidden rounded-2xl px-4 py-3 text-sm font-bold" role="status"></div>

    <!-- Toggle Online / Offline -->
    <section id="statusCard" class="rounded-3xl p-5 soft-shadow bg-white flex items-center justify-between gap-4 transition-colors">
      <div class="flex items-center gap-3">
        <span id="statusDot" class="w-3.5 h-3.5 rounded-full bg-slate-400"></span>
        <div>
          <p id="statusTitle" class="font-extrabold text-lg">Offline</p>
          <p id="statusHint" class="text-xs text-slate-500">Aktifkan untuk menerima tugas pindahan</p>
        </div>
      </div>
      <button id="onlineToggle" type="button" role="switch" aria-checked="false" aria-label="Status Online"
        class="relative w-16 h-9 rounded-full bg-slate-300 transition-colors shrink-0 cursor-pointer">
        <span id="onlineKnob" class="absolute top-1 left-1 w-7 h-7 rounded-full bg-white shadow transition-transform"></span>
      </button>
    </section>

    <!-- Ringkasan Pindahan Hari Ini -->
    <section class="grid grid-cols-2 gap-3">
      <div class="rounded-2xl bg-white p-4 soft-shadow border border-slate-100">
        <p class="text-[11px] font-bold text-slate-500 uppercase">Tugas Pindahan</p>
        <p class="text-2xl font-extrabold mt-1"><span id="sumDone">0</span><span class="text-slate-400 text-base">/<span id="sumTotal">0</span></span></p>
        <p class="text-[11px] text-slate-500">selesai</p>
      </div>
      <div class="rounded-2xl bg-primary text-white p-4 soft-shadow">
        <p class="text-[11px] font-bold opacity-80 uppercase">Pendapatan</p>
        <p id="sumEarn" class="text-xl font-extrabold mt-1">Rp 0</p>
        <p class="text-[11px] opacity-80">Estimasi: <span id="sumEst">Rp 0</span></p>
      </div>
    </section>

    <!-- Daftar Tugas Pindahan -->
    <section>
      <div class="flex items-center justify-between mb-3">
        <h2 class="font-extrabold text-lg">Tugas Pindahan Anda</h2>
        <button id="refreshBtn" type="button" class="text-xs font-bold text-primary flex items-center gap-1 cursor-pointer hover:underline">
          <span class="material-symbols-outlined text-base">refresh</span> Muat Ulang
        </button>
      </div>

      <div id="taskList" class="space-y-4"></div>

      <!-- Empty State Khusus Pindahan -->
      <div id="emptyState" class="hidden rounded-3xl bg-white p-8 text-center soft-shadow border border-slate-100">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-primary-fixed/60 text-primary flex items-center justify-center mb-3">
          <span class="material-symbols-outlined text-4xl">local_shipping</span>
        </div>
        <p class="font-extrabold text-base text-on-surface">Belum ada pesanan pindahan masuk</p>
        <p class="text-xs text-slate-500 mt-1 max-w-xs mx-auto leading-relaxed">
          Pesanan pindahan kos, apartemen, atau rumah dari pelanggan akan otomatis muncul di sini. Pastikan status Anda <strong>Online</strong>.
        </p>
      </div>

      <!-- Error State -->
      <div id="errorState" class="hidden rounded-3xl bg-white p-8 text-center soft-shadow border border-red-100">
        <span class="material-symbols-outlined text-4xl text-red-500">cloud_off</span>
        <p class="font-extrabold text-red-600 mt-2">Gagal memuat daftar tugas pindahan</p>
        <p class="text-xs text-slate-500 mt-1">Periksa koneksi jaringan Anda lalu coba lagi.</p>
        <button id="retryBtn" type="button" class="mt-4 px-5 py-2.5 rounded-full bg-primary text-white text-xs font-extrabold cursor-pointer">Coba Lagi</button>
      </div>
    </section>
  </main>

  <!-- Bottom Navigation -->
  <nav class="fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur border-t border-surface-container z-30">
    <div class="max-w-xl mx-auto grid grid-cols-2 text-center text-xs font-bold">
      <span class="py-3 text-primary flex flex-col items-center"><span class="material-symbols-outlined">local_shipping</span>Tugas Pindahan</span>
      <a href="{{ route('profile') }}" class="py-3 text-slate-500 hover:text-primary flex flex-col items-center transition-colors"><span class="material-symbols-outlined">person</span>Profil</a>
    </div>
  </nav>

<script>
// WEEK 13 - SPLIT MITRA PORTAL: Tugas Mitra Pindahan via fetch() ke endpoint database Laravel
(function () {
  var BASE = @json(url('/mitra/pindahan'));
  var csrf = document.querySelector('meta[name="csrf-token"]').content;
  var state = @json($initial);
  var busy = {};

  function token() { return localStorage.getItem('access_token') || @json(session('shift_jwt_token')); }
  function rp(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID'); }
  function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; }

  function api(path, opts) {
    opts = opts || {};
    var h = { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' };
    var t = token();
    if (t) h['Authorization'] = 'Bearer ' + t;
    return fetch(BASE + path, { method: opts.method || 'GET', headers: h, body: opts.body, credentials: 'same-origin' })
      .then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (j) {
          if (r.status === 401) { window.location.href = @json(route('login')); throw new Error('unauth'); }
          if (!r.ok) {
            var m = j.message || 'Terjadi kesalahan saat memproses permintaan.';
            if (j.errors) m = Object.values(j.errors)[0][0];
            var e = new Error(m); e.handled = true; throw e;
          }
          return j;
        });
      });
  }

  function toast(msg, ok) {
    var t = document.getElementById('toast');
    t.textContent = msg;
    t.className = 'rounded-2xl px-4 py-3 text-sm font-bold border ' + (ok ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200');
    clearTimeout(toast._t);
    toast._t = setTimeout(function () { t.classList.add('hidden'); }, 4000);
  }

  var STEP = {
    assigned: { label: 'Saya Meluncur (OTW)', icon: 'directions_run', badge: 'Menunggu', cls: 'bg-amber-100 text-amber-800' },
    otw:      { label: 'Tiba & Mulai Angkut', icon: 'flag', badge: 'OTW', cls: 'bg-sky-100 text-sky-800' },
    working:  { label: 'Selesai & Unggah Foto', icon: 'photo_camera', badge: 'Dikerjakan', cls: 'bg-indigo-100 text-indigo-800' },
    done:     { label: '', icon: '', badge: 'Selesai', cls: 'bg-emerald-100 text-emerald-800' }
  };

  function setErrorMetrics() {
    document.getElementById('sumDone').textContent = '—';
    document.getElementById('sumTotal').textContent = '—';
    document.getElementById('sumEarn').textContent = '—';
    document.getElementById('sumEst').textContent = '—';
  }

  function render(data) {
    state = data;
    var on = !!data.online;
    document.getElementById('statusDot').className = 'w-3.5 h-3.5 rounded-full ' + (on ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400');
    document.getElementById('statusTitle').textContent = on ? 'Online' : 'Offline';
    document.getElementById('statusTitle').className = 'font-extrabold text-lg ' + (on ? 'text-emerald-600' : '');
    document.getElementById('statusHint').textContent = on ? 'Siap menerima pesanan pindahan' : 'Aktifkan untuk menerima tugas pindahan';
    document.getElementById('statusCard').className = 'rounded-3xl p-5 soft-shadow flex items-center justify-between gap-4 transition-colors ' + (on ? 'bg-emerald-50 border border-emerald-200' : 'bg-white border border-slate-100');

    var tg = document.getElementById('onlineToggle');
    tg.className = 'relative w-16 h-9 rounded-full transition-colors shrink-0 cursor-pointer ' + (on ? 'bg-emerald-500' : 'bg-slate-300');
    tg.setAttribute('aria-checked', on);
    document.getElementById('onlineKnob').style.transform = on ? 'translateX(28px)' : 'translateX(0)';

    var s = data.summary || {};
    document.getElementById('sumDone').textContent = s.selesai || 0;
    document.getElementById('sumTotal').textContent = s.total || 0;
    document.getElementById('sumEarn').textContent = rp(s.pendapatan);
    document.getElementById('sumEst').textContent = rp(s.estimasi_total);

    var tasks = data.tasks || [];
    document.getElementById('emptyState').classList.toggle('hidden', tasks.length > 0);
    document.getElementById('errorState').classList.add('hidden');
    document.getElementById('taskList').innerHTML = tasks.map(renderMovingCard).join('');
  }

  function renderMovingCard(t) {
    var st = STEP[t.status] || STEP.assigned;
    var navTarget = (t.status === 'working' && t.tujuan) ? t.tujuan : t.asal;
    var navLabel  = (t.status === 'working' && t.tujuan) ? 'Maps Tujuan' : 'Maps Asal';
    var maps = 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(navTarget);
    var wa   = 'https://wa.me/62' + String(t.telepon || '').replace(/^0/, '').replace(/\D/g, '');

    var action = '';
    if (t.status !== 'done') {
      action = (t.status === 'working'
        ? '<label class="block"><span class="text-xs font-bold text-slate-600">Foto bukti barang tiba di tujuan</span>' +
          '<input type="file" accept="image/*" capture="environment" id="foto-' + t.id + '" class="mt-1 block w-full text-xs file:mr-3 file:rounded-full file:border-0 file:bg-primary-fixed file:px-4 file:py-2 file:font-bold file:text-primary cursor-pointer"/></label>'
        : '') +
        '<button type="button" data-advance="' + t.id + '" class="w-full rounded-full bg-secondary-container hover:bg-[#ffe083] text-on-secondary-container font-extrabold py-3.5 flex items-center justify-center gap-2 shadow-md active:scale-[.98] disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer transition-all">' +
        '<span class="material-symbols-outlined">' + st.icon + '</span><span>' + st.label + '</span></button>';
    } else {
      action = '<p class="text-center text-sm font-extrabold text-emerald-600 bg-emerald-50 rounded-2xl py-2.5 flex items-center justify-center gap-1.5"><span class="material-symbols-outlined text-lg">check_circle</span> Pindahan Tuntas</p>';
    }

    return '<article class="rounded-3xl bg-white p-5 soft-shadow border border-slate-100 space-y-3.5">' +
      '<div class="flex items-start justify-between gap-2">' +
        '<div class="flex items-center gap-2.5">' +
          '<span class="w-10 h-10 rounded-2xl bg-primary-fixed text-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined">local_shipping</span></span>' +
          '<div>' +
            '<p class="font-extrabold leading-tight">' + esc(t.layanan) + '</p>' +
            '<p class="text-[11px] text-slate-500 font-semibold">' + esc(t.tiket) + ' &bull; ' + esc(t.jadwal) + '</p>' +
          '</div>' +
        '</div>' +
        '<span class="text-[11px] font-extrabold px-3 py-1 rounded-full shrink-0 ' + st.cls + '">' + st.badge + '</span>' +
      '</div>' +

      '<div class="text-sm space-y-2 bg-surface-low/60 rounded-2xl p-3.5">' +
        '<p class="flex items-start gap-2"><span class="material-symbols-outlined text-base text-primary mt-0.5 shrink-0">trip_origin</span><span><strong class="text-xs uppercase tracking-wide text-primary block">Titik Jemput (Asal)</strong>' + esc(t.asal) + '</span></p>' +
        '<p class="flex items-start gap-2 pt-1.5 border-t border-slate-200/70"><span class="material-symbols-outlined text-base text-red-500 mt-0.5 shrink-0">location_on</span><span><strong class="text-xs uppercase tracking-wide text-red-600 block">Titik Antar (Tujuan)</strong>' + esc(t.tujuan || 'Konfirmasi langsung dengan pelanggan') + '</span></p>' +
      '</div>' +

      '<p class="text-xs text-slate-600 bg-surface-low rounded-xl px-3 py-2 flex items-center gap-1.5">' +
        '<span class="material-symbols-outlined text-sm text-primary">stairs</span><span>' + esc(t.info_lokasi) + '</span>' +
      '</p>' +
      (t.catatan ? '<p class="text-xs text-slate-500 italic px-1">Catatan: "' + esc(t.catatan) + '"</p>' : '') +

      '<div class="flex items-center justify-between text-sm pt-1">' +
        '<span class="font-bold text-on-surface flex items-center gap-1.5"><span class="material-symbols-outlined text-base text-slate-400">person</span>' + esc(t.pelanggan) + '</span>' +
        '<span class="font-extrabold text-primary">' + rp(t.tarif) + '</span>' +
      '</div>' +

      '<div class="grid grid-cols-2 gap-2">' +
        '<a href="' + maps + '" target="_blank" rel="noopener" class="rounded-full bg-primary-fixed hover:bg-primary hover:text-white text-primary font-bold text-xs py-2.5 flex items-center justify-center gap-1.5 transition-colors"><span class="material-symbols-outlined text-base">navigation</span>' + navLabel + '</a>' +
        '<a href="' + wa + '" target="_blank" rel="noopener" class="rounded-full bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-700 font-bold text-xs py-2.5 flex items-center justify-center gap-1.5 transition-colors"><span class="material-symbols-outlined text-base">chat</span>Hubungi Pelanggan</a>' +
      '</div>' +
      action +
    '</article>';
  }

  function load() {
    return api('/data')
      .then(function (j) { render(j.data); })
      .catch(function (e) {
        if (e.message === 'unauth') return;
        setErrorMetrics();
        document.getElementById('taskList').innerHTML = '';
        document.getElementById('emptyState').classList.add('hidden');
        document.getElementById('errorState').classList.remove('hidden');
      });
  }

  document.getElementById('retryBtn').addEventListener('click', load);
  document.getElementById('refreshBtn').addEventListener('click', function () {
    load().then(function () { toast('Daftar tugas pindahan diperbarui.', true); });
  });

  var tgBtn = document.getElementById('onlineToggle');
  tgBtn.addEventListener('click', function () {
    if (tgBtn.disabled) return;
    tgBtn.disabled = true;
    var fd = new FormData();
    fd.append('online', state.online ? '0' : '1');
    api('/online', { method: 'POST', body: fd })
      .then(function (j) { render(j.data); toast(j.message, true); })
      .catch(function (e) { if (e.message !== 'unauth') toast(e.message, false); })
      .then(function () { tgBtn.disabled = false; });
  });

  document.getElementById('taskList').addEventListener('click', function (ev) {
    var btn = ev.target.closest('[data-advance]');
    if (!btn) return;
    var id = btn.getAttribute('data-advance');
    if (busy[id]) return; // anti double-click
    busy[id] = true;
    btn.disabled = true;
    var orig = btn.innerHTML;
    btn.innerHTML = '<span class="material-symbols-outlined spin">progress_activity</span><span>Memproses...</span>';

    var fd = new FormData();
    var f = document.getElementById('foto-' + id);
    if (f && f.files[0]) fd.append('foto', f.files[0]);

    api('/tasks/' + id + '/advance', { method: 'POST', body: fd })
      .then(function (j) { render(j.data); toast(j.message, true); })
      .catch(function (e) {
        if (e.message !== 'unauth') {
          toast(e.message, false);
          btn.disabled = false;
          btn.innerHTML = orig;
        }
      })
      .then(function () { busy[id] = false; });
  });

  render(state);
  load();
})();
</script>
</body>
</html>
