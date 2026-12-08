<?php

namespace App\Http\Controllers;

use App\Models\IphoneModel;
use App\Models\IphoneUnit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IphoneUnitController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $units = IphoneUnit::with('model')
            ->when($search, function ($query, $search) {
                $query->where('unit_code', 'like', "%{$search}%")
                      ->orWhere('imei', 'like', "%{$search}%")
                      ->orWhere('color', 'like', "%{$search}%")
                      ->orWhere('status', 'like', "%{$search}%")
                      ->orWhereHas('model', fn ($q) => $q->where('name', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('iphone-units.index', compact('units', 'search'));
    }

    public function create()
    {
        $models = IphoneModel::orderBy('name')->get();
        return view('iphone-units.create', compact('models'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'iphone_model_id' => ['required', 'exists:iphone_models,id'],
            'unit_code' => ['required', 'string', 'max:30', 'unique:iphone_units,unit_code'],
            'imei' => ['required', 'string', 'max:30', 'unique:iphone_units,imei'],
            'color' => ['required', 'string', 'max:40'],
            'battery_health' => ['required', 'integer', 'min:1', 'max:100'],
            'physical_condition' => ['required', Rule::in(['mulus', 'lecet_wajar', 'perlu_cek'])],
            'status' => ['required', Rule::in(['tersedia', 'disewa', 'perawatan'])],
            'notes' => ['nullable', 'string'],
        ]);

        IphoneUnit::create($validated);

        return redirect()->route('iphone-units.index')
            ->with('success', 'Unit iPhone berhasil ditambahkan.');
    }

    public function edit(IphoneUnit $iphoneUnit)
    {
        $models = IphoneModel::orderBy('name')->get();
        return view('iphone-units.edit', compact('iphoneUnit', 'models'));
    }

    public function update(Request $request, IphoneUnit $iphoneUnit)
    {
        $validated = $request->validate([
            'iphone_model_id' => ['required', 'exists:iphone_models,id'],
            'unit_code' => ['required', 'string', 'max:30', Rule::unique('iphone_units', 'unit_code')->ignore($iphoneUnit->id)],
            'imei' => ['required', 'string', 'max:30', Rule::unique('iphone_units', 'imei')->ignore($iphoneUnit->id)],
            'color' => ['required', 'string', 'max:40'],
            'battery_health' => ['required', 'integer', 'min:1', 'max:100'],
            'physical_condition' => ['required', Rule::in(['mulus', 'lecet_wajar', 'perlu_cek'])],
            'status' => ['required', Rule::in(['tersedia', 'disewa', 'perawatan'])],
            'notes' => ['nullable', 'string'],
        ]);

        $iphoneUnit->update($validated);

        return redirect()->route('iphone-units.index')
            ->with('success', 'Unit iPhone berhasil diperbarui.');
    }

    public function destroy(IphoneUnit $iphoneUnit)
    {
        if ($iphoneUnit->rentals()->exists()) {
            return back()->with('error', 'Unit tidak dapat dihapus karena memiliki riwayat sewa.');
        }

        $iphoneUnit->delete();

        return redirect()->route('iphone-units.index')
            ->with('success', 'Unit iPhone berhasil dihapus.');
    }
}