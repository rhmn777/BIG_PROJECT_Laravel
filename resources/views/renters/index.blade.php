@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h1 class="text-xl font-bold">Data Penyewa</h1>
        <a href="{{ route('renters.create') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-sm px-4 py-2 rounded-lg">
            + Tambah Penyewa
        </a>
    </div>

    <form method="GET" action="{{ route('renters.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, no. HP, atau nomor identitas..."
               class="w-full sm:w-80 rounded-lg border-slate-300 text-sm px-3 py-2 border">
        <button type="submit" class="bg-slate-800 text-white text-sm px-4 py-2 rounded-lg">Cari</button>
        @if($search)
            <a href="{{ route('renters.index') }}" class="bg-slate-200 text-slate-700 text-sm px-3 py-2 rounded-lg">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="bg-slate-50 border-y border-slate-200 text-slate-600">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">No. HP / WA</th>
                    <th class="px-4 py-3">Identitas</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($renters as $renter)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $renter->name }}</td>
                        <td class="px-4 py-3">{{ $renter->phone }}</td>
                        <td class="px-4 py-3">{{ $renter->identity_type }} - {{ $renter->identity_number }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $renter->status === 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ ucfirst($renter->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('renters.edit', $renter) }}" class="text-amber-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('renters.destroy', $renter) }}" method="POST" class="inline" onsubmit="return confirm('Hapus penyewa ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">Data penyewa tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $renters->links() }}</div>
</div>
@endsection