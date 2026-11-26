<?php

use Illuminate\Support\Facades\Route;

Route::prefix('area')->group(function () {
    require __DIR__ . '/area-location.php';
    require __DIR__ . '/area-security.php';

    Route::get('create', [\App\Http\Controllers\Web\Security\MasterData\AreaController::class, 'create'])->name('security.master-data.area.create');
    Route::get('grid', [\App\Http\Controllers\Web\Security\MasterData\AreaController::class, 'grid'])->name('security.master-data.area.grid');
    Route::get('list', [\App\Http\Controllers\Web\Security\MasterData\AreaController::class, 'list'])->name('security.master-data.area.list');
    Route::get('edit/{area_uuid}', [\App\Http\Controllers\Web\Security\MasterData\AreaController::class, 'edit'])->name('security.master-data.area.edit');
    Route::get('get/{area_uuid}', [\App\Http\Controllers\Web\Security\MasterData\AreaController::class, 'get'])->name('security.master-data.area.get');
    Route::delete('{area_uuid}', [\App\Http\Controllers\Web\Security\MasterData\AreaController::class, 'delete'])->name('security.master-data.area.delete');
    Route::put('{area_uuid}', [\App\Http\Controllers\Web\Security\MasterData\AreaController::class, 'update'])->name('security.master-data.area.update');
    Route::post('', [\App\Http\Controllers\Web\Security\MasterData\AreaController::class, 'store'])->name('security.master-data.area.store');
    Route::get('{area_uuid}/download-qr', [\App\Http\Controllers\Web\Security\MasterData\AreaController::class, 'downloadQR'])->name('security.master-data.area.download-qr');
    Route::get('', [\App\Http\Controllers\Web\Security\MasterData\AreaController::class, 'index'])->name('security.master-data.area.index');
});