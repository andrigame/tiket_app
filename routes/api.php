<?php

use App\Http\Controllers\Api\TicketLockController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// A4 Stok & Lock: Ahmad Afandi (2024503001)
Route::post('/tickets/{ticket}/lock', [TicketLockController::class, 'store'])
    ->middleware('auth:sanctum');
