<?php

use App\Http\Controllers\Web\Security\Dashboard\SecurityDashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')->group(function () {
    Route::get('/', [SecurityDashboardController::class, 'index'])->name('security.dashboard.index');
    Route::get('/chart-one', [SecurityDashboardController::class, 'securityPerPatrolSelesai'])->name('security.dashboard.chart-one');
    Route::get('/chart-two', [SecurityDashboardController::class, 'totalComplaint'])->name('security.dashboard.chart-two');
    Route::get('/chart-three', [SecurityDashboardController::class, 'totalVisitor'])->name('security.dashboard.chart-three');
    Route::get('/statistics', [SecurityDashboardController::class, 'statistics'])->name('security.dashboard.statistics');
    Route::get('/site-image-sizes', [SecurityDashboardController::class, 'siteImageSizes'])->name('security.dashboard.site-image-sizes');
});

