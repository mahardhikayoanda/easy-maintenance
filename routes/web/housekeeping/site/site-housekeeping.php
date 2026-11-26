<?php

use Illuminate\Support\Facades\Route;

Route::prefix('housekeeping')->group(function () {
    Route::put('toggle-notification', [\App\Http\Controllers\Web\Housekeeping\Site\SiteHousekeepingController::class, 'toggleNotification']);
    Route::delete('remove', [\App\Http\Controllers\Web\Housekeeping\Site\SiteHousekeepingController::class, 'remove']);
    Route::put('{site_uuid}', [\App\Http\Controllers\Web\Housekeeping\Site\SiteHousekeepingController::class, 'update']);
    Route::get('grid', [\App\Http\Controllers\Web\Housekeeping\Site\SiteHousekeepingController::class, 'grid']);
    Route::get('', [\App\Http\Controllers\Web\Housekeeping\Site\SiteHousekeepingController::class, 'index']);
});

Route::prefix('housekeeping-performance')->group(function () {
    Route::get('{housekeeping_uuid}', [\App\Http\Controllers\Web\Housekeeping\Site\HousekeepingPerformanceController::class, 'index'])->name('housekeeping.performance');
    Route::get('{housekeeping_uuid}/download-pdf', [\App\Http\Controllers\Web\Housekeeping\Site\HousekeepingPerformanceController::class, 'downloadPDF'])->name('housekeeping.performance.download-pdf');
    Route::get('{housekeeping_uuid}/statistic', [\App\Http\Controllers\Web\Housekeeping\Site\HousekeepingPerformanceController::class, 'housekeepingPerformanceStatistic'])->name('housekeeping.performance.statistic');
});
