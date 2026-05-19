<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MikrotikDeviceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/sites', [SiteController::class, 'index'])
        ->name('sites.index');

    Route::get('/sites/create', [SiteController::class, 'create'])
        ->name('sites.create');

    Route::post('/sites', [SiteController::class, 'store'])
        ->name('sites.store');

    Route::get('/sites/{site}', [SiteController::class, 'show'])
        ->name('sites.show');

    Route::get('/sites/{site}/mikrotik-devices/create', [MikrotikDeviceController::class, 'create'])
        ->name('mikrotik-devices.create');

    Route::post('/sites/{site}/mikrotik-devices', [MikrotikDeviceController::class, 'store'])
        ->name('mikrotik-devices.store');

    Route::post('/sites/{site}/mikrotik-devices/{mikrotikDevice}/test', [MikrotikDeviceController::class, 'test'])
        ->name('mikrotik-devices.test');

    Route::post('/sites/{site}/mikrotik-devices/{mikrotikDevice}/free-scan', [MikrotikDeviceController::class, 'freeScan'])
        ->name('mikrotik-devices.free-scan');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';
