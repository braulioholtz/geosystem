<?php

namespace App\Filament\Resources\Layers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LayerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome')
                    ->required()
                    ->maxLength(100),
                FileUpload::make('geojson_upload')
                    ->label('Arquivo GeoJSON')
                    ->helperText('Envie um arquivo .geojson com uma geometria válida.')
                    ->acceptedFileTypes(['application/geo+json', 'application/json', '.geojson'])
                    ->disk('local')
                    ->directory('temp')
                    ->required(fn (string $operation) => $operation === 'create')
                    ->deletable(false)
                    ->multiple(false),
            ]);
    }
}
