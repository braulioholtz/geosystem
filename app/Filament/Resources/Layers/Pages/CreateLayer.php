<?php

namespace App\Filament\Resources\Layers\Pages;

use App\Filament\Resources\Layers\LayerResource;
use App\Models\Layer;
use App\Support\Concerns\HandlesGeoJsonUpload;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class CreateLayer extends CreateRecord
{
    use HandlesGeoJsonUpload;

    protected static string $resource = LayerResource::class;

    protected function afterCreate(): void
    {
        /** @var Layer $record */
        $record = $this->record;
        Log::info('CreateLayer::afterCreate started for layer ID: ' . $record->id);

        $uploaded = Arr::get($this->data, 'geojson_upload');
        $this->processGeoJsonUpload($record, $uploaded);

        Log::info('CreateLayer::afterCreate completed');
    }
}
