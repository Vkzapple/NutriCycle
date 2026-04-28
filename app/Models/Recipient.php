<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'pic_name', 'phone', 'email', 'address',
        'latitude', 'longitude', 'jenis_penerima',
        'urgensi_penerima', 'kapasitas', 'jumlah_penerima',
        'catatan', 'status',
    ];

    protected $casts = [
        'latitude'         => 'decimal:7',
        'longitude'        => 'decimal:7',
        'urgensi_penerima' => 'integer',
        'kapasitas'        => 'integer',
        'jumlah_penerima'  => 'integer',
    ];

    public function distributionResults(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DistributionResult::class);
    }

    public function users(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(User::class);
    }

    public function getLabelUrgensiAttribute(): string
    {
        return match ($this->urgensi_penerima) {
            5 => 'Sangat Mendesak',
            4 => 'Mendesak',
            3 => 'Sedang',
            2 => 'Rendah',
            1 => 'Sangat Rendah',
            default => 'Tidak Diketahui',
        };
    }

    public function getLabelKapasitasAttribute(): string
    {
        return match ($this->kapasitas) {
            5 => 'Sangat Besar',
            4 => 'Besar',
            3 => 'Sedang',
            2 => 'Kecil',
            1 => 'Sangat Kecil',
            default => 'Tidak Diketahui',
        };
    }
}