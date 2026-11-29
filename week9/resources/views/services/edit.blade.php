{{-- ========================================================================= --}}
{{-- // WEEK 9 - TASK 03: UPDATE LAYANAN SHIFT (resources/views/services/edit.blade.php) --}}
{{-- Form "Edit Layanan" untuk memperbarui data layanan yang ada di database.  --}}
{{-- ========================================================================= --}}
@extends('layouts.shift')

@section('title', 'Edit Layanan: ' . $service->nama . ' — SHIFT')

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
      <span class="text-primary font-extrabold">Edit Layanan #{{ $service->id }}</span>
    </div>

    <!-- Form Card -->
    <div class="rounded-3xl bg-surface-container-lowest/95 backdrop-blur-xl p-6 sm:p-8 border border-slate-100 shadow-xl">
      <div class="flex items-start gap-4 pb-6 mb-6 border-b border-slate-100">
        <div class="w-12 h-12 rounded-2xl bg-secondary-container text-on-secondary-container flex items-center justify-center shadow-md shrink-0">
          <span class="material-symbols-outlined text-[26px]">edit_square</span>
        </div>
        <div class="min-w-0">
          <span class="text-xs font-extrabold text-secondary uppercase tracking-wider">Update Data &mdash; ID #{{ $service->id }}</span>
          <h1 class="text-xl sm:text-2xl font-extrabold text-on-surface mt-0.5 break-words">Edit Layanan: {{ $service->nama }}</h1>
          <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
            Perbarui detail layanan SHIFT di bawah ini. Perubahan akan langsung tersimpan dan tampil pada katalog beranda.
          </p>
        </div>
      </div>

      {{-- // WEEK 9 - TASK 03: Form PUT menuju ServiceController@update --}}
      <form action="{{ route('services.update', $service) }}" method="POST">
        @csrf
        @method('PUT')
        @include('services._form', ['service' => $service, 'submitLabel' => 'Simpan Perubahan'])
      </form>
    </div>
  </section>
@endsection
