@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow-sm border border-slate-200 p-6">
    <h1 class="text-xl font-bold mb-4">Edit Model iPhone</h1>

    <form action="{{ route('iphone-models.update', $iphoneModel) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Nama Model</label>
            <input type="text" name="name" value="{{ old('name', $iphoneModel->name) }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Kapasitas Penyimpanan</label>
            <input type="text" name="storage" value="{{ old('storage', $iphoneModel->storage) }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tarif Harian (Rp)</label>
                <input type="number" name="daily_price" value="{{ old('daily_price', $iphoneModel->daily_price) }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tarif Mingguan (Opsional)</label>
                <input type="number" name="weekly_price" value="{{ old('weekly_price', $iphoneModel->weekly_price) }}" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Deskripsi Kelengkapan</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">{{ old('description', $iphoneModel->description) }}</textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('iphone-models.index') }}" class="px-4 py-2 rounded-lg bg-slate-200 text-sm">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-sky-600 text-white text-sm font-medium">Perbarui</button>
        </div>
    </form>
</div>
@endsection