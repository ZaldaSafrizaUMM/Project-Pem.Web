@php
    $authUser = session('shift_auth_user');
    if (!$authUser && \Illuminate\Support\Facades\Auth::check()) {
        $u = \Illuminate\Support\Facades\Auth::user();
        $authUser = [
            'id'    => $u->id,
            'name'  => $u->name,
            'email' => $u->email,
            'phone' => $u->phone,
            'role'  => $u->role ?: 'pelanggan',
        ];
    }
    if (!$authUser && session('shift_admin_logged_in')) {
        $authUser = [
            'id'    => 999,
            'name'  => 'Administrator SHIFT',
            'email' => session('shift_admin_email', 'admin@shift.id'),
            'phone' => '0811-122-3344',
            'role'  => 'admin',
        ];
    }

    $syncPayload = null;
    if ($authUser) {
        $safeId = !empty($authUser['id']) ? $authUser['id'] : 999;
        $roleVal = strtolower((string) ($authUser['role'] ?? 'pelanggan'));
        $syncPayload = [
            'id'           => $safeId,
            'name'         => $authUser['name'] ?? 'Pelanggan SHIFT',
            'nama_lengkap' => $authUser['name'] ?? 'Pelanggan SHIFT',
            'email'        => $authUser['email'] ?? '',
            'phone'        => $authUser['phone'] ?? '0812-3456-7890',
            'nomor_hp'     => $authUser['phone'] ?? '0812-3456-7890',
            'role'         => $roleVal === 'mitra' ? \App\Http\Controllers\MitraPortalController::normalizeMitraRole($authUser) : $roleVal,
            'laravel_role' => $roleVal,
            'isLoggedIn'   => true,
        ];
    }
@endphp

@if ($authUser)
  <!-- SUDAH LOGIN: Tampilkan HANYA Badge Profil Pengguna yang Mengarah ke /profile (Tanpa Tombol Logout di Navbar) -->
  <div class="flex items-center">
    <a href="{{ route('profile') }}"
       class="group flex items-center gap-2.5 pl-1.5 pr-4 py-1.5 rounded-full bg-surface-container-low hover:bg-primary-fixed/70 border border-slate-200/90 hover:border-primary/40 shadow-sm transition-all cursor-pointer"
       title="Buka Profil Akun ({{ $authUser['name'] }})">
      <div class="w-7 h-7 rounded-full bg-primary group-hover:bg-primary-container text-on-primary flex items-center justify-center text-xs font-extrabold shadow-sm transition-colors">
        {{ strtoupper(substr(trim($authUser['name'] ?? 'U'), 0, 1)) }}
      </div>
      <span class="text-xs sm:text-sm font-extrabold text-on-surface group-hover:text-primary max-w-[140px] truncate transition-colors">
        {{ $authUser['name'] }}
      </span>
    </a>
  </div>

  <script>
    (function() {
      // WEEK 13 - TASK 03: Sinkronkan sesi web & JWT access_token ke storage browser
      var laravelUser = @json($syncPayload);
      var jwtToken = @json(session('shift_jwt_token'));
      window.__SHIFT_AUTH_USER__ = laravelUser;
      if (jwtToken) {
        window.__SHIFT_JWT_TOKEN__ = jwtToken;
      }
      try {
        var jsonStr = JSON.stringify(laravelUser);
        sessionStorage.setItem('shift_logged_in_user', jsonStr);
        localStorage.setItem('shift_logged_in_user', jsonStr);
        sessionStorage.setItem('shift_user', jsonStr);
        localStorage.setItem('shift_user', jsonStr);

        if (jwtToken) {
          localStorage.setItem('access_token', jwtToken);
          localStorage.setItem('shift_jwt_token', jwtToken);
        }

        var rawState = localStorage.getItem('shift_app_state_v2');
        var st = rawState ? JSON.parse(rawState) : {};
        st.user = Object.assign({}, st.user || {}, {
          id: laravelUser.id,
          name: laravelUser.name,
          email: laravelUser.email,
          phone: laravelUser.phone,
          role: laravelUser.role,
          isMitra: String(laravelUser.laravel_role || '').indexOf('mitra') === 0,
          isLoggedIn: true
        });
        localStorage.setItem('shift_app_state_v2', JSON.stringify(st));
      } catch (e) {}
    })();
  </script>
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

  <script>
    (function() {
      // WEEK 13 - TASK 03: Hapus JWT access_token dan sesi browser saat Logout / Guest
      window.__SHIFT_AUTH_USER__ = null;
      window.__SHIFT_JWT_TOKEN__ = null;
      try {
        localStorage.removeItem('access_token');
        localStorage.removeItem('shift_jwt_token');
        sessionStorage.removeItem('shift_logged_in_user');
        localStorage.removeItem('shift_logged_in_user');
        sessionStorage.removeItem('shift_user');
        localStorage.removeItem('shift_user');

        var rawState = localStorage.getItem('shift_app_state_v2');
        if (rawState) {
          var st = JSON.parse(rawState);
          if (st && st.user) {
            st.user.isLoggedIn = false;
            localStorage.setItem('shift_app_state_v2', JSON.stringify(st));
          }
        }
      } catch (e) {}
    })();
  </script>
@endif
