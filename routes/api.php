<?php

use App\Http\Controllers\Api\Reader\ReaderRouteController;
use App\Http\Controllers\Api\Reader\ReadingSyncController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth')->group(function () {
    Route::get(
        '/reader/route',
        ReaderRouteController::class
    );

    Route::post(
        '/reader/readings/sync',
        ReadingSyncController::class
    );
});