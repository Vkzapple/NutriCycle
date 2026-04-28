<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RestaurantController extends Controller
{

    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => Restaurant::withCount('donations')->orderBy('name')->get(),
            'total'   => Restaurant::count(),
        ]);
    }

    public function show(Restaurant $restaurant): JsonResponse
    {
        $restaurant->load(['donations' => fn($q) => $q->orderBy('waktu_kadaluarsa')]);
        return response()->json(['success' => true, 'data' => $restaurant]);
    }


    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'        => 'required|string|max:150',
            'owner_name'  => 'nullable|string|max:100',
            'phone'       => 'nullable|string|max:20',
            'email'       => 'nullable|email|unique:restaurants,email',
            'address'     => 'nullable|string',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'jenis_usaha' => 'nullable|string|max:100',
        ]);

        $restaurant = Restaurant::create($data);

        return response()->json([
            'success' => true,
            'data'    => $restaurant,
            'message' => 'Restoran berhasil didaftarkan.',
        ], 201);
    }

    public function destroy(Restaurant $restaurant): JsonResponse
    {
        // Cascade delete donations juga
        $restaurant->donations()->each(fn($d) => $d->distributionResults()->delete());
        $restaurant->donations()->delete();
        $restaurant->delete();

        return response()->json([
            'success' => true,
            'message' => "Restoran '{$restaurant->name}' berhasil dihapus.",
        ]);
    }

    public function stats(): JsonResponse
    {
        $restaurants = Restaurant::withCount('donations')->get();

        return response()->json([
            'success'          => true,
            'total'            => $restaurants->count(),
            'aktif'            => $restaurants->where('status', 'aktif')->count(),
            'by_jenis'         => $restaurants->groupBy('jenis_usaha')->map->count(),
            'top_donors'       => $restaurants->sortByDesc('donations_count')->take(5)->values()->map(fn($r) => [
                'name'           => $r->name,
                'total_donasi'   => $r->donations_count,
            ]),
        ]);
    }
}