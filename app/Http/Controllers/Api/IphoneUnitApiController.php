<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IphoneUnit;
use Illuminate\Http\Request;

class IphoneUnitApiController extends Controller
{
    public function available(Request $request)
    {
        $q = $request->query('q');

        $units = IphoneUnit::with('model')
            ->where('status', 'tersedia')
            ->when($q, function ($query, $q) {
                $query->where('unit_code', 'like', "%{$q}%")
                      ->orWhere('imei', 'like', "%{$q}%")
                      ->orWhereHas('model', fn ($m) => $m->where('name', 'like', "%{$q}%"));
            })
            ->orderBy('unit_code')
            ->get();

        return response()->json([
            'data' => $units,
        ]);
    }
}