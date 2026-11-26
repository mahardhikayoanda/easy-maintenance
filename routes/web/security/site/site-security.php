<?php

use Illuminate\Support\Facades\Route;

Route::prefix('security')->group(function () {
    Route::post('', [\App\Http\Controllers\Web\Security\Site\SiteSecurityController::class, 'add'])->name('add');
    Route::delete('{string}', [\App\Http\Controllers\Web\Security\Site\SiteSecurityController::class, 'remove'])->name('remove');
    Route::put('toggle-notification', [\App\Http\Controllers\Web\Security\Site\SiteSecurityController::class, 'toggleNotification']);
    Route::put('{site_uuid}', [\App\Http\Controllers\Web\Security\Site\SiteSecurityController::class, 'update']);
    Route::get('grid', [\App\Http\Controllers\Web\Security\Site\SiteSecurityController::class, 'grid']);
    Route::get('', [\App\Http\Controllers\Web\Security\Site\SiteSecurityController::class, 'index']);
});

Route::prefix('security-performance')->group(function () {
    Route::get('{security_uuid}', [\App\Http\Controllers\Web\Security\Site\SecurityPerformanceController::class, 'index'])->name('security.performance');
    Route::get('{security_uuid}/download-pdf', [\App\Http\Controllers\Web\Security\Site\SecurityPerformanceController::class, 'downloadPDF'])->name('security.performance.download-pdf');
    Route::get('{security_uuid}/statistic', [\App\Http\Controllers\Web\Security\Site\SecurityPerformanceController::class, 'securityPerformanceStatistic'])->name('security.performance.statistic');
});
