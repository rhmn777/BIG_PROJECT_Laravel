<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_code',
        'renter_id',
        'iphone_unit_id',
        'start_date',
        'due_date',
        'returned_date',
        'rental_days',
        'daily_rate_snapshot',
        'late_fee',
        'fine_settled',
        'total_amount',
        'status',
        'return_notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'due_date' => 'date',
            'returned_date' => 'date',
            'rental_days' => 'integer',
            'daily_rate_snapshot' => 'integer',
            'late_fee' => 'integer',
            'fine_settled' => 'boolean',
            'total_amount' => 'integer',
        ];
    }

    public function renter(): BelongsTo
    {
        return $this->belongsTo(Renter::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(IphoneUnit::class, 'iphone_unit_id');
    }
}