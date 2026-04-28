<?php

namespace App\Http\Controllers;

use App\Models\DistributionSession;
use App\Services\NutriCycleService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DistributionController extends Controller
{
    public function __construct(protected NutriCycleService $svc) {}

    public function run(Request $request): JsonResponse
    {
        $request->validate([
            'center'         => 'required|array',
            'center.lat'     => 'required|numeric|between:-90,90',
            'center.lng'     => 'required|numeric|between:-180,180',
            'center.name'    => 'nullable|string|max:100',
            'session_name'   => 'nullable|string|max:100',
            'pcm'            => 'nullable|array',
        ]);

        try {
            $session = $this->svc->runDistribution(
                $request->input('center'),
                $request->input('pcm'),
                $request->input('session_name'),
            );

            return response()->json([
                'success' => true,
                'message' => 'Analisis distribusi berhasil dijalankan.',
                'session' => $this->formatSession($session),
                'rankings' => $session->results->map(fn($r) => $this->formatResult($r)),
                'insights' => $session->ai_insights ?? [],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function index(): JsonResponse
    {
        $sessions = DistributionSession::orderByDesc('created_at')
            ->withCount('results')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $sessions,
        ]);
    }

    public function show(DistributionSession $session): JsonResponse
    {
        $session->load('results.donation.restaurant', 'results.recipient');

        return response()->json([
            'success'  => true,
            'session'  => $this->formatSession($session),
            'rankings' => $session->results->map(fn($r) => $this->formatResult($r, true)),
            'insights' => $session->ai_insights ?? [],
        ]);
    }

   
    public function destroy(DistributionSession $session): JsonResponse
    {
        $session->results()->delete();
        $session->delete();

        return response()->json([
            'success' => true,
            'message' => "Sesi '{$session->session_name}' berhasil dihapus.",
        ]);
    }

    private function formatSession(DistributionSession $session): array
    {
        return [
            'id'               => $session->id,
            'name'             => $session->session_name,
            'center_name'      => $session->center_name,
            'center_lat'       => $session->center_lat,
            'center_lng'       => $session->center_lng,
            'cr_passed'        => $session->cr_passed,
            'ci_value'         => $session->ci_value,
            'lambda_max'       => $session->lambda_max,
            'weights'          => $session->weights,
            'total_donations'  => $session->total_donations,
            'total_recipients' => $session->total_recipients,
            'total_rankings'   => $session->total_rankings,
            'created_at'       => $session->created_at,
        ];
    }

    private function formatResult($r, bool $withNormalized = false): array
    {
        $data = [
            'rank'                => $r->rank,
            'donation_id'         => $r->donation_id,
            'donation_name'       => $r->donation?->name,
            'restaurant_name'     => $r->donation?->restaurant?->name,
            'jenis_makanan'       => $r->donation?->jenis_makanan,
            'recipient_id'        => $r->recipient_id,
            'recipient_name'      => $r->recipient?->name,
            'jenis_penerima'      => $r->recipient?->jenis_penerima,
            'y_score'             => $r->y_score,
            'kategori_distribusi' => $r->kategori_distribusi,
            'kategori_badge'      => $r->kategori_badge,

            'jumlah_makanan'      => $r->jumlah_makanan,
            'jarak_km'            => $r->jarak_km,
            'kategori_jarak'      => $r->kategori_jarak,
            'urgensi_penerima'    => $r->urgensi_penerima,
            'waktu_kadaluarsa'    => $r->waktu_kadaluarsa,
            'kapasitas'           => $r->kapasitas,
        ];

        if ($withNormalized) {
            $data['normalized'] = [
                'jumlah_makanan'   => $r->norm_jumlah_makanan,
                'jarak'            => $r->norm_jarak,
                'urgensi_penerima' => $r->norm_urgensi_penerima,
                'waktu_kadaluarsa' => $r->norm_waktu_kadaluarsa,
                'kapasitas'        => $r->norm_kapasitas,
            ];
        }

        return $data;
    }
}