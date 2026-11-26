<?php

use Illuminate\Support\Facades\Route;

Route::prefix('manager')->group(function () {
    Route::post('', [\App\Http\Controllers\Web\Security\Site\SiteManagerController::class, 'add'])->name('add');
    Route::delete('{string}', [\App\Http\Controllers\Web\Security\Site\SiteManagerController::class, 'remove'])->name('remove');
    Route::put('toggle-notification/{string}', [\App\Http\Controllers\Web\Security\Site\SiteManagerController::class, 'toggleNotification']);
    Route::put('{site_uuid}', [\App\Http\Controllers\Web\Security\Site\SiteManagerController::class, 'update']);
    Route::get('list', [\App\Http\Controllers\Web\Security\Site\SiteManagerController::class, 'list']);
    Route::get('grid', [\App\Http\Controllers\Web\Security\Site\SiteManagerController::class, 'grid']);
    Route::get('', [\App\Http\Controllers\Web\Security\Site\SiteManagerController::class, 'index']);
});
