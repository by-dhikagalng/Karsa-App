@extends('layouts.app')

@section('title', 'Ringkasan Data')

@section('hide-header', '1')

@section('content')
    <div class="min-h-screen bg-slate-50">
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
                    <h1 class="text-3xl font-bold text-slate-900">Ringkasan Data</h1>
                    <p class="mt-1 text-slate-500">Gambaran besar seluruh data event Karsa.</p>
                </div>

                <a href="{{ route('admin.events.index') }}"
                    class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    Kelola Event
                </a>
            </div>

            <div class="mb-8 grid gap-4 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Total Event</p>
                    <p class="mt-2 text-3xl font-bold text-karsa-700">{{ $totalEvents }}</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Rentang Tanggal Event</p>
                    <p class="mt-2 text-lg font-bold text-slate-900">
                        @if ($earliestDate && $latestDate)
                            {{ \Carbon\Carbon::parse($earliestDate)->locale('id')->translatedFormat('d M Y') }}
                            s/d
                            {{ \Carbon\Carbon::parse($latestDate)->locale('id')->translatedFormat('d M Y') }}
                        @else
                            -
                        @endif
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Rata-rata Event per Organisasi</p>
                    <p class="mt-2 text-3xl font-bold text-karsa-700">{{ $avgPerOrg }}</p>
                </div>
            </div>

            <div class="grid items-start gap-6 lg:grid-cols-2">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <h2 class="border-b border-slate-200 px-5 py-4 text-lg font-bold text-slate-900">Event per Kategori</h2>
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-500">
                            <tr>
                                <th class="px-5 py-3 font-medium">Kategori</th>
                                <th class="px-5 py-3 text-right font-medium">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($categories as $key => $label)
                                <tr>
                                    <td class="px-5 py-3 text-slate-700">{{ $label }}</td>
                                    <td class="px-5 py-3 text-right font-semibold text-slate-900">{{ $byCategory[$key] ?? 0 }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <h2 class="border-b border-slate-200 px-5 py-4 text-lg font-bold text-slate-900">Event per Status Pendaftaran</h2>
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-500">
                            <tr>
                                <th class="px-5 py-3 font-medium">Status</th>
                                <th class="px-5 py-3 text-right font-medium">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="px-5 py-3">
                                    <span class="rounded-full border border-emerald-300 bg-emerald-100/80 px-3 py-1 text-xs font-semibold text-emerald-700">Dibuka</span>
                                </td>
                                <td class="px-5 py-3 text-right font-semibold text-slate-900">{{ $statusCounts['open'] }}</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-3">
                                    <span class="rounded-full border border-amber-300 bg-amber-100/80 px-3 py-1 text-xs font-semibold text-amber-700">Segera Ditutup</span>
                                </td>
                                <td class="px-5 py-3 text-right font-semibold text-slate-900">{{ $statusCounts['closing'] }}</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-3">
                                    <span class="rounded-full border border-red-300 bg-red-100/80 px-3 py-1 text-xs font-semibold text-red-700">Ditutup</span>
                                </td>
                                <td class="px-5 py-3 text-right font-semibold text-slate-900">{{ $statusCounts['closed'] }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <h2 class="border-b border-slate-200 px-5 py-4 text-lg font-bold text-slate-900">Event per Organisasi</h2>
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-500">
                            <tr>
                                <th class="px-5 py-3 font-medium">Organisasi</th>
                                <th class="px-5 py-3 text-right font-medium">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($organizations as $org)
                                <tr>
                                    <td class="px-5 py-3 text-slate-700">{{ $org->name }}</td>
                                    <td class="px-5 py-3 text-right font-semibold text-slate-900">{{ $org->events_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-5 py-6 text-center text-slate-500">Belum ada organisasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <h2 class="border-b border-slate-200 px-5 py-4 text-lg font-bold text-slate-900">Event per Tag</h2>
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-500">
                            <tr>
                                <th class="px-5 py-3 font-medium">Tag</th>
                                <th class="px-5 py-3 text-right font-medium">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($tags as $tag)
                                <tr>
                                    <td class="px-5 py-3 text-slate-700">{{ $tag->name }}</td>
                                    <td class="px-5 py-3 text-right font-semibold text-slate-900">{{ $tag->events_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-5 py-6 text-center text-slate-500">Belum ada tag.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection