<?php

namespace App\Http\Controllers;

use App\Models\IphoneUnit;
use App\Models\Rental;
use App\Models\Renter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $rentals = Rental::with(['renter', 'unit.model'])
            ->when($search, function ($query, $search) {
                $query->where('rental_code', 'like', "%{$search}%")
                      ->orWhere('status', 'like', "%{$search}%")
                      ->orWhereHas('renter', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                      ->orWhereHas('unit', fn ($q) => $q->where('unit_code', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('rentals.index', compact('rentals', 'search'));
    }

    public function create()
    {
        $renters = Renter::where('status', 'aktif')->orderBy('name')->get();
        $units = IphoneUnit::with('model')->where('status', 'tersedia')->orderBy('unit_code')->get();

        return view('rentals.create', compact('renters', 'units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'renter_id' => ['required', 'exists:renters,id'],
            'iphone_unit_id' => ['required', 'exists:iphone_units,id'],
            'start_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:start_date'],
            'late_fee' => ['nullable', 'integer', 'min:0'],
            'return_notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $unit = IphoneUnit::with('model')->lockForUpdate()->findOrFail($validated['iphone_unit_id']);

            $start = Carbon::parse($validated['start_date']);
            $due = Carbon::parse($validated['due_date']);
            $days = max(1, $start->diffInDays($due));
            $rate = $unit->model->daily_price;
            $lateFee = (int) ($validated['late_fee'] ?? 0);

            Rental::create([
                'rental_code' => 'RNT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                'renter_id' => $validated['renter_id'],
                'iphone_unit_id' => $unit->id,
                'start_date' => $start->toDateString(),
                'due_date' => $due->toDateString(),
                'rental_days' => $days,
                'daily_rate_snapshot' => $rate,
                'late_fee' => $lateFee,
                'fine_settled' => false,
                'total_amount' => ($days * $rate) + $lateFee,
                'status' => 'sedang_disewa',
                'return_notes' => $validated['return_notes'] ?? null,
            ]);

            $unit->update(['status' => 'disewa']);
        });

        return redirect()->route('rentals.index')
            ->with('success', 'Transaksi sewa berhasil dibuat dan status unit berubah menjadi disewa.');
    }

    public function edit(Rental $rental)
    {
        $rental->load(['renter', 'unit.model']);
        return view('rentals.edit', compact('rental'));
    }

    public function update(Request $request, Rental $rental)
    {
        $validated = $request->validate([
            'due_date' => ['required', 'date', 'after_or_equal:' . $rental->start_date->toDateString()],
            'returned_date' => ['nullable', 'date'],
            'late_fee' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['sedang_disewa', 'selesai', 'terlambat'])],
            'return_notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $rental) {
            $start = Carbon::parse($rental->start_date);
            $due = Carbon::parse($validated['due_date']);
            $days = max(1, $start->diffInDays($due));
            $lateFee = (int) ($validated['late_fee'] ?? 0);

            $fineSettled = $lateFee === 0
                ? false
                : ($lateFee === (int) $rental->late_fee ? (bool) $rental->fine_settled : false);

            $rental->update([
                'due_date' => $due->toDateString(),
                'returned_date' => $validated['returned_date'] ?? ($validated['status'] === 'selesai' ? now()->toDateString() : null),
                'rental_days' => $days,
                'late_fee' => $lateFee,
                'fine_settled' => $fineSettled,
                'total_amount' => ($days * $rental->daily_rate_snapshot) + $lateFee,
                'status' => $validated['status'],
                'return_notes' => $validated['return_notes'] ?? null,
            ]);

            if ($validated['status'] === 'selesai') {
                $rental->unit()->update(['status' => 'tersedia']);
            } else {
                $rental->unit()->update(['status' => 'disewa']);
            }
        });

        return redirect()->route('rentals.index')
            ->with('success', 'Transaksi sewa berhasil diperbarui.');
    }

    public function settleFine(Rental $rental)
    {
        if ($rental->late_fee > 0 && ! $rental->fine_settled) {
            $rental->update(['fine_settled' => true]);
        }

        return redirect()->route('rentals.index')
            ->with('success', 'Denda telah ditandai selesai dan masuk ke total pendapatan.');
    }

    public function destroy(Rental $rental)
    {
        DB::transaction(function () use ($rental) {
            if ($rental->status !== 'selesai') {
                $rental->unit()->update(['status' => 'tersedia']);
            }
            $rental->delete();
        });

        return redirect()->route('rentals.index')
            ->with('success', 'Transaksi sewa berhasil dihapus.');
    }
}
