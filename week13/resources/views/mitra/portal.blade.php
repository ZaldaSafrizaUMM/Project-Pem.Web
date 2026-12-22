{{-- WEEK 13 - MITRA PORTAL: Portal Pekerja / Mitra Lapangan SHIFT (mobile-first Soft UI) --}}
@php
    $mitraName = $mitra['name'] ?? 'Mitra';
    $initial = strtoupper(substr(trim($mitraName), 0, 1));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  <title>Portal Mitra | SHIFT</title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: {
      colors: { primary: '#006194', 'primary-fixed': '#cde5ff', secondary: '#745b00', 'secondary-container': '#fed01b', 'on-secondary-container': '#6f5700', background: '#faf8ff', 'surface-low': '#f2f3ff', 'surface-container': '#eaedff', 'on-surface': '#131b2e' },
      fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] }
    } } };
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
    <div class="max-w-xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="{{ route('shift.home') }}" class="text-xl font-extrabold text-primary tracking-tight">SHIFT</a>
      <a href="{{ route('profile') }}" class="flex items-center gap-2 bg-surface-low rounded-full pl-1 pr-3 py-1">
        <span class="w-8 h-8 rounded-full bg-primary text-white text-sm font-extrabold flex items-center justify-center">{{ $initial }}</span>
        <span class="text-xs font-bold truncate max-w-[110px]">{{ $mitraName }}</span>
      </a>
    </div>
  </header>

  <main class="max-w-xl mx-auto px-4 pt-5 space-y-5">

    <div>
      <p class="text-xs font-semibold text-slate-500">Portal Mitra Lapangan</p>
      <h1 class="text-2xl font-extrabold">Halo, {{ $mitraName }} 👋</h1>
    </div>

    <!-- Toast -->
    <div id="toast" class="hidden rounded-2xl px-4 py-3 text-sm font-bold" role="status"></div>

    <!-- Toggle Online/Offline -->
    <section id="statusCard" class="rounded-3xl p-5 soft-shadow bg-white flex items-center justify-between gap-4 transition-colors">
      <div class="flex items-center gap-3">
        <span id="statusDot" class="w-3.5 h-3.5 rounded-full bg-slate-400"></span>
        <div>
          <p id="statusTitle" class="font-extrabold text-lg">Offline</p>
          <p id="statusHint" class="text-xs text-slate-500">Aktifkan untuk menerima tugas</p>
        </div>
      </div>
      <button id="onlineToggle" type="button" role="switch" aria-checked="false" aria-label="Status Online"
        class="relative w-16 h-9 rounded-full bg-slate-300 transition-colors shrink-0">
        <span id="onlineKnob" class="absolute top-1 left-1 w-7 h-7 rounded-full bg-white shadow transition-transform"></span>
      </button>
    </section>

    <!-- Ringkasan -->
    <section class="grid grid-cols-2 gap-3">
      <div class="rounded-2xl bg-white p-4 soft-shadow">
        <p class="text-[11px] font-bold text-slate-500 uppercase">Tugas Hari Ini</p>
        <p class="text-2xl font-extrabold mt-1"><span id="sumDone">0</span><span class="text-slate-400 text-base">/<span id="sumTotal">0</span></span></p>
        <p class="text-[11px] text-slate-500">selesai</p>
      </div>
      <div class="rounded-2xl bg-primary text-white p-4 soft-shadow">
        <p class="text-[11px] font-bold opacity-80 uppercase">Pendapatan</p>
        <p id="sumEarn" class="text-xl font-extrabold mt-1">Rp 0</p>
        <p class="text-[11px] opacity-80">Estimasi total: <span id="sumEst">Rp 0</span></p>
      </div>
    </section>

    <!-- Daftar tugas -->
    <section>
      <div class="flex items-center justify-between mb-3">
        <h2 class="font-extrabold text-lg">Tugas Anda</h2>
        <button id="refreshBtn" type="button" class="text-xs font-bold text-primary flex items-center gap-1">
          <span class="material-symbols-outlined text-base">refresh</span> Muat Ulang
        </button>
      </div>
      <div id="taskList" class="space-y-4"></div>
      <div id="emptyState" class="hidden rounded-3xl bg-white p-8 text-center soft-shadow">
        <span class="material-symbols-outlined text-5xl text-slate-300">inbox</span>
        <p class="font-bold mt-2">Belum ada tugas</p>
        <p class="text-xs text-slate-500">Pastikan status Online agar tugas baru dapat masuk.</p>
      </div>
      <div id="errorState" class="hidden rounded-3xl bg-white p-8 text-center soft-shadow">
        <p class="font-bold text-red-600">Gagal memuat tugas</p>
        <button id="retryBtn" type="button" class="mt-3 px-5 py-2 rounded-full bg-primary text-white text-sm font-bold">Coba Lagi</button>
      </div>
    </section>
  </main>

  <!-- Bottom nav -->
  <nav class="fixed bottom-0 inset-x-0 bg-white border-t border-surface-container z-30">
    <div class="max-w-xl mx-auto grid grid-cols-2 text-center text-xs font-bold">
      <span class="py-3 text-primary flex flex-col items-center"><span class="material-symbols-outlined">assignment</span>Tugas</span>
      <a href="{{ route('profile') }}" class="py-3 text-slate-500 flex flex-col items-center"><span class="material-symbols-outlined">person</span>Profil</a>
    </div>
  </nav>

