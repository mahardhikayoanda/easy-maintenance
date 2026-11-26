<?php

use Illuminate\Support\Facades\Route;

Route::prefix('{area_uuid}/housekeeping')->group(function () {
    Route::post('', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaHousekeepingController::class, 'create'])->name('housekeeping.master-data.area.housekeeping.create');
    Route::delete('{housekeeping_uuid}', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaHousekeepingController::class, 'remove'])->name('housekeeping.master-data.area.housekeeping.remove');
    // Route::get('', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaHousekeepingController::class, 'index'])->name('housekeeping.master-data.area.housekeeping');
    Route::get('grid', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaHousekeepingController::class, 'grid'])->name('housekeeping.master-data.area.housekeeping.grid');
});