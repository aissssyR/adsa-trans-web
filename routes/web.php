<?php
use App\Http\Controllers\BookingController as B;
use App\Http\Controllers\PackageController as P;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [B::class, 'home']);
Route::post('/booking', [B::class, 'store'])->middleware('throttle:5,1');
Route::get('/invoice/{booking}', [B::class, 'invoice'])->middleware('signed')->name('invoice');
Route::middleware([AdminAuth::class, 'throttle:60,1'])->prefix('admin')->group(function () {
    Route::get('/', [B::class, 'index']);
    Route::get('/booking/{booking}/kirim', [B::class, 'send']);
    Route::get('/paket', [P::class, 'index']);
    Route::post('/paket', [P::class, 'save']);
    Route::patch('/paket/{package}', [P::class, 'save']);
    Route::delete('/paket/{package}', [P::class, 'destroy']);
    Route::post('/logo', [P::class, 'logo']);
    Route::patch('/booking/{booking}', [B::class, 'update']);
    Route::get('/booking/{booking}/invoice', [B::class, 'invoice']);
});
