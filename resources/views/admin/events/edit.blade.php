@extends('layouts.app')

@section('title', 'Ubah Event')

@section('hide-header', '1')

@section('content')
<div class="min-h-screen bg-slate-50 pb-16">
    {{-- HEADER BANNER ADMIN --}}
    <header class="relative overflow-hidden bg-linear-to-br from-karsa-600 via-karsa-700 to-accent-700 pb-20 pt-8 text-white">
        <div class="pointer-events-none absolute -right-20 top-0 size-80 rounded-full bg-karsa-400/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-16 -top-16 size-64 rounded-full bg-karsa-300/30 blur-3xl"></div>

        <div class="relative z-10 mx-auto max-w-4xl px-4 sm:px-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('events.index') }}" class="inline-flex items-center gap-2 text-xl font-bold tracking-tight text-white">
                    Karsa
                    <span class="rounded-full border border-white/30 bg-white/15 px-2.5 py-0.5 text-xs font-medium">
                        Admin
                    </span>
                </a>

                <a href="{{ route('admin.events.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-2 text-sm font-medium text-white backdrop-blur-xs transition hover:bg-white/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Daftar Event
                </a>
            </div>

            <div class="mt-8">
                <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">
                    Ubah Event
                </h1>
                <p class="mt-1.5 text-sm text-white/85 sm:text-base">
                    Perbarui detail informasi, jadwal pelaksanaan, dan poster untuk <span class="font-semibold text-white">{{ $event->title }}</span>.
                </p>
            </div>
        </div>
    </header>

    {{-- KONTEN FORM --}}
    <main class="relative z-10 mx-auto -mt-12 max-w-4xl px-4 sm:px-6">
        @if ($errors->any())
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 shadow-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 size-5 shrink-0 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01" />
                </svg>
                <div>
                    <p class="font-semibold">Periksa kembali isian formulir</p>
                    <p class="mt-0.5 text-red-600">Terdapat beberapa kolom yang belum valid. Silakan perbaiki bagian yang ditandai merah di bawah.</p>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.events.update', $event) }}"
              method="POST"
              enctype="multipart/form-data"
              id="form-event"
              class="space-y-6">
            @csrf
            @method('PUT')

            @include('admin.events._form')

            {{-- BAR AKSI --}}
            <div class="flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-slate-500">
                    Kolom bertanda <span class="font-semibold text-red-500">*</span> wajib diisi sebelum menyimpan.
                </p>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ route('admin.events.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-karsa-700 hover:bg-karsa-50 hover:text-karsa-700">
                        Batal
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-karsa-700 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-karsa-500/30 transition hover:bg-karsa-800 focus:outline-none focus:ring-2 focus:ring-karsa-600 focus:ring-offset-2">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </main>
</div>
@endsection