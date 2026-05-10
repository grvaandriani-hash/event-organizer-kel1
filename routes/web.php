<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KlienController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\EventVendorController;
use App\Http\Controllers\PembayaranController;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', function () {
    return redirect('/klien');
})->name('home');

Route::middleware(['auth'])->group(function () {

    Route::resource('klien', KlienController::class);
    Route::resource('event', EventController::class);
    Route::resource('vendor', VendorController::class);
    Route::resource('event-vendor', EventVendorController::class);
    Route::resource('pembayaran', PembayaranController::class);

});