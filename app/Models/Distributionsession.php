<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistributionSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_name',
        'weight_jumlah_makanan', 'weight_wilayah', 'weight_urgensi_penerima',
        'weight_waktu_kadaluarsa', 'weight_kapasitas',
        'lambda_max', 'ci_value', 'cr_value', 'cr_passed',
        'total_donations', 'total_recipients', 'total_rankings', 'ai_insights',
    ];

    protected $casts = [
        'ai_insights' => 'array',
        'cr_passed'   => 'boolean',
    ];

    public function results(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DistributionResult::class, 'session_id')->orderBy('rank');
    }

    public function getWeightsAttribute(): array
    {
        return [
            'jumlah_makanan'   => (float) $this->weight_jumlah_makanan,
            'wilayah'          => (float) $this->weight_wilayah,
            'urgensi_penerima' => (float) $this->weight_urgensi_penerima,
            'waktu_kadaluarsa' => (float) $this->weight_waktu_kadaluarsa,
            'kapasitas'        => (float) $this->weight_kapasitas,
        ];
    }
}