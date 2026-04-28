<?php

namespace App\Http\Controllers;

use App\Models\FoodDonation;
use App\Models\Restaurant;
use App\Services\ExcelImportService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DonationController extends Controller
{
    public function __construct(protected ExcelImportService $svc) {}

    public function index(Request $request): JsonResponse
    {
        $query = FoodDonation::with('restaurant')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->restaurant_id, fn($q) => $q->where('restaurant_id', $request->restaurant_id))
            ->orderBy('waktu_kadaluarsa')   // Urutkan dari yang paling mendesak
            ->orderByDesc('jumlah_makanan');

        return response()->json([
            'success' => true,
            'data'    => $query->get(),
            'total'   => $query->count(),
        ]);
    }

    public function show(FoodDonation $donation): JsonResponse
    {
        $donation->load('restaurant', 'distributionResults.session');
        return response()->json(['success' => true, 'data' => $donation]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'restaurant_id'    => 'required|exists:restaurants,id',
            'name'             => 'required|string|max:150',
            'jenis_makanan'    => 'nullable|string|max:100',
            'jumlah_makanan'   => 'required|numeric|min:0.1',
            'waktu_kadaluarsa' => 'required|integer|min:1|max:72',
            'expired_at'       => 'nullable|date',
            'deskripsi'        => 'nullable|string',
            'foto'             => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('donations', 'public');
        }

        $donation = FoodDonation::create($data);

        return response()->json([
            'success' => true,
            'data'    => $donation->load('restaurant'),
            'message' => 'Donasi makanan berhasil ditambahkan.',
        ], 201);
    }


    public function update(Request $request, FoodDonation $donation): JsonResponse
    {
        $data = $request->validate([
            'name'             => 'sometimes|string|max:150',
            'jenis_makanan'    => 'nullable|string|max:100',
            'jumlah_makanan'   => 'sometimes|numeric|min:0.1',
            'waktu_kadaluarsa' => 'sometimes|integer|min:1|max:72',
            'status'           => 'sometimes|in:tersedia,dijadwalkan,disalurkan,kadaluarsa',
            'catatan'          => 'nullable|string',
        ]);

        $donation->update($data);

        return response()->json([
            'success' => true,
            'data'    => $donation->fresh('restaurant'),
            'message' => 'Donasi berhasil diperbarui.',
        ]);
    }

    public function destroy(FoodDonation $donation): JsonResponse
    {
        $donation->distributionResults()->delete();
        $donation->delete();

        return response()->json([
            'success' => true,
            'message' => "Donasi '{$donation->name}' berhasil dihapus.",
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
                'donations',
                (bool) $request->input('replace_all', false)
            );

            return response()->json([
                'success'  => true,
                'message'  => "Import selesai. {$result['imported']} donasi berhasil diimport.",
                'imported' => $result['imported'],
                'skipped'  => $result['skipped'],
                'errors'   => $result['errors'],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
    public function stats(): JsonResponse
    {
        $donations = FoodDonation::all();

        return response()->json([
            'success'           => true,
            'total'             => $donations->count(),
            'total_kg'          => round($donations->sum('jumlah_makanan'), 2),
            'by_status'         => $donations->groupBy('status')->map->count(),
            'kritis'            => $donations->filter(fn($d) => $d->waktu_kadaluarsa <= 6)->count(),
            'avg_jumlah'        => round($donations->avg('jumlah_makanan'), 2),
            'avg_kadaluarsa'    => round($donations->avg('waktu_kadaluarsa'), 1),
            'by_jenis'          => $donations->groupBy('jenis_makanan')->map->count(),
        ]);
    }
}