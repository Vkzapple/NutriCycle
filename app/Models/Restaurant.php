<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'owner_name', 'phone', 'email', 'address',
        'kecamatan', 'kota',     
        'jenis_usaha', 'status',
    ];

    public function donations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(FoodDonation::class);
    }

    public function users(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(User::class);
    }

    public function getTotalMakananAttribute(): float
    {
        return (float) $this->donations()->where('status', 'tersedia')->sum('jumlah_makanan');
    }
}