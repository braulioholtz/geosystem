<?php

namespace App\Support\Concerns;

use App\Models\Layer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

trait HandlesGeoJsonUpload
{
    /**
     * Process uploaded GeoJSON and save to Layer using Eloquent cast.
     */
    protected function processGeoJsonUpload(Layer $record, mixed $uploadedValue): void
    {
        $uploadedFile = $this->extractUploadedFile($uploadedValue);
        if (!$uploadedFile) {
            Log::info('No uploaded file found.');
            return;
        }

        $contents = $this->readUploadedContents($uploadedFile);
        if (!$contents) {
            Log::info('No contents retrieved from uploaded file.');
            $this->cleanupIfPath($uploadedFile);
            return;
        }

        $json = json_decode($contents, true);
        if (!is_array($json)) {
            Log::error('Invalid JSON: ' . json_last_error_msg());
            $this->cleanupIfPath($uploadedFile);
            return;
        }

        $geometry = $this->extractGeometryFromGeoJson($json);

        if ($geometry) {
            $record->geometry = json_encode($geometry); // cast GeoJsonCast cuida da conversão
            $record->save();
            Log::info('Geometry saved successfully via Eloquent cast.');
        } else {
            Log::info('No valid geometry found.');
        }

        $this->cleanupIfPath($uploadedFile);
    }

    protected function extractUploadedFile(mixed $value): UploadedFile|string|null
    {
        if ($value instanceof UploadedFile || is_string($value)) {
            return $value;
        }

        if (is_array($value)) {
            return Arr::first($value, fn($v) => $v instanceof UploadedFile || is_string($v)) ?: null;
        }

        return null;
    }

    protected function readUploadedContents(UploadedFile|string $uploaded): ?string
    {
        if ($uploaded instanceof UploadedFile) {
            return @file_get_contents($uploaded->getRealPath()) ?: null;
        }

        if (is_string($uploaded) && Storage::disk('local')->exists($uploaded)) {
            return Storage::disk('local')->get($uploaded);
        }

        return null;
    }

    protected function cleanupIfPath(UploadedFile|string|null $uploaded): void
    {
        if (is_string($uploaded) && Storage::disk('local')->exists($uploaded)) {
            Storage::disk('local')->delete($uploaded);
        }
    }

    protected function extractGeometryFromGeoJson(array $json): ?array
    {
        $type = Arr::get($json, 'type');
        if (!$type) return null;

        if ($type === 'Feature') {
            return Arr::get($json, 'geometry');
        }

        if ($type === 'FeatureCollection') {
            $features = Arr::get($json, 'features', []);
            if (count($features) === 1) {
                return Arr::get($features, '0.geometry');
            }

            $coordinates = [];
            foreach ($features as $feature) {
                if (Arr::get($feature, 'geometry.type') === 'Polygon') {
                    $coords = Arr::get($feature, 'geometry.coordinates');
                    if ($coords) $coordinates[] = $coords;
                }
            }

            if (!empty($coordinates)) {
                return ['type' => 'MultiPolygon', 'coordinates' => $coordinates];
            }

            return Arr::get($features, '0.geometry');
        }

        return $json;
    }
}
