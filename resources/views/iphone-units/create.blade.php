@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow-sm border border-slate-200 p-6">
    <h1 class="text-xl font-bold mb-4">Tambah Unit iPhone</h1>

    <form action="{{ route('iphone-units.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Model iPhone</label>
            <select name="iphone_model_id" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                <option value="">-- Pilih Model --</option>
                @foreach($models as $model)
                    <option value="{{ $model->id }}" {{ old('iphone_model_id') == $model->id ? 'selected' : '' }}>
                        {{ $model->name }} - {{ $model->storage }} (Rp {{ number_format($model->daily_price, 0, ',', '.') }}/hari)
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Kode Unit</label>
                <input type="text" name="unit_code" value="{{ old('unit_code') }}" placeholder="IP14P-01" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nomor IMEI</label>
                <input type="text" name="imei" value="{{ old('imei') }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Warna</label>
                <input type="text" name="color" value="{{ old('color') }}" placeholder="Deep Purple" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Battery Health (%)</label>
                <input type="number" name="battery_health" min="1" max="100" value="{{ old('battery_health', 95) }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Kondisi Fisik</label>
                <select name="physical_condition" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                    <option value="mulus">Mulus</option>
                    <option value="lecet_wajar">Lecet Wajar</option>
                    <option value="perlu_cek">Perlu Cek</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Status Ketersediaan</label>
                <select name="status" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                    <option value="tersedia">Tersedia</option>
                    <option value="disewa">Disewa</option>
                    <option value="perawatan">Perawatan</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Catatan Unit</label>
            <textarea name="notes" rows="2" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">{{ old('notes') }}</textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('iphone-units.index') }}" class="px-4 py-2 rounded-lg bg-slate-200 text-sm">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-sky-600 text-white text-sm font-medium">Simpan</button>
        </div>
    </form>
</div>
@endsection