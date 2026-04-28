<?php
namespace App\Services;

use App\Models\DistributionSession;
use App\Models\DistributionResult;
use App\Models\Recipient;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AnpMooraService
{
    protected string $pythonBin;
    protected string $scriptDir;

    public function __construct() {
        $this->pythonBin = config('app.python_bin', PHP_OS_FAMILY === 'Windows' ? 'python' : 'python3');
        $this->scriptDir = base_path('python/anp_moora');
    }

    public function runAnalysis(array $center, array $pcm = null, string $sessionName = null): DistributionSession
    {
        $recipients = Recipient::all();
        if ($recipients->isEmpty()) {
            throw new \Exception('Tidak ada data penerima. Upload data Excel terlebih dahulu.');
        }

        $payload = [
            'center'     => ['lat' => (float)$center['lat'], 'lng' => (float)$center['lng']],
            'recipients' => $recipients->map(fn($r) => [
                'id'             => $r->id,
                'name'           => $r->name,
                'jenis_penerima' => $r->jenis_penerima ?? '',
                'latitude'       => $r->latitude  ? (float)$r->latitude  : null,
                'longitude'      => $r->longitude ? (float)$r->longitude : null,
                'jumlah_makanan' => (float)$r->jumlah_makanan_dibutuhkan,
                'kapasitas'      => (float)$r->kapasitas_penerima,
                'urgensi'        => (int)$r->skor_urgensi,
                'kadaluarsa'     => (int)$r->skor_kadaluarsa,
            ])->toArray(),
        ];

        if ($pcm) $payload['pcm'] = $pcm;

        $jsonFile = $this->scriptDir . DIRECTORY_SEPARATOR . 'payload.json';
        file_put_contents($jsonFile, json_encode($payload));

        $bin  = escapeshellcmd($this->pythonBin);
        $file = escapeshellarg($jsonFile);

        if (PHP_OS_FAMILY === 'Windows') {
            $command = "cd /d {$this->scriptDir} && {$bin} main.py --file payload.json 2>&1";
        } else {
            $command = "{$bin} {$this->scriptDir}/main.py --file {$file} 2>&1";
        }

        $output = shell_exec($command);

        if (!$output) {
            throw new \Exception(
                'Python script tidak menghasilkan output. ' .
                'Pastikan python3 terinstall dan path script benar: ' . $this->scriptDir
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
            Log::error('[NutriCycle] Python JSON tidak valid', ['output' => $output]);
            throw new \Exception('Output Python tidak valid: ' . substr($output, 0, 300));
        }
        if (!$result['success']) {
            throw new \Exception($result['error'] ?? 'Analisis gagal.');
        }

        return DB::transaction(function () use ($result, $center, $pcm, $sessionName) {
            $anp = $result['anp'];
            $w   = $anp['weights'];

            $session = DistributionSession::create([
                'session_name'         => $sessionName ?? 'Distribusi ' . now()->format('d/m/Y H:i'),
                'center_name'          => $center['name'] ?? null,
                'center_lat'           => $center['lat'],
                'center_lng'           => $center['lng'],
                'weight_jumlah_makanan'=> $w['jumlah_makanan'],
                'weight_jarak'         => $w['jarak'],
                'weight_urgensi'       => $w['urgensi'],
                'weight_kadaluarsa'    => $w['kadaluarsa'],
                'weight_kapasitas'     => $w['kapasitas'],
                'lambda_max'           => $anp['lambda_max'],
                'ci_value'             => $anp['CI'],
                'cr_passed'            => $anp['CR_passed'],
                'pcm_matrix'           => $pcm,
                'total_recipients'     => count($result['rankings']),
            ]);

            foreach ($result['rankings'] as $item) {
                // Update jarak & kategori akses di tabel recipients
                Recipient::where('id', $item['id'])->update([
                    'jarak_ke_pusat' => $item['jarak_km'],
                    'kategori_akses' => $item['kategori_akses'],
                ]);

                $n = $item['normalized'];

                DistributionResult::create([
                    'session_id'             => $session->id,
                    'recipient_id'           => $item['id'],
                    'normalized_jumlah'      => $n['jumlah_makanan'],
                    'normalized_urgensi'     => $n['urgensi'],
                    'normalized_aksesibel'   => $n['jarak'],
                    'y_score'                => $item['y_score'],
                    'rank'                   => $item['rank'],
                    'distance_km'            => $item['jarak_km'],
                    'accessibility_category' => $item['kategori_akses'],
                ]);
            }

            return $session->load('results.recipient');
        });
    }
}