<?php

use Illuminate\Support\Facades\Route;

Route::prefix('manager')->group(function () {
    Route::put('toggle-notification', [\App\Http\Controllers\Web\Housekeeping\Site\SiteManagerController::class, 'toggleNotification']);
    Route::delete('remove', [\App\Http\Controllers\Web\Housekeeping\Site\SiteManagerController::class, 'remove']);
    Route::put('{site_uuid}', [\App\Http\Controllers\Web\Housekeeping\Site\SiteManagerController::class, 'update']);
    Route::get('list', [\App\Http\Controllers\Web\Housekeeping\Site\SiteManagerController::class, 'list']);
    Route::get('grid', [\App\Http\Controllers\Web\Housekeeping\Site\SiteManagerController::class, 'grid']);
    Route::get('', [\App\Http\Controllers\Web\Housekeeping\Site\SiteManagerController::class, 'index']);
});
