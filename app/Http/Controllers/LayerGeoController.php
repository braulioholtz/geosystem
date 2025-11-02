<?php

namespace App\Http\Controllers;

use App\Models\Layer;
use Illuminate\Http\JsonResponse;

class LayerGeoController extends Controller
{
    public function index(): JsonResponse
    {
        $layers = Layer::query()
            ->select(['id', 'name'])
            ->orderBy('id')
            ->get()
            ->map(fn ($l) => [
                'id' => $l->id,
                'name' => $l->name,
                'geojson_url' => url("api/layers/{$l->id}.geojson"),
            ]);

        return response()->json(['layers' => $layers]);
    }

    public function collection(): JsonResponse
    {
        $features = Layer::query()
            ->select(['id', 'name', 'geometry'])
            ->orderBy('id')
            ->get()
            ->filter(fn($l) => !empty($l->geometry))
            ->map(fn($l) => [
                'type' => 'Feature',
                'properties' => [
                    'id' => $l->id,
                    'name' => $l->name,
                ],
                'geometry' => json_decode($l->geometry, true),
            ]);

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }

    public function show(int $layer_id): JsonResponse
    {
        $layer = Layer::findOrFail($layer_id);

        if (empty($layer->geometry)) {
            return response()->json([
                'type' => 'FeatureCollection',
                'features' => [],
            ]);
        }

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => [[
                'type' => 'Feature',
                'properties' => [
                    'id' => $layer->id,
                    'name' => $layer->name,
                ],
                'geometry' => json_decode($layer->geometry, true),
            ]],
        ]);
    }
}
