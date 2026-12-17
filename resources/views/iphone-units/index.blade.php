@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h1 class="text-xl font-bold">Inventaris Unit iPhone</h1>
        <a href="{{ route('iphone-units.create') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-sm px-4 py-2 rounded-lg">
            + Tambah Unit
        </a>
    </div>

    <form method="GET" action="{{ route('iphone-units.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode unit, IMEI, model, atau status..."
               class="w-full sm:w-80 rounded-lg border-slate-300 text-sm px-3 py-2 border">
        <button type="submit" class="bg-slate-800 text-white text-sm px-4 py-2 rounded-lg">Cari</button>
        @if($search)
            <a href="{{ route('iphone-units.index') }}" class="bg-slate-200 text-slate-700 text-sm px-3 py-2 rounded-lg">Reset</a>
        @endif
    </form>

    @php
        $physicalConditions = [
            'mulus' => 'Mulus',
            'lecet_wajar' => 'Lecet Wajar',
            'perlu_cek' => 'Perlu Cek',
        ];
    @endphp

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="bg-slate-50 border-y border-slate-200 text-slate-600">
                <tr>
                    <th class="px-4 py-3">Kode Unit</th>
                    <th class="px-4 py-3">Model</th>
                    <th class="px-4 py-3">IMEI</th>
                    <th class="px-4 py-3">Warna / BH</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Kondisi Fisik</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($units as $unit)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $unit->unit_code }}</td>
                        <td class="px-4 py-3">{{ $unit->model->name }} ({{ $unit->model->storage }})</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $unit->imei }}</td>
                        <td class="px-4 py-3">{{ $unit->color }} • {{ $unit->battery_health }}%</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $unit->status === 'tersedia' ? 'bg-emerald-100 text-emerald-700' : ($unit->status === 'disewa' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-700') }}">
                                {{ ucfirst($unit->status) }}
                            </span>
                        </td>

                        {{-- Kolom Kondisi Fisik --}}
                        <td class="px-4 py-3">
                            {{ $physicalConditions[$unit->physical_condition] ?? ucfirst(str_replace('_', ' ', (string) $unit->physical_condition)) ?: '-' }}
                        </td>

                        {{-- Kolom Aksi --}}
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('iphone-units.edit', $unit) }}" class="text-amber-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('iphone-units.destroy', $unit) }}" method="POST" class="inline" onsubmit="return confirm('Hapus unit ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-slate-500">Data unit tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $units->links() }}</div>
</div>
@endsection
