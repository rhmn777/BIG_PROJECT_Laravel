@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <h1 class="text-xl font-bold">Data Model & Tarif Sewa iPhone</h1>
        <a href="{{ route('iphone-models.create') }}" class="bg-sky-600 hover:bg-sky-700 text-white text-sm px-4 py-2 rounded-lg">
            + Tambah Model
        </a>
    </div>

    <form method="GET" action="{{ route('iphone-models.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama model atau kapasitas..."
               class="w-full sm:w-80 rounded-lg border-slate-300 text-sm px-3 py-2 border">
        <button type="submit" class="bg-slate-800 text-white text-sm px-4 py-2 rounded-lg">Cari</button>
        @if($search)
            <a href="{{ route('iphone-models.index') }}" class="bg-slate-200 text-slate-700 text-sm px-3 py-2 rounded-lg">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="bg-slate-50 border-y border-slate-200 text-slate-600">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Model iPhone</th>
                    <th class="px-4 py-3">Storage</th>
                    <th class="px-4 py-3">Tarif Harian</th>
                    <th class="px-4 py-3">Tarif Mingguan</th>
                    <th class="px-4 py-3">Kelengkapan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($models as $index => $model)
                    <tr>
                        <td class="px-4 py-3">{{ $models->firstItem() + $index }}</td>
                        <td class="px-4 py-3 font-medium">{{ $model->name }}</td>
                        <td class="px-4 py-3">{{ $model->storage }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($model->daily_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $model->weekly_price ? 'Rp ' . number_format($model->weekly_price, 0, ',', '.') : '-' }}</td>
                        <td class="px-4 py-3">{{ $model->description }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('iphone-models.edit', $model) }}" class="text-amber-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('iphone-models.destroy', $model) }}" method="POST" class="inline" onsubmit="return confirm('Hapus model ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-slate-500">Data model tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $models->links() }}</div>
</div>
@endsection