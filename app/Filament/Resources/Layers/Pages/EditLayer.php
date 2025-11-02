<?php

namespace App\Filament\Resources\Layers\Pages;

use App\Filament\Resources\Layers\LayerResource;
use App\Models\Layer;
use App\Support\Concerns\HandlesGeoJsonUpload;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class EditLayer extends EditRecord
{
    use HandlesGeoJsonUpload;

    protected static string $resource = LayerResource::class;

    protected function afterSave(): void
    {
        /** @var Layer $record */
        $record = $this->record;
        Log::info('EditLayer::afterSave started for layer ID: ' . $record->id);

        $uploaded = Arr::get($this->data, 'geojson_upload');
        $this->processGeoJsonUpload($record, $uploaded);

        Log::info('EditLayer::afterSave completed');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
