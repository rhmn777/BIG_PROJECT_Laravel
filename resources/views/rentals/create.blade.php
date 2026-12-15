@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow-sm border border-slate-200 p-6">
    <h1 class="text-xl font-bold mb-4">Buat Transaksi Sewa iPhone</h1>

    <form action="{{ route('rentals.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Penyewa</label>
            <select name="renter_id" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                <option value="">-- Pilih Penyewa Aktif --</option>
                @foreach($renters as $renter)
                    <option value="{{ $renter->id }}">{{ $renter->name }} ({{ $renter->phone }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Unit iPhone Tersedia</label>
            <select name="iphone_unit_id" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                <option value="">-- Pilih Unit Tersedia --</option>
                @foreach($units as $unit)
                    <option value="{{ $unit->id }}">
                        {{ $unit->unit_code }} - {{ $unit->model->name }} ({{ $unit->model->storage }}) | Rp {{ number_format($unit->model->daily_price, 0, ',', '.') }}/hari
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Mulai Sewa</label>
                <input type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Rencana Tanggal Kembali</label>
                <input type="date" name="due_date" value="{{ old('due_date', now()->addDay()->toDateString()) }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Catatan Kondisi Awal</label>
            <textarea name="return_notes" rows="2" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">{{ old('return_notes') }}</textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('rentals.index') }}" class="px-4 py-2 rounded-lg bg-slate-200 text-sm">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-sky-600 text-white text-sm font-medium">Simpan Transaksi</button>
        </div>
    </form>
</div>
@endsection