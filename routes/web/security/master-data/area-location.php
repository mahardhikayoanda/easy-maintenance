<?php

use Illuminate\Support\Facades\Route;

Route::prefix('location')->group(function () {
    Route::get('get/{area_location_uuid?}', [\App\Http\Controllers\Web\Security\MasterData\AreaLocationController::class, 'get'])->name('security.master-data.area-location.get');
    Route::get('edit/{area_location_uuid}', [\App\Http\Controllers\Web\Security\MasterData\AreaLocationController::class, 'edit'])->name('security.master-data.area-location.edit');
    Route::get('create', [\App\Http\Controllers\Web\Security\MasterData\AreaLocationController::class, 'create'])->name('security.master-data.area-location.create');
    Route::get('grid', [\App\Http\Controllers\Web\Security\MasterData\AreaLocationController::class, 'grid'])->name('security.master-data.area-location.grid');
    Route::get('list', [\App\Http\Controllers\Web\Security\MasterData\AreaLocationController::class, 'list'])->name('security.master-data.area-location.list');
    Route::delete('{area_location_uuid}', [\App\Http\Controllers\Web\Security\MasterData\AreaLocationController::class, 'delete'])->name('security.master-data.area-location.delete');
    Route::put('{area_location_uuid}', [\App\Http\Controllers\Web\Security\MasterData\AreaLocationController::class, 'update'])->name('security.master-data.area-location.update');
    Route::post('', [\App\Http\Controllers\Web\Security\MasterData\AreaLocationController::class, 'store'])->name('security.master-data.area-location.store');
    Route::get('', [\App\Http\Controllers\Web\Security\MasterData\AreaLocationController::class, 'index'])->name('security.master-data.area-location.index');
});