<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistributionResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id', 'donation_id', 'recipient_id',
        'norm_jumlah_makanan', 'norm_wilayah', 'norm_urgensi_penerima',
        'norm_waktu_kadaluarsa', 'norm_kapasitas',
        'y_score', 'rank', 'kategori_distribusi',
        'wilayah_score', 'wilayah_label',
        'jumlah_makanan', 'waktu_kadaluarsa', 'urgensi_penerima', 'kapasitas',
        'status_distribusi', 'distributed_at', 'catatan',
    ];

    protected $casts = [
        'rank'             => 'integer',
        'y_score'          => 'decimal:6',
        'wilayah_score'    => 'integer',
        'jumlah_makanan'   => 'decimal:2',
        'waktu_kadaluarsa' => 'integer',
        'urgensi_penerima' => 'integer',
        'kapasitas'        => 'integer',
        'distributed_at'   => 'datetime',
    ];

    public function session(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(DistributionSession::class, 'session_id');
    }

    public function donation(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(FoodDonation::class, 'donation_id');
    }

    public function recipient(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Recipient::class);
    }

    public function getKategoriBadgeAttribute(): string
    {
        return match ($this->kategori_distribusi) {
            'Prioritas Utama'    => 'danger',
            'Prioritas Menengah' => 'warning',
            'Prioritas Rendah'   => 'success',
            default              => 'secondary',
        };
    }
}