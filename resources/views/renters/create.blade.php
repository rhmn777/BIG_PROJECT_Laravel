@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow-sm border border-slate-200 p-6">
    <h1 class="text-xl font-bold mb-4">Tambah Data Penyewa</h1>

    <form action="{{ route('renters.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">No. HP / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Email (Opsional)</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Jenis Identitas</label>
                <select name="identity_type" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                    <option value="KTP">KTP</option>
                    <option value="SIM">SIM</option>
                    <option value="KTM">KTM</option>
                    <option value="PASPOR">PASPOR</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nomor Identitas</label>
                <input type="text" name="identity_number" value="{{ old('identity_number') }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Alamat Domisili</label>
            <textarea name="address" rows="2" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">{{ old('address') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Status</label>
            <select name="status" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                <option value="aktif">Aktif</option>
                <option value="diblokir">Diblokir</option>
            </select>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('renters.index') }}" class="px-4 py-2 rounded-lg bg-slate-200 text-sm">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-sky-600 text-white text-sm font-medium">Simpan</button>
        </div>
    </form>
</div>
@endsection