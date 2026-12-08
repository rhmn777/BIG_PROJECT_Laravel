<?php

namespace App\Http\Controllers;

use App\Models\IphoneModel;
use Illuminate\Http\Request;

class IphoneModelController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $models = IphoneModel::when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");

                    if (ctype_digit($search)) {
                        $q->orWhere('storage', 'regexp', "(^|[^0-9]){$search}([^0-9]|$)");
                    }
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('iphone-models.index', compact('models', 'search'));
    }

    public function create()
    {
        return view('iphone-models.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'storage' => ['required', 'string', 'max:30'],
            'daily_price' => ['required', 'integer', 'min:0'],
            'weekly_price' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        IphoneModel::create($validated);

        return redirect()->route('iphone-models.index')
            ->with('success', 'Model iPhone berhasil ditambahkan.');
    }

    public function edit(IphoneModel $iphoneModel)
    {
        return view('iphone-models.edit', compact('iphoneModel'));
    }

    public function update(Request $request, IphoneModel $iphoneModel)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'storage' => ['required', 'string', 'max:30'],
            'daily_price' => ['required', 'integer', 'min:0'],
            'weekly_price' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $iphoneModel->update($validated);

        return redirect()->route('iphone-models.index')
            ->with('success', 'Model iPhone berhasil diperbarui.');
    }

    public function destroy(IphoneModel $iphoneModel)
    {
        if ($iphoneModel->units()->exists()) {
            return back()->with('error', 'Model tidak dapat dihapus karena masih memiliki unit terdaftar.');
        }

        $iphoneModel->delete();

        return redirect()->route('iphone-models.index')
            ->with('success', 'Model iPhone berhasil dihapus.');
    }
}