<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IphoneUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'iphone_model_id',
        'unit_code',
        'imei',
        'color',
        'battery_health',
        'physical_condition',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'battery_health' => 'integer',
        ];
    }

    public function model(): BelongsTo
    {
        return $this->belongsTo(IphoneModel::class, 'iphone_model_id');
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}