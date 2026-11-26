<?php

use Illuminate\Support\Facades\Route;

Route::prefix('check-up-template')->group(function () {
    Route::get('edit/{check_up_template_uuid}', [\App\Http\Controllers\Web\Security\MasterData\CheckUpTemplateController::class, 'edit'])->name('security.master-data.check-up-template.edit');
    Route::get('create', [\App\Http\Controllers\Web\Security\MasterData\CheckUpTemplateController::class, 'create'])->name('security.master-data.check-up-template.create');
    Route::get('grid', [\App\Http\Controllers\Web\Security\MasterData\CheckUpTemplateController::class, 'grid'])->name('security.master-data.check-up-template.grid');
    Route::delete('{check_up_template_uuid}', [\App\Http\Controllers\Web\Security\MasterData\CheckUpTemplateController::class, 'delete'])->name('security.master-data.check-up-template.delete');
    Route::put('{check_up_template_uuid}', [\App\Http\Controllers\Web\Security\MasterData\CheckUpTemplateController::class, 'update'])->name('security.master-data.check-up-template.update');
    Route::post('', [\App\Http\Controllers\Web\Security\MasterData\CheckUpTemplateController::class, 'store'])->name('security.master-data.check-up-template.store');
    Route::get('', [\App\Http\Controllers\Web\Security\MasterData\CheckUpTemplateController::class, 'index'])->name('security.master-data.check-up-template.index');
    Route::get('{check_up_template_uuid}', [\App\Http\Controllers\Web\Security\MasterData\CheckUpTemplateController::class, 'show'])->name('security.master-data.check-up-template.show');
});