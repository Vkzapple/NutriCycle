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
    protected string $pythonBin;
    protected string $scriptDir;

    public function __construct()
    {
        $this->pythonBin = config('app.python_bin', PHP_OS_FAMILY === 'Windows' ? 'python' : 'python3');
        $this->scriptDir = base_path('python/anp_moora');
    }

    /**
     * @param  array      
     * @param  array|null 
     * @param  string|null
     * @return DistributionSession
     */
    public function runDistribution(
        array $center,
        ?array $pcm = null,
        ?string $sessionName = null
    ): DistributionSession {

        $donations  = FoodDonation::with('restaurant')->where('status', 'tersedia')->get();
        $recipients = Recipient::where('status', 'aktif')->get();

        if ($donations->isEmpty()) {
            throw new \Exception('Tidak ada donasi makanan yang tersedia. Tambahkan data donasi terlebih dahulu.');
        }
        if ($recipients->isEmpty()) {
            throw new \Exception('Tidak ada penerima aktif. Tambahkan data penerima terlebih dahulu.');
        }

        $payload = [
            'center'     => ['lat' => (float) $center['lat'], 'lng' => (float) $center['lng']],
            'donations'  => $donations->map(fn($d) => [
                'id'               => $d->id,
                'name'             => $d->name,
                'jenis_makanan'    => $d->jenis_makanan ?? '',
                'latitude'         => $d->restaurant?->latitude  ? (float) $d->restaurant->latitude  : null,
                'longitude'        => $d->restaurant?->longitude ? (float) $d->restaurant->longitude : null,
                'jumlah_makanan'   => (float) $d->jumlah_makanan,
                'waktu_kadaluarsa' => (int)   $d->waktu_kadaluarsa,
            ])->toArray(),
            'recipients' => $recipients->map(fn($r) => [
                'id'               => $r->id,
                'name'             => $r->name,
                'jenis_penerima'   => $r->jenis_penerima ?? '',
                'latitude'         => $r->latitude  ? (float) $r->latitude  : null,
                'longitude'        => $r->longitude ? (float) $r->longitude : null,
                'urgensi_penerima' => (int) $r->urgensi_penerima,
                'kapasitas'        => (int) $r->kapasitas,
            ])->toArray(),
        ];

        if ($pcm) {
            $payload['pcm'] = $pcm;
        }

        $jsonFile = $this->scriptDir . DIRECTORY_SEPARATOR . 'payload.json';
        file_put_contents($jsonFile, json_encode($payload));

        if (PHP_OS_FAMILY === 'Windows') {
            $bin     = escapeshellcmd($this->pythonBin);
            $command = "cd /d {$this->scriptDir} && {$bin} main.py --file payload.json 2>&1";
        } else {
            $bin     = escapeshellcmd($this->pythonBin);
            $file    = escapeshellarg($jsonFile);
            $command = "{$bin} {$this->scriptDir}/main.py --file {$file} 2>&1";
        }

        $output = shell_exec($command);

        if (!$output) {
            throw new \Exception(
                'Python script tidak menghasilkan output. ' .
                'Pastikan python3 terinstall dan numpy tersedia. Script: ' . $this->scriptDir
            );
        }

        $jsonStart = strpos($output, '{');
        if ($jsonStart === false) {
            Log::error('[NutriCycle] Python output tidak mengandung JSON', ['output' => $output]);
            throw new \Exception('Output Python tidak valid: ' . substr($output, 0, 500));
        }

        $jsonStr = substr($output, $jsonStart);
        $result  = json_decode($jsonStr, true);

        if (!$result || !isset($result['success'])) {
            Log::error('[NutriCycle] Python JSON tidak dapat di-parse', ['output' => $output]);
            throw new \Exception('Output Python tidak valid: ' . substr($output, 0, 300));
        }

        if (!$result['success']) {
            throw new \Exception($result['error'] ?? 'Analisis gagal tanpa pesan error.');
        }

        return DB::transaction(function () use ($result, $center, $pcm, $sessionName, $donations, $recipients) {
            $anp = $result['anp'];
            $w   = $anp['weights'];

            $session = DistributionSession::create([
                'session_name'            => $sessionName ?? 'Distribusi ' . now()->format('d/m/Y H:i'),
                'center_name'             => $center['name'] ?? null,
                'center_lat'              => $center['lat'],
                'center_lng'              => $center['lng'],
                'weight_jumlah_makanan'   => $w['jumlah_makanan'],
                'weight_jarak'            => $w['jarak'],
                'weight_urgensi_penerima' => $w['urgensi_penerima'],
                'weight_waktu_kadaluarsa' => $w['waktu_kadaluarsa'],
                'weight_kapasitas'        => $w['kapasitas'],
                'lambda_max'              => $anp['lambda_max'],
                'ci_value'                => $anp['CI'],
                'cr_passed'               => $anp['CR_passed'],
                'pcm_matrix'              => $pcm,
                'total_donations'         => $donations->count(),
                'total_recipients'        => $recipients->count(),
                'total_rankings'          => count($result['rankings']),
                'ai_insights'             => $result['insights'] ?? [],
            ]);

            foreach ($result['rankings'] as $item) {
                $n = $item['normalized'];

                DistributionResult::create([
                    'session_id'              => $session->id,
                    'donation_id'             => $item['donation_id'],
                    'recipient_id'            => $item['recipient_id'],

                    'norm_jumlah_makanan'     => $n['jumlah_makanan'],
                    'norm_jarak'              => $n['jarak'],
                    'norm_urgensi_penerima'   => $n['urgensi_penerima'],
                    'norm_waktu_kadaluarsa'   => $n['waktu_kadaluarsa'],
                    'norm_kapasitas'          => $n['kapasitas'],

                    'y_score'                 => $item['y_score'],
                    'rank'                    => $item['rank'],
                    'kategori_distribusi'     => $item['kategori_distribusi'],

                    'jarak_km'                => $item['jarak_km'],
                    'kategori_jarak'          => $item['kategori_jarak'],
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