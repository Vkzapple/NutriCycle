<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodDonation extends Model
{
    use HasFactory;

    protected $fillable = [
        'restaurant_id', 'name', 'jenis_makanan',
        'jumlah_makanan', 'waktu_kadaluarsa', 'expired_at',
        'deskripsi', 'foto', 'status', 'catatan',
    ];

    protected $casts = [
        'jumlah_makanan'   => 'decimal:2',
        'waktu_kadaluarsa' => 'integer',
        'expired_at'       => 'datetime',
    ];

    public function restaurant(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function distributionResults(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DistributionResult::class, 'donation_id');
    }

    public function getIsKritisAttribute(): bool
    {
        return $this->waktu_kadaluarsa <= 6;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'tersedia'    => 'success',
            'dijadwalkan' => 'warning',
            'disalurkan'  => 'info',
            'kadaluarsa'  => 'danger',
            default       => 'secondary',
        };
    }
}