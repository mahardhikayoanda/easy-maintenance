<?php

use Illuminate\Support\Facades\Route;

Route::prefix('housekeeping')->group(function () {
    Route::get('', [App\Http\Controllers\Api\Home\Housekeeping\HomeHousekeepingController::class, 'housekeepingHome']);
});
