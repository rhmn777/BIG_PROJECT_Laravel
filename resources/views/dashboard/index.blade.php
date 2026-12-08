@extends('layouts.app')

@section('title', 'Dashboard - Sewa iPhone')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Operasional Sewa iPhone</h1>
        <p class="text-sm text-slate-600">Ringkasan ketersediaan unit, penyewa aktif, dan transaksi berjalan.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-medium uppercase text-slate-500">Total Unit iPhone</p>
            <p class="text-2xl font-bold mt-1">{{ $totalUnits }}</p>
            <p class="text-xs text-slate-500 mt-1">Tersedia: <span class="text-emerald-600 font-semibold">{{ $availableUnits }}</span> | Disewa: <span class="text-amber-600 font-semibold">{{ $rentedUnits }}</span></p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-medium uppercase text-slate-500">Sewa Aktif</p>
            <p class="text-2xl font-bold mt-1 text-sky-600">{{ $activeRentalsCount }}</p>
            <p class="text-xs text-slate-500 mt-1">Transaksi sedang berjalan</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-medium uppercase text-slate-500">Penyewa Aktif</p>
            <p class="text-2xl font-bold mt-1">{{ $activeRenters }}</p>
            <p class="text-xs text-slate-500 mt-1">Terverifikasi identitas</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs font-medium uppercase text-slate-500">Total Pendapatan</p>
            <p class="text-2xl font-bold mt-1 text-emerald-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">Akumulasi biaya sewa</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-800">Jadwal Pengembalian Terdekat</h2>
            <a href="{{ route('rentals.create') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-xs font-medium px-3 py-2 rounded-lg">
                + Transaksi Sewa Baru
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b">
                    <tr>
                        <th class="px-4 py-3">Kode Sewa</th>
                        <th class="px-4 py-3">Penyewa</th>
                        <th class="px-4 py-3">Unit iPhone</th>
                        <th class="px-4 py-3">Jatuh Tempo</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($upcomingReturns as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $item->rental_code }}</td>
                            <td class="px-4 py-3">{{ $item->renter->name }}</td>
                            <td class="px-4 py-3">{{ $item->unit->unit_code }} ({{ $item->unit->model->name }})</td>
                            <td class="px-4 py-3">{{ $item->due_date->format('d M Y') }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $item->status === 'terlambat' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ str_replace('_', ' ', ucfirst($item->status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada transaksi aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection