<?php

use Illuminate\Support\Facades\Route;

Route::prefix('area')->group(function () {
    require __DIR__ . '/area-location.php';
    require __DIR__ . '/area-housekeeping.php';

    Route::get('create', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaController::class, 'create'])->name('housekeeping.master-data.area.create');
    Route::get('grid', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaController::class, 'grid'])->name('housekeeping.master-data.area.grid');
    Route::get('list', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaController::class, 'list'])->name('housekeeping.master-data.area.list');
    Route::get('edit/{area_uuid}', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaController::class, 'edit'])->name('housekeeping.master-data.area.edit');
    Route::get('get/{area_uuid}', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaController::class, 'get'])->name('housekeeping.master-data.area.get');
    Route::delete('{area_uuid}', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaController::class, 'delete'])->name('housekeeping.master-data.area.delete');
    Route::put('{area_uuid}', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaController::class, 'update'])->name('housekeeping.master-data.area.update');
    Route::post('', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaController::class, 'store'])->name('housekeeping.master-data.area.store');
    Route::get('{area_uuid}/download-qr', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaController::class, 'downloadQR'])->name('housekeeping.master-data.area.download-qr');
    Route::get('', [\App\Http\Controllers\Web\Housekeeping\MasterData\AreaController::class, 'index'])->name('housekeeping.master-data.area.index');
});