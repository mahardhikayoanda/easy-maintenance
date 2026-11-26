<?php

use App\Http\Controllers\Web\Housekeeping\Dashboard\HousekeepingDashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')->group(function () {
    Route::get('/', [HousekeepingDashboardController::class, 'index'])->name('housekeeping.dashboard.index');
    Route::get('/chart-one', [HousekeepingDashboardController::class, 'housekeepingPerUpkeepSelesai'])->name('housekeeping.dashboard.chart-one');
    Route::get('/chart-two', [HousekeepingDashboardController::class, 'totalComplaint'])->name('housekeeping.dashboard.chart-two');
    Route::get('/chart-three', [HousekeepingDashboardController::class, 'totalCheckUp'])->name('housekeeping.dashboard.chart-three');
    Route::get('/statistics', [HousekeepingDashboardController::class, 'statistics'])->name('housekeeping.dashboard.statistics');
    Route::get('/site-image-sizes', [HousekeepingDashboardController::class, 'siteImageSizes'])->name('housekeeping.dashboard.site-image-sizes');
});

