@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h1 class="text-xl font-bold">Transaksi Sewa & Pengembalian</h1>
        <a href="{{ route('rentals.create') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-sm px-4 py-2 rounded-lg">
            + Buat Transaksi Sewa
        </a>
    </div>

    <form method="GET" action="{{ route('rentals.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode sewa, penyewa, kode unit, atau status..."
               class="w-full sm:w-80 rounded-lg border-slate-300 text-sm px-3 py-2 border">
        <button type="submit" class="bg-slate-800 text-white text-sm px-4 py-2 rounded-lg">Cari</button>
        @if($search)
            <a href="{{ route('rentals.index') }}" class="bg-slate-200 text-slate-700 text-sm px-3 py-2 rounded-lg">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="bg-slate-50 border-y border-slate-200 text-slate-600">
                <tr>
                    <th class="px-4 py-3">Kode Sewa</th>
                    <th class="px-4 py-3">Penyewa</th>
                    <th class="px-4 py-3">Unit iPhone</th>
                    <th class="px-4 py-3">Periode</th>
                    <th class="px-4 py-3">Total Biaya</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($rentals as $rental)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $rental->rental_code }}</td>
                        <td class="px-4 py-3">{{ $rental->renter->name }}</td>
                        <td class="px-4 py-3">{{ $rental->unit->unit_code }} ({{ $rental->unit->model->name }})</td>
                        <td class="px-4 py-3 text-xs">
                            {{ $rental->start_date->format('d/m/Y') }} - {{ $rental->due_date->format('d/m/Y') }}
                            <span class="block text-slate-500">({{ $rental->rental_days }} hari)</span>
                        </td>
                        <td class="px-4 py-3 font-medium">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $rental->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' : ($rental->status === 'terlambat' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ str_replace('_', ' ', ucfirst($rental->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            @if($rental->late_fee > 0 && ! $rental->fine_settled)
                                <form action="{{ route('rentals.settleFine', $rental) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-emerald-600 hover:underline font-medium">Selesai</button>
                                </form>
                            @endif
                            <a href="{{ route('rentals.edit', $rental) }}" class="text-amber-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('rentals.destroy', $rental) }}" method="POST" class="inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-slate-500">Belum ada data transaksi sewa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $rentals->links() }}</div>
</div>
@endsection
