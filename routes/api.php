<?php

use App\Http\Controllers\Api\Reader\ReadingSyncController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Mobile Reader API
|--------------------------------------------------------------------------
|
| Synchronization requires authentication.
| The controller currently returns SYNC_NOT_READY
| and does not save readings to the database.
|
*/

Route::middleware('auth')->post(
    '/reader/readings/sync',
    ReadingSyncController::class
);