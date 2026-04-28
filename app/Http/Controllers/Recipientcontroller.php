<?php

namespace App\Http\Controllers;

use App\Models\Recipient;
use App\Services\ExcelImportService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RecipientController extends Controller
{
    public function __construct(protected ExcelImportService $svc) {}


    public function index(Request $request): JsonResponse
    {
        $recipients = Recipient::query()
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->jenis,  fn($q) => $q->where('jenis_penerima', $request->jenis))
            ->orderByDesc('urgensi_penerima')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $recipients->map(fn($r) => array_merge($r->toArray(), [
                'label_urgensi'  => $r->label_urgensi,
                'label_kapasitas'=> $r->label_kapasitas,
            ])),
            'total'   => $recipients->count(),
        ]);
    }

    public function show(Recipient $recipient): JsonResponse
    {
        $recipient->load('distributionResults.session');
        return response()->json([
            'success' => true,
            'data'    => array_merge($recipient->toArray(), [
                'label_urgensi'  => $recipient->label_urgensi,
                'label_kapasitas'=> $recipient->label_kapasitas,
            ]),
        ]);
    }


    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'             => 'required|string|max:150',
            'pic_name'         => 'nullable|string|max:100',
            'phone'            => 'nullable|string|max:20',
            'email'            => 'nullable|email|max:100',
            'address'          => 'nullable|string',
            'latitude'         => 'nullable|numeric|between:-90,90',
            'longitude'        => 'nullable|numeric|between:-180,180',
            'jenis_penerima'   => 'nullable|in:Panti Asuhan,Panti Jompo,Rumah Singgah,Komunitas,Masjid/Mushola,Posyandu,Lainnya',
            'urgensi_penerima' => 'required|integer|min:1|max:5',
            'kapasitas'        => 'required|integer|min:1|max:5',
            'jumlah_penerima'  => 'nullable|integer|min:0',
            'catatan'          => 'nullable|string',
        ]);

        $recipient = Recipient::create($data);

        return response()->json([
            'success' => true,
            'data'    => $recipient,
            'message' => 'Penerima berhasil ditambahkan.',
        ], 201);
    }

    public function update(Request $request, Recipient $recipient): JsonResponse
    {
        $data = $request->validate([
            'name'             => 'sometimes|string|max:150',
            'urgensi_penerima' => 'sometimes|integer|min:1|max:5',
            'kapasitas'        => 'sometimes|integer|min:1|max:5',
            'jumlah_penerima'  => 'nullable|integer|min:0',
            'status'           => 'sometimes|in:aktif,nonaktif',
            'catatan'          => 'nullable|string',
        ]);

        $recipient->update($data);

        return response()->json([
            'success' => true,
            'data'    => $recipient->fresh(),
            'message' => 'Data penerima berhasil diperbarui.',
        ]);
    }

  
    public function destroy(Recipient $recipient): JsonResponse
    {
        $recipient->distributionResults()->delete();
        $recipient->delete();

        return response()->json([
            'success' => true,
            'message' => "Penerima '{$recipient->name}' berhasil dihapus.",
        ]);
    }


    public function import(Request $request): JsonResponse
    {
        $request->validate([
            'file'        => 'required|file|mimes:xlsx,xls|max:10240',
            'replace_all' => 'nullable|boolean',
        ]);

        try {
            $result = $this->svc->import(
                $request->file('file'),
                'recipients',
                (bool) $request->input('replace_all', false)
            );

            return response()->json([
                'success'  => true,
                'message'  => "Import selesai. {$result['imported']} penerima berhasil diimport.",
                'imported' => $result['imported'],
                'skipped'  => $result['skipped'],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }


    public function stats(): JsonResponse
    {
        $recipients = Recipient::where('status', 'aktif')->get();

        return response()->json([
            'success'          => true,
            'total'            => $recipients->count(),
            'total_jiwa'       => $recipients->sum('jumlah_penerima'),
            'by_jenis'         => $recipients->groupBy('jenis_penerima')->map->count(),
            'avg_urgensi'      => round($recipients->avg('urgensi_penerima'), 2),
            'avg_kapasitas'    => round($recipients->avg('kapasitas'), 2),
            'urgensi_tinggi'   => $recipients->filter(fn($r) => $r->urgensi_penerima >= 4)->count(),
        ]);
    }
}