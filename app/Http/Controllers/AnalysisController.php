<?php
namespace App\Http\Controllers;

use App\Models\DistributionSession;
use App\Services\AnpMooraService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AnalysisController extends Controller
{
    public function __construct(protected AnpMooraService $svc) {}

    public function run(Request $request): JsonResponse {
        $request->validate([
            'center'           => 'required|array',
            'center.lat'       => 'required|numeric|between:-90,90',
            'center.lng'       => 'required|numeric|between:-180,180',
            'center.name'      => 'nullable|string|max:100',
            'session_name'     => 'nullable|string|max:100',
            'pcm'              => 'nullable|array',
        ]);
        try {
            $session = $this->svc->runAnalysis(
                $request->input('center'),
                $request->input('pcm'),
                $request->input('session_name'),
            );
            return response()->json([
                'success'  => true,
                'message'  => 'Analisis distribusi berhasil.',
                'session'  => [
                    'id'                   => $session->id,
                    'name'                 => $session->session_name,
                    'cr_passed'            => $session->cr_passed,
                    'ci_value'             => $session->ci_value,
                    'weights'              => [
                        'jumlah_makanan'   => $session->weight_jumlah_makanan,
                        'jarak'            => $session->weight_jarak,
                        'urgensi'          => $session->weight_urgensi,
                        'kadaluarsa'       => $session->weight_kadaluarsa,
                        'kapasitas'        => $session->weight_kapasitas,
                    ],
                    'total'                => $session->total_recipients,
                    'created_at'           => $session->created_at,
                ],
                'rankings' => $session->results->map(fn($r) => $this->formatResult($r)),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function index(): JsonResponse {
        return response()->json([
            'success' => true,
            'data'    => DistributionSession::orderByDesc('created_at')->withCount('results')->get(),
        ]);
    }

    public function show(DistributionSession $session): JsonResponse {
        $session->load('results.recipient');
        return response()->json([
            'success'  => true,
            'session'  => $session,
            'rankings' => $session->results->map(fn($r) => $this->formatResult($r, true)),
        ]);
    }

    private function formatResult($r, bool $withNormalized = false): array
    {
        $data = [
            'rank'              => $r->rank,
            'recipient_id'      => $r->recipient_id,
            'name'              => $r->recipient->name,
            'jenis_penerima'    => $r->recipient->jenis_penerima,
            'y_score'           => $r->y_score,

            'jarak_km'          => $r->distance_km,
            'kategori_akses'    => $r->accessibility_category,

            'jumlah_makanan'    => $r->recipient->jumlah_makanan_dibutuhkan,
            'urgensi'           => $r->recipient->skor_urgensi,
            'kadaluarsa'        => $r->recipient->skor_kadaluarsa,
            'kapasitas'         => $r->recipient->kapasitas_penerima,
        ];

        if ($withNormalized) {
            $data['normalized_jumlah']     = $r->normalized_jumlah;
            $data['normalized_urgensi']    = $r->normalized_urgensi;
            $data['normalized_aksesibel']  = $r->normalized_aksesibel;
        }

        return $data;
    }
}