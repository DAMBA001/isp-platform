<?php

use App\Http\Controllers\MikrotikPushSnapshotController;
use Illuminate\Support\Facades\Route;

Route::post('/v1/mikrotik/{mikrotikDevice}/snapshots', [MikrotikPushSnapshotController::class, 'store'])
    ->name('api.mikrotik.snapshots.store');
