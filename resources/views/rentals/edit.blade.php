@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow-sm border border-slate-200 p-6">
    <h1 class="text-xl font-bold mb-1">Proses / Edit Transaksi {{ $rental->rental_code }}</h1>
    <p class="text-xs text-slate-500 mb-4">
        Penyewa: <strong>{{ $rental->renter->name }}</strong> | Unit: <strong>{{ $rental->unit->unit_code }} ({{ $rental->unit->model->name }})</strong>
    </p>

    <form action="{{ route('rentals.update', $rental) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Batas Tanggal Kembali</label>
                <input type="date" name="due_date" value="{{ old('due_date', $rental->due_date->toDateString()) }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Dikembalikan Aktual</label>
                <input type="date" name="returned_date" value="{{ old('returned_date', optional($rental->returned_date)->toDateString()) }}" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Denda Keterlambatan (Rp)</label>
                <input type="number" name="late_fee" min="0" value="{{ old('late_fee', $rental->late_fee) }}" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Status Transaksi</label>
                <select name="status" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                    <option value="sedang_disewa" {{ old('status', $rental->status) === 'sedang_disewa' ? 'selected' : '' }}>Sedang Disewa</option>
                    <option value="terlambat" {{ old('status', $rental->status) === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="selesai" {{ old('status', $rental->status) === 'selesai' ? 'selected' : '' }}>Selesai (Unit Kembali)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Catatan Kondisi Pengembalian</label>
            <textarea name="return_notes" rows="2" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">{{ old('return_notes', $rental->return_notes) }}</textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('rentals.index') }}" class="px-4 py-2 rounded-lg bg-slate-200 text-sm">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-sky-600 text-white text-sm font-medium">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection