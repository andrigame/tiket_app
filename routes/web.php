<?php

use App\Http\Controllers\EventOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/events/{event}', [HomeController::class, 'showEvent'])->name('events.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Alur order lama (/pesan)
    Route::get('/pesan', [OrderController::class, 'create'])->name('pesan.create');
    Route::post('/pesan', [OrderController::class, 'store'])->name('pesan.store');

    // Alur order per event & pembayaran (/events/{event}/order & /orders)
    Route::get('/events/{event}/order', [EventOrderController::class, 'create'])->name('orders.create-event');
    Route::post('/events/{event}/order', [EventOrderController::class, 'store'])->name('orders.store-event');

    Route::get('/orders', [PaymentController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [PaymentController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/pay', [PaymentController::class, 'pay'])->name('orders.pay');
});

require __DIR__.'/auth.php';
