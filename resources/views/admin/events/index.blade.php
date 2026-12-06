@extends('layouts.app')

@section('title', 'Kelola Event')

@section('hide-header', '1')

@section('content')
    <div class="min-h-screen bg-slate-50">
        {{-- Bar atas ala halaman publik --}}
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

        <div class="mx-auto max-w-6xl px-6 py-10">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">Kelola Event</h1>
                    <p class="mt-1 text-slate-500">Tambah, ubah, atau hapus event organisasimu.</p>
                </div>

                <div class="flex items-center gap-3">
                    @if (Route::has('admin.summary'))
                        <a href="{{ route('admin.summary') }}"
                            class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                            Ringkasan Data
                        </a>
                    @endif

                    <a href="{{ route('admin.events.create') }}"
                        class="rounded-xl bg-karsa-700 px-5 py-3 text-sm font-semibold text-white shadow-xl shadow-karsa-700/30 transition hover:bg-karsa-800">
                        + Tambah Event
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($events->isEmpty())
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                    Belum ada event. Tambahkan event pertama organisasimu.
                </p>
            @else
                <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
                            <tr>
                                <th class="px-5 py-4 font-medium">No</th>
                                <th class="px-5 py-4 font-medium">Judul</th>
                                <th class="px-5 py-4 font-medium">Organisasi</th>
                                <th class="px-5 py-4 font-medium">Kategori</th>
                                <th class="whitespace-nowrap px-5 py-4 font-medium">Tanggal Acara</th>
                                <th class="px-5 py-4 font-medium">Deadline</th>
                                <th class="px-5 py-4 font-medium">Status</th>
                                <th class="px-5 py-4 font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($events as $event)
                                <tr class="transition hover:bg-slate-50">
                                    <td class="px-5 py-4 text-slate-500">{{ $events->firstItem() + $loop->index }}</td>
                                    <td class="max-w-xs px-5 py-4 font-semibold text-slate-900">{{ $event->title }}</td>
                                    <td class="px-5 py-4 text-slate-700">{{ $event->organization->name }}</td>
                                    <td class="px-5 py-4 text-slate-700">{{ $categories[$event->category] ?? $event->category }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $event->event_date->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $event->registration_deadline->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @switch($event->statusPendaftaran())
                                            @case('open')
                                                <span class="badge badge-open rounded-full border border-emerald-300 bg-emerald-100/80 px-3 py-1 text-xs font-semibold text-emerald-700">Dibuka</span>
                                                @break
                                            @case('closing')
                                                <span class="badge badge-closing rounded-full border border-amber-300 bg-amber-100/80 px-3 py-1 text-xs font-semibold text-amber-700">Segera Ditutup</span>
                                                @break
                                            @default
                                                <span class="badge badge-closed rounded-full border border-red-300 bg-red-100/80 px-3 py-1 text-xs font-semibold text-red-700">Ditutup</span>
                                        @endswitch
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.events.edit', $event) }}"
                                                class="rounded-xl border border-karsa-200 bg-karsa-50 px-3.5 py-2 text-xs font-semibold text-karsa-700 transition hover:bg-karsa-100">Ubah</a>

                                            <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="form-hapus"
                                                data-pesan="Hapus event &quot;{{ $event->title }}&quot;? Data dan posternya tidak bisa dikembalikan."
                                                onsubmit="return confirm(this.dataset.pesan)">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="cursor-pointer rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $events->links('partials.pagination') }}
                </div>
            @endif
        </div>
    </div>
@endsection