<?php

use App\Http\Controllers\Api\EventCatalogController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// A5 Katalog & Search: Ahmad Afandi (2024503001)
// Publik (tanpa login), sesuai kontrak di sheet.
Route::get('/events', [EventCatalogController::class, 'index']);
