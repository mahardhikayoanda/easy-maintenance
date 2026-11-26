<?php

use Illuminate\Support\Facades\Route;

Route::prefix('check-up-item')->group(function () {
    Route::get('edit/{check_up_item_uuid}', [\App\Http\Controllers\Web\Security\MasterData\CheckUpItemController::class, 'edit'])->name('security.master-data.check-up-item.edit');
    Route::get('list', [\App\Http\Controllers\Web\Security\MasterData\CheckUpItemController::class, 'list'])->name('security.master-data.check-up-item.list');
    Route::get('create', [\App\Http\Controllers\Web\Security\MasterData\CheckUpItemController::class, 'create'])->name('security.master-data.check-up-item.create');
    Route::get('grid', [\App\Http\Controllers\Web\Security\MasterData\CheckUpItemController::class, 'grid'])->name('security.master-data.check-up-item.grid');
    Route::delete('{check_up_item_uuid}', [\App\Http\Controllers\Web\Security\MasterData\CheckUpItemController::class, 'delete'])->name('security.master-data.check-up-item.delete');
    Route::put('{check_up_item_uuid}', [\App\Http\Controllers\Web\Security\MasterData\CheckUpItemController::class, 'update'])->name('security.master-data.check-up-item.update');
    Route::get('{check_up_item_uuid}', [\App\Http\Controllers\Web\Security\MasterData\CheckUpItemController::class, 'show'])->name('security.master-data.check-up-item.show');
    Route::post('', [\App\Http\Controllers\Web\Security\MasterData\CheckUpItemController::class, 'store'])->name('security.master-data.check-up-item.store');
    Route::get('', [\App\Http\Controllers\Web\Security\MasterData\CheckUpItemController::class, 'index'])->name('security.master-data.check-up-item.index');
});