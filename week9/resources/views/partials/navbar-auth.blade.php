@php
    $authUser = session('shift_auth_user');
    if (!$authUser && session('shift_admin_logged_in')) {
        $authUser = [
            'name'  => 'Administrator SHIFT',
            'email' => session('shift_admin_email', 'admin@shift.id'),
            'role'  => 'admin',
        ];
    }
@endphp

@if ($authUser)
  <!-- SUDAH LOGIN: Tampilkan Nama Pengguna, Akses Cepat Dashboard Peran, & Tombol Logout -->
  <div class="flex items-center gap-2">
    @if (($authUser['role'] ?? '') === 'admin')
      <a href="{{ url('/admin/services') }}" class="flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container text-xs sm:text-sm font-extrabold shadow-sm transition-all">
        <span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
        <span>Panel Admin</span>
      </a>
    @elseif (($authUser['role'] ?? '') === 'mitra')
      <a href="{{ asset('mitra-portal.html') }}" class="flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container text-xs sm:text-sm font-extrabold shadow-sm transition-all">
        <span class="material-symbols-outlined text-[18px]">engineering</span>
        <span>Portal Mitra</span>
      </a>
    @else
      <a href="{{ asset('history.html') }}" class="hidden sm:flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-primary-fixed/60 hover:bg-primary-fixed text-primary text-xs sm:text-sm font-bold transition-all">
        <span class="material-symbols-outlined text-[18px]">receipt_long</span>
        <span>Pesanan Saya</span>
      </a>
    @endif

    <!-- Badge Nama Pengguna -->
    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-container-low border border-slate-200/80">
      <div class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center text-[11px] font-extrabold">
        {{ strtoupper(substr($authUser['name'] ?? 'U', 0, 1)) }}
      </div>
      <span class="text-xs font-extrabold text-on-surface max-w-[130px] truncate">{{ $authUser['name'] }}</span>
    </div>

    <!-- Tombol Logout -->
    <form action="{{ route('logout') }}" method="POST" class="inline">
      @csrf
      <button type="submit" class="flex items-center gap-1 px-3.5 py-2 rounded-full bg-error-container/70 hover:bg-error hover:text-white text-error text-xs sm:text-sm font-bold transition-all cursor-pointer" title="Keluar dari Akun">
        <span class="material-symbols-outlined text-[17px]">logout</span>
        <span>Logout</span>
      </button>
    </form>
  </div>
@else
  <!-- BELUM LOGIN: Tampilkan Tombol Sign In & Sign Up -->
  <div class="flex items-center gap-2">
    <a href="{{ route('login') }}" class="px-4 py-2 rounded-full bg-surface-container hover:bg-surface-container-high text-primary text-xs sm:text-sm font-extrabold transition-all flex items-center gap-1.5 border border-primary/15">
      <span class="material-symbols-outlined text-[17px]">login</span>
      <span>Sign In</span>
    </a>
    <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-primary hover:bg-primary-container text-on-primary text-xs sm:text-sm font-extrabold shadow-sm transition-all flex items-center gap-1.5">
      <span class="material-symbols-outlined text-[17px]">person_add</span>
      <span>Sign Up</span>
    </a>
  </div>
@endif

