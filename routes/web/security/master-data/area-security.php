<?php

use Illuminate\Support\Facades\Route;

Route::prefix('{area_uuid}/security')->group(function () {
    Route::post('', [\App\Http\Controllers\Web\Security\MasterData\AreaSecurityController::class, 'create'])->name('security.master-data.area.security.create');
    Route::delete('{security_uuid}', [\App\Http\Controllers\Web\Security\MasterData\AreaSecurityController::class, 'remove'])->name('security.master-data.area.security.remove');
    // Route::get('', [\App\Http\Controllers\Web\Security\MasterData\AreaSecurityController::class, 'index'])->name('security.master-data.area.security');
    Route::get('grid', [\App\Http\Controllers\Web\Security\MasterData\AreaSecurityController::class, 'grid'])->name('security.master-data.area.security.grid');
});