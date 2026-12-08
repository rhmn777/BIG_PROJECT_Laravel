@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow-sm border border-slate-200 p-6">
    <h1 class="text-xl font-bold mb-4">Edit Unit iPhone</h1>

    <form action="{{ route('iphone-units.update', $iphoneUnit) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Model iPhone</label>
            <select name="iphone_model_id" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                @foreach($models as $model)
                    <option value="{{ $model->id }}" {{ old('iphone_model_id', $iphoneUnit->iphone_model_id) == $model->id ? 'selected' : '' }}>
                        {{ $model->name }} - {{ $model->storage }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Kode Unit</label>
                <input type="text" name="unit_code" value="{{ old('unit_code', $iphoneUnit->unit_code) }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nomor IMEI</label>
                <input type="text" name="imei" value="{{ old('imei', $iphoneUnit->imei) }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Warna</label>
                <input type="text" name="color" value="{{ old('color', $iphoneUnit->color) }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Battery Health (%)</label>
                <input type="number" name="battery_health" min="1" max="100" value="{{ old('battery_health', $iphoneUnit->battery_health) }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Kondisi Fisik</label>
                <select name="physical_condition" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                    @foreach(['mulus' => 'Mulus', 'lecet_wajar' => 'Lecet Wajar', 'perlu_cek' => 'Perlu Cek'] as $val => $label)
                        <option value="{{ $val }}" {{ old('physical_condition', $iphoneUnit->physical_condition) === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Status Ketersediaan</label>
                <select name="status" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                    @foreach(['tersedia' => 'Tersedia', 'disewa' => 'Disewa', 'perawatan' => 'Perawatan'] as $val => $label)
                        <option value="{{ $val }}" {{ old('status', $iphoneUnit->status) === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Catatan Unit</label>
            <textarea name="notes" rows="2" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">{{ old('notes', $iphoneUnit->notes) }}</textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('iphone-units.index') }}" class="px-4 py-2 rounded-lg bg-slate-200 text-sm">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-sky-600 text-white text-sm font-medium">Perbarui</button>
        </div>
    </form>
</div>
@endsection