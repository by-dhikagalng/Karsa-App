create blade php

@extends('layouts.app')

@section('title', 'Tambah Event')

@section('hide-header', '1')

@section('content')
    <div class="min-h-screen bg-slate-50 pb-16">
        {{-- Bar atas sama seperti Kelola Event & Ringkasan Data --}}
        <div class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
                <a href="{{ route('events.index') }}" class="text-2xl font-bold text-karsa-700">Karsa</a>

                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-600">Login sebagai: {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-4xl px-6 py-10">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">Tambah Event</h1>
                    <p class="mt-1 text-slate-500">Isi detail kegiatan untuk ditambahkan ke katalog Karsa.</p>
                </div>

                <a href="{{ route('admin.events.index') }}"
                    class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    Kembali ke Kelola Event
                </a>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    Periksa kembali isian formulir. Terdapat kolom yang belum valid.
                </div>
            @endif

            <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" id="form-event"
                class="space-y-6">
                @csrf

                @include('admin.events._form')

                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs text-slate-500">
                        Kolom bertanda <span class="font-semibold text-red-500">*</span> wajib diisi.
                    </p>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.events.index') }}"
                            class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                            Batal
                        </a>

                        <button type="submit"
                            class="cursor-pointer rounded-xl bg-karsa-700 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-karsa-700/40 transition hover:bg-karsa-800">
                            Simpan Event
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection