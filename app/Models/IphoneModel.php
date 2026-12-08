<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IphoneModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'storage',
        'daily_price',
        'weekly_price',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'daily_price' => 'integer',
            'weekly_price' => 'integer',
        ];
    }

    public function units(): HasMany
    {
        return $this->hasMany(IphoneUnit::class);
    }
}