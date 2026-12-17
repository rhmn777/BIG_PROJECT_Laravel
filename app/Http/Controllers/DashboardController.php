<?php

namespace App\Http\Controllers;

use App\Models\IphoneUnit;
use App\Models\Rental;
use App\Models\Renter;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUnits = IphoneUnit::count();
        $availableUnits = IphoneUnit::where('status', 'tersedia')->count();
        $rentedUnits = IphoneUnit::where('status', 'disewa')->count();
        $activeRenters = Renter::where('status', 'aktif')->count();
        $activeRentalsCount = Rental::whereIn('status', ['sedang_disewa', 'terlambat'])->count();

        $rentalRevenue = (int) Rental::sum(DB::raw('rental_days * daily_rate_snapshot'));
        $settledFineRevenue = (int) Rental::where('fine_settled', true)->sum('late_fee');
        $totalRevenue = $rentalRevenue + $settledFineRevenue;

        $upcomingReturns = Rental::with(['renter', 'unit.model'])
            ->whereIn('status', ['sedang_disewa', 'terlambat'])
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalUnits',
            'availableUnits',
            'rentedUnits',
            'activeRenters',
            'activeRentalsCount',
            'totalRevenue',
            'upcomingReturns'
        ));
    }
}
