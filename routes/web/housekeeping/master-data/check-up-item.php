<?php

use Illuminate\Support\Facades\Route;

Route::prefix('check-up-item')->group(function () {
    Route::get('edit/{check_up_item_uuid}', [\App\Http\Controllers\Web\Housekeeping\MasterData\CheckUpItemController::class, 'edit'])->name('housekeeping.master-data.check-up-item.edit');
    Route::get('create', [\App\Http\Controllers\Web\Housekeeping\MasterData\CheckUpItemController::class, 'create'])->name('housekeeping.master-data.check-up-item.create');
    Route::get('grid', [\App\Http\Controllers\Web\Housekeeping\MasterData\CheckUpItemController::class, 'grid'])->name('housekeeping.master-data.check-up-item.grid');
    Route::get('list', [\App\Http\Controllers\Web\Housekeeping\MasterData\CheckUpItemController::class, 'list'])->name('housekeeping.master-data.check-up-item.list');
    Route::delete('{check_up_item_uuid}', [\App\Http\Controllers\Web\Housekeeping\MasterData\CheckUpItemController::class, 'delete'])->name('housekeeping.master-data.check-up-item.delete');
    Route::put('{check_up_item_uuid}', [\App\Http\Controllers\Web\Housekeeping\MasterData\CheckUpItemController::class, 'update'])->name('housekeeping.master-data.check-up-item.update');
    Route::get('{check_up_item_uuid}', [\App\Http\Controllers\Web\Housekeeping\MasterData\CheckUpItemController::class, 'show'])->name('housekeeping.master-data.check-up-item.show');
    Route::post('', [\App\Http\Controllers\Web\Housekeeping\MasterData\CheckUpItemController::class, 'store'])->name('housekeeping.master-data.check-up-item.store');
    Route::get('', [\App\Http\Controllers\Web\Housekeeping\MasterData\CheckUpItemController::class, 'index'])->name('housekeeping.master-data.check-up-item.index');
});