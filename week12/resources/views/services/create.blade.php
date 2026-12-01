{{-- ========================================================================= --}}
{{-- // WEEK 9 - TASK 03: CREATE LAYANAN SHIFT (resources/views/services/create.blade.php) --}}
{{-- Form "Tambah Layanan" untuk menyimpan data layanan baru ke database.      --}}
{{-- ========================================================================= --}}
@extends('layouts.shift')

@section('title', 'Tambah Layanan Baru — SHIFT Manajemen Layanan')

@section('content')
  <section class="max-w-3xl w-full mx-auto flex flex-col gap-6">
    <!-- Breadcrumb -->
    <div class="inline-flex items-center gap-2 text-xs font-bold text-on-surface-variant">
      <a href="{{ route('shift.home') }}" class="hover:text-primary transition-colors flex items-center gap-1">
        <span class="material-symbols-outlined text-[15px]">home</span> Beranda SHIFT
      </a>
      <span>/</span>
      <a href="{{ route('services.index') }}" class="hover:text-primary transition-colors">Manajemen Layanan</a>
      <span>/</span>
      <span class="text-primary font-extrabold">Tambah Layanan</span>
    </div>

    <!-- Form Card -->
    <div class="rounded-3xl bg-surface-container-lowest/95 backdrop-blur-xl p-6 sm:p-8 border border-slate-100 shadow-xl">
      <div class="flex items-start gap-4 pb-6 mb-6 border-b border-slate-100">
        <div class="w-12 h-12 rounded-2xl bg-primary text-on-primary flex items-center justify-center shadow-md shrink-0">
          <span class="material-symbols-outlined text-[26px]">add_business</span>
        </div>
        <div>
          <span class="text-xs font-extrabold text-primary uppercase tracking-wider">Create Data &mdash; Eloquent ORM</span>
          <h1 class="text-xl sm:text-2xl font-extrabold text-on-surface mt-0.5">Tambah Layanan SHIFT Baru</h1>
          <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
            Isi informasi layanan di bawah ini untuk menyimpannya secara langsung ke tabel <code class="font-mono text-primary bg-primary-fixed/30 px-1 rounded text-xs">services</code> di database.
          </p>
        </div>
      </div>

      {{-- // WEEK 9 - TASK 03: Form POST menuju ServiceController@store --}}
      <form action="{{ route('services.store') }}" method="POST">
        @csrf
        @include('services._form', ['submitLabel' => 'Simpan Layanan Baru'])
      </form>
    </div>
  </section>
@endsection
