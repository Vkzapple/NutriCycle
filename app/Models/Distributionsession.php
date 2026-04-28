<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistributionSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_name', 'center_name', 'center_lat', 'center_lng',
        'weight_jumlah_makanan', 'weight_jarak', 'weight_urgensi_penerima',
        'weight_waktu_kadaluarsa', 'weight_kapasitas',
        'lambda_max', 'ci_value', 'cr_passed',
        'pcm_matrix', 'total_donations', 'total_recipients',
        'total_rankings', 'ai_insights',
    ];

    protected $casts = [
        'pcm_matrix'  => 'array',
        'ai_insights' => 'array',
        'cr_passed'   => 'boolean',
        'center_lat'  => 'decimal:7',
        'center_lng'  => 'decimal:7',
    ];

    public function results(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DistributionResult::class, 'session_id')->orderBy('rank');
    }

    public function getWeightsAttribute(): array
    {
        return [
            'jumlah_makanan'   => (float) $this->weight_jumlah_makanan,
            'jarak'            => (float) $this->weight_jarak,
            'urgensi_penerima' => (float) $this->weight_urgensi_penerima,
            'waktu_kadaluarsa' => (float) $this->weight_waktu_kadaluarsa,
            'kapasitas'        => (float) $this->weight_kapasitas,
        ];
    }
}