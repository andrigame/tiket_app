<?php


use App\Http\Controllers\Api\TicketLockController;
use App\Http\Controllers\Api\EventCatalogController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/tickets/{ticket}/lock',[TicketLockController::class, 'store'])->middleware('auth:sanctum');

Route::get('/events', [EventCatalogController::class, 'index']);
