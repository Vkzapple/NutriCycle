<?php

namespace App\Services;

use App\Models\DistributionSession;
use App\Models\DistributionResult;
use App\Models\FoodDonation;
use App\Models\Recipient;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NutriCycleService
{
    const DEFAULT_WEIGHTS = [
        'jumlah_makanan'   => 0.2636,
        'wilayah'          => 0.1142,  // Ganti jarak GPS → kesamaan wilayah/kecamatan
        'urgensi_penerima' => 0.3364,
        'waktu_kadaluarsa' => 0.1720,
        'kapasitas'        => 0.0938,
    ];

    const DEFAULT_LAMBDA_MAX = 5.1197;
    const DEFAULT_CI         = 0.0299;
    const DEFAULT_CR         = 0.0267; // < 0.10 ✓

    private function hitungWilayahScore(FoodDonation $d, Recipient $r): int
    {
        $rKec = strtolower(trim($r->kecamatan ?? ''));
        $rKot = strtolower(trim($r->kota      ?? ''));

        $dKec = strtolower(trim($d->restaurant?->kecamatan ?? ''));
        $dKot = strtolower(trim($d->restaurant?->kota      ?? ''));

        if ($rKec && $dKec && $rKec === $dKec) return 1; // Sama kecamatan
        if ($rKot && $dKot && $rKot === $dKot) return 2; // Sama kota, beda kecamatan
        return 3;                                          // Beda kota
    }

    private function normalisasi(array $matrix): array
    {
        $n    = count($matrix);
        $keys = array_keys($matrix[0]);
        $norm = [];

        foreach ($keys as $k) {
            $sumSq = array_sum(array_map(fn($row) => $row[$k] ** 2, $matrix));
            $denom = $sumSq > 0 ? sqrt($sumSq) : 1;
            for ($i = 0; $i < $n; $i++) {
                $norm[$i][$k] = $matrix[$i][$k] / $denom;
            }
        }
        return $norm;
    }


    private function hitungYScore(array $normRow): float
    {
        $w = self::DEFAULT_WEIGHTS;

        $benefit = ($w['jumlah_makanan']   * $normRow['jumlah_makanan'])
                 + ($w['urgensi_penerima'] * $normRow['urgensi_penerima'])
                 + ($w['kapasitas']        * $normRow['kapasitas']);

        $cost    = ($w['wilayah']          * $normRow['wilayah'])
                 + ($w['waktu_kadaluarsa'] * $normRow['waktu_kadaluarsa']);

        return round($benefit - $cost, 6);
    }

    private function kategori(float $y, float $max, float $min): string
    {
        $range = $max - $min;
        if ($range == 0) return 'Prioritas Menengah';
        $pct = ($y - $min) / $range;
        if ($pct >= 0.66) return 'Prioritas Utama';
        if ($pct >= 0.33) return 'Prioritas Menengah';
        return 'Prioritas Rendah';
    }

    private function generateInsights(array $rankings, $donations, $recipients): array
    {
        $insights = [];

        $kritis = $donations->filter(fn($d) => $d->waktu_kadaluarsa <= 6)->count();
        if ($kritis > 0) {
            $insights[] = [
                'type'    => 'warning',
                'title'   => "⚠ {$kritis} Donasi Kritis Terdeteksi",
                'message' => "Ada {$kritis} donasi dengan waktu kadaluarsa ≤ 6 jam. Prioritaskan distribusi segera ke penerima dengan urgensi tertinggi.",
            ];
        }

        $top = $rankings[0] ?? null;
        if ($top) {
            $insights[] = [
                'type'    => 'success',
                'title'   => "✓ Distribusi Prioritas Utama",
                'message' => "Pasangan terbaik: \"{$top['donation_name']}\" → \"{$top['recipient_name']}\" (Y-Score: {$top['y_score']}). Segera eksekusi distribusi ini.",
            ];
        }

        $urgensitinggi = $recipients->filter(fn($r) => $r->urgensi_penerima >= 4)->count();
        if ($urgensitinggi > 0) {
            $insights[] = [
                'type'    => 'info',
                'title'   => "{$urgensitinggi} Penerima Urgensi Tinggi",
                'message' => "{$urgensitinggi} penerima dengan urgensi ≥ 4/5. Pastikan mereka masuk dalam antrian distribusi hari ini.",
            ];
        }

        $samaKec = array_filter($rankings, fn($r) => ($r['wilayah_score'] ?? 3) === 1);
        if (count($samaKec) > 0) {
            $insights[] = [
                'type'    => 'impact',
                'title'   => count($samaKec) . " Distribusi Satu Kecamatan",
                'message' => "Ada " . count($samaKec) . " pasangan donasi-penerima di kecamatan yang sama — efisiensi tinggi, biaya transportasi minimal.",
            ];
        }

        return $insights;
    }

    /**
     * @param  string|null $sessionName Nama sesi (opsional)
     * @return DistributionSession
     */
    public function runDistribution(?string $sessionName = null): DistributionSession
    {
        $donations  = FoodDonation::with('restaurant')->where('status', 'tersedia')->get();
        $recipients = Recipient::where('status', 'aktif')->get();

        if ($donations->isEmpty()) {
            throw new \Exception('Tidak ada donasi makanan yang tersedia. Tambahkan data donasi terlebih dahulu.');
        }
        if ($recipients->isEmpty()) {
            throw new \Exception('Tidak ada penerima aktif. Tambahkan data penerima terlebih dahulu.');
        }

        $matrix   = [];
        $pairMeta = [];

        foreach ($donations as $d) {
            foreach ($recipients as $r) {
                $wilayahScore = $this->hitungWilayahScore($d, $r);

                $matrix[] = [
                    'jumlah_makanan'   => (float) $d->jumlah_makanan,
                    'wilayah'          => (float) $wilayahScore,
                    'urgensi_penerima' => (float) $r->urgensi_penerima,
                    'waktu_kadaluarsa' => (float) $d->waktu_kadaluarsa,
                    'kapasitas'        => (float) $r->kapasitas,
                ];

                $pairMeta[] = [
                    'donation_id'   => $d->id,
                    'donation_name' => $d->name,
                    'restaurant_name' => $d->restaurant?->name,
                    'jenis_makanan' => $d->jenis_makanan,
                    'recipient_id'  => $r->id,
                    'recipient_name'=> $r->name,
                    'jenis_penerima'=> $r->jenis_penerima,
                    'wilayah_score' => $wilayahScore,
                    'wilayah_label' => match($wilayahScore) {
                        1 => 'Sama Kecamatan',
                        2 => 'Sama Kota',
                        default => 'Beda Kota',
                    },
                ];
            }
        }

        $norm = $this->normalisasi($matrix);

        $rankings = [];
        foreach ($norm as $i => $normRow) {
            $y = $this->hitungYScore($normRow);
            $rankings[] = array_merge($pairMeta[$i], [
                'y_score'   => $y,
                'normalized'=> $normRow,
                'jumlah_makanan'   => $matrix[$i]['jumlah_makanan'],
                'waktu_kadaluarsa' => (int) $matrix[$i]['waktu_kadaluarsa'],
                'urgensi_penerima' => (int) $matrix[$i]['urgensi_penerima'],
                'kapasitas'        => (int) $matrix[$i]['kapasitas'],
            ]);
        }

        usort($rankings, fn($a, $b) => $b['y_score'] <=> $a['y_score']);

        $maxY = $rankings[0]['y_score'];
        $minY = end($rankings)['y_score'];
        foreach ($rankings as $i => &$row) {
            $row['rank']               = $i + 1;
            $row['kategori_distribusi'] = $this->kategori($row['y_score'], $maxY, $minY);
        }
        unset($row);

        $insights = $this->generateInsights($rankings, $donations, $recipients);

        return DB::transaction(function () use ($rankings, $insights, $sessionName, $donations, $recipients) {
            $w = self::DEFAULT_WEIGHTS;

            $session = DistributionSession::create([
                'session_name'            => $sessionName ?? 'Distribusi ' . now()->format('d/m/Y H:i'),
                'weight_jumlah_makanan'   => $w['jumlah_makanan'],
                'weight_wilayah'          => $w['wilayah'],
                'weight_urgensi_penerima' => $w['urgensi_penerima'],
                'weight_waktu_kadaluarsa' => $w['waktu_kadaluarsa'],
                'weight_kapasitas'        => $w['kapasitas'],
                'lambda_max'              => self::DEFAULT_LAMBDA_MAX,
                'ci_value'                => self::DEFAULT_CI,
                'cr_value'                => self::DEFAULT_CR,
                'cr_passed'               => true,
                'total_donations'         => $donations->count(),
                'total_recipients'        => $recipients->count(),
                'total_rankings'          => count($rankings),
                'ai_insights'             => $insights,
            ]);

            foreach ($rankings as $item) {
                $n = $item['normalized'];

                DistributionResult::create([
                    'session_id'              => $session->id,
                    'donation_id'             => $item['donation_id'],
                    'recipient_id'            => $item['recipient_id'],

                    'norm_jumlah_makanan'     => $n['jumlah_makanan'],
                    'norm_wilayah'            => $n['wilayah'],
                    'norm_urgensi_penerima'   => $n['urgensi_penerima'],
                    'norm_waktu_kadaluarsa'   => $n['waktu_kadaluarsa'],
                    'norm_kapasitas'          => $n['kapasitas'],

                    'y_score'                 => $item['y_score'],
                    'rank'                    => $item['rank'],
                    'kategori_distribusi'     => $item['kategori_distribusi'],

                    'wilayah_score'           => $item['wilayah_score'],
                    'wilayah_label'           => $item['wilayah_label'],
                    'jumlah_makanan'          => $item['jumlah_makanan'],
                    'waktu_kadaluarsa'        => $item['waktu_kadaluarsa'],
                    'urgensi_penerima'        => $item['urgensi_penerima'],
                    'kapasitas'               => $item['kapasitas'],
                ]);
            }

            return $session->load('results.donation.restaurant', 'results.recipient');
        });
    }
}