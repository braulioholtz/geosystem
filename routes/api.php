<?php

use App\Http\Controllers\LayerGeoController;
use Illuminate\Support\Facades\Route;

Route::get('/layers', [LayerGeoController::class, 'index'])->name('layers.index');
Route::get('/layers.geojson', [LayerGeoController::class, 'collection'])->name('layers.collection.geojson');
Route::get('/layers/{layer_id}.geojson', [LayerGeoController::class, 'show'])->name('layers.geojson');