<script>
// WEEK 13 - MITRA PORTAL: status online & alur tugas via fetch() dengan Accept JSON + Bearer token (bila ada)
(function () {
  var BASE = @json(url('/mitra/portal'));
  var csrf = document.querySelector('meta[name="csrf-token"]').content;
  var state = @json($initial);
  var busy = {};

  function token() { return localStorage.getItem('access_token') || @json(session('shift_jwt_token')); }
  function rp(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID'); }
  function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : s; return d.innerHTML; }

  function api(path, opts) {
    opts = opts || {};
    var h = { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' };
    var t = token(); if (t) h['Authorization'] = 'Bearer ' + t;
    return fetch(BASE + path, { method: opts.method || 'GET', headers: h, body: opts.body, credentials: 'same-origin' })
      .then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (j) {
          if (r.status === 401) { window.location.href = @json(route('login')); throw new Error('unauth'); }
          if (!r.ok) { var m = j.message || 'Terjadi kesalahan.'; if (j.errors) m = Object.values(j.errors)[0][0]; var e = new Error(m); e.handled = true; throw e; }
          return j;
        });
      });
  }

  function toast(msg, ok) {
    var t = document.getElementById('toast');
    t.textContent = msg;
    t.className = 'rounded-2xl px-4 py-3 text-sm font-bold ' + (ok ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700');
    clearTimeout(toast._t); toast._t = setTimeout(function () { t.classList.add('hidden'); }, 4000);
  }

  var STEP = {
    assigned: { label: 'Saya Meluncur (OTW)', icon: 'directions_run', badge: 'Menunggu', cls: 'bg-amber-100 text-amber-800' },
    otw:      { label: 'Tiba & Mulai', icon: 'flag', badge: 'OTW', cls: 'bg-sky-100 text-sky-800' },
    working:  { label: 'Selesai & Unggah Foto', icon: 'photo_camera', badge: 'Dikerjakan', cls: 'bg-indigo-100 text-indigo-800' },
    done:     { label: '', icon: '', badge: 'Selesai', cls: 'bg-emerald-100 text-emerald-800' }
  };

  function render(data) {
    state = data;
    var on = !!data.online;
    document.getElementById('statusDot').className = 'w-3.5 h-3.5 rounded-full ' + (on ? 'bg-emerald-500' : 'bg-slate-400');
    document.getElementById('statusTitle').textContent = on ? 'Online' : 'Offline';
    document.getElementById('statusTitle').className = 'font-extrabold text-lg ' + (on ? 'text-emerald-600' : '');
    document.getElementById('statusHint').textContent = on ? 'Siap menerima tugas' : 'Aktifkan untuk menerima tugas';
    document.getElementById('statusCard').className = 'rounded-3xl p-5 soft-shadow flex items-center justify-between gap-4 transition-colors ' + (on ? 'bg-emerald-50' : 'bg-white');
    var tg = document.getElementById('onlineToggle');
    tg.className = 'relative w-16 h-9 rounded-full transition-colors shrink-0 ' + (on ? 'bg-emerald-500' : 'bg-slate-300');
    tg.setAttribute('aria-checked', on);
    document.getElementById('onlineKnob').style.transform = on ? 'translateX(28px)' : 'translateX(0)';

    var s = data.summary || {};
    document.getElementById('sumDone').textContent = s.selesai || 0;
    document.getElementById('sumTotal').textContent = s.total || 0;
    document.getElementById('sumEarn').textContent = rp(s.pendapatan);
    document.getElementById('sumEst').textContent = rp(s.estimasi_total);

    var list = document.getElementById('taskList');
    var tasks = data.tasks || [];
    document.getElementById('emptyState').classList.toggle('hidden', tasks.length > 0);
    document.getElementById('errorState').classList.add('hidden');
    list.innerHTML = tasks.map(card).join('');
  }

  function card(t) {
    var st = STEP[t.status] || STEP.assigned;
    var moving = t.kategori === 'moving';
    var dest = t.tujuan || t.asal;
    var maps = 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(t.status === 'working' || !t.tujuan ? dest : t.asal);
    var wa = 'https://wa.me/62' + String(t.telepon || '').replace(/^0/, '').replace(/\D/g, '');
    var action = '';
    if (t.status !== 'done') {
      action = (t.status === 'working'
        ? '<label class="block"><span class="text-xs font-bold text-slate-500">Foto bukti pekerjaan</span>' +
          '<input type="file" accept="image/*" capture="environment" id="foto-' + t.id + '" class="mt-1 block w-full text-xs file:mr-3 file:rounded-full file:border-0 file:bg-primary-fixed file:px-4 file:py-2 file:font-bold file:text-primary"/></label>'
        : '') +
        '<button type="button" data-advance="' + t.id + '" class="w-full rounded-full bg-secondary-container text-on-secondary-container font-extrabold py-3.5 flex items-center justify-center gap-2 shadow-md active:scale-[.98] disabled:opacity-60 disabled:cursor-not-allowed">' +
        '<span class="material-symbols-outlined">' + st.icon + '</span><span>' + st.label + '</span></button>';
    } else {
      action = '<p class="text-center text-sm font-bold text-emerald-600 flex items-center justify-center gap-1"><span class="material-symbols-outlined">check_circle</span> Tugas selesai</p>';
    }
    return '<article class="rounded-3xl bg-white p-5 soft-shadow space-y-3">' +
      '<div class="flex items-start justify-between gap-2"><div class="flex items-center gap-2">' +
      '<span class="w-10 h-10 rounded-2xl bg-primary-fixed text-primary flex items-center justify-center"><span class="material-symbols-outlined">' + (moving ? 'local_shipping' : 'cleaning_services') + '</span></span>' +
      '<div><p class="font-extrabold leading-tight">' + esc(t.layanan) + '</p><p class="text-[11px] text-slate-500">' + (moving ? 'Pindahan' : 'Bersih-Bersih') + ' • ' + esc(t.jadwal) + '</p></div></div>' +
      '<span class="text-[11px] font-extrabold px-3 py-1 rounded-full ' + st.cls + '">' + st.badge + '</span></div>' +
      '<div class="text-sm space-y-1.5">' +
      '<p><span class="material-symbols-outlined text-base text-primary">trip_origin</span> <span class="font-semibold">' + (moving ? 'Asal: ' : 'Lokasi: ') + '</span>' + esc(t.asal) + '</p>' +
      (t.tujuan ? '<p><span class="material-symbols-outlined text-base text-red-500">location_on</span> <span class="font-semibold">Tujuan: </span>' + esc(t.tujuan) + '</p>' : '') +
      '<p class="text-xs text-slate-500 bg-surface-low rounded-xl px-3 py-2"><span class="material-symbols-outlined text-sm">stairs</span> ' + esc(t.lantai) + '</p></div>' +
      '<div class="flex items-center justify-between text-sm"><span class="font-semibold">' + esc(t.pelanggan) + '</span><span class="font-extrabold text-primary">' + rp(t.tarif) + '</span></div>' +
      '<div class="grid grid-cols-2 gap-2">' +
      '<a href="' + maps + '" target="_blank" rel="noopener" class="rounded-full bg-primary-fixed text-primary font-bold text-sm py-2.5 flex items-center justify-center gap-1"><span class="material-symbols-outlined text-base">navigation</span>Navigasi</a>' +
      '<a href="' + wa + '" target="_blank" rel="noopener" class="rounded-full bg-emerald-50 text-emerald-700 font-bold text-sm py-2.5 flex items-center justify-center gap-1"><span class="material-symbols-outlined text-base">chat</span>Hubungi</a></div>' +
      action + '</article>';
  }

  function load() {
    return api('/data').then(function (j) { render(j.data); }).catch(function (e) {
      if (e.message === 'unauth') return;
      document.getElementById('errorState').classList.remove('hidden');
    });
  }

  document.getElementById('retryBtn').addEventListener('click', load);
  document.getElementById('refreshBtn').addEventListener('click', function () { load().then(function () { toast('Daftar tugas diperbarui.', true); }); });

  var tgBtn = document.getElementById('onlineToggle');
  tgBtn.addEventListener('click', function () {
    if (tgBtn.disabled) return;
    tgBtn.disabled = true;
    var fd = new FormData(); fd.append('online', state.online ? '0' : '1');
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
    busy[id] = true; btn.disabled = true;
    var orig = btn.innerHTML;
    btn.innerHTML = '<span class="material-symbols-outlined spin">progress_activity</span><span>Memproses...</span>';
    var fd = new FormData();
    var f = document.getElementById('foto-' + id);
    if (f && f.files[0]) fd.append('foto', f.files[0]);
    api('/tasks/' + id + '/advance', { method: 'POST', body: fd })
      .then(function (j) { render(j.data); toast(j.message, true); })
      .catch(function (e) { if (e.message !== 'unauth') { toast(e.message, false); btn.disabled = false; btn.innerHTML = orig; } })
      .then(function () { busy[id] = false; });
  });

  render(state);
  load();
})();
</script>
</body>
</html>
