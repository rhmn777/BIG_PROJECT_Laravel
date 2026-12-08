<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Renter extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'identity_type',
        'identity_number',
        'status',
    ];

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}