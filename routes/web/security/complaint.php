<?php

use Illuminate\Support\Facades\Route;

Route::prefix('complaint')->group(function () {
    Route::get('', [\App\Http\Controllers\Web\Security\Complaint\SecurityComplaintController::class, 'index'])->name('security.complaint.index');
    Route::get('grid', [\App\Http\Controllers\Web\Security\Complaint\SecurityComplaintController::class, 'grid'])->name('security.complaint.grid');
    Route::get('create', [\App\Http\Controllers\Web\Security\Complaint\SecurityComplaintController::class, 'create'])->name('security.complaint.create');
    Route::post('', [\App\Http\Controllers\Web\Security\Complaint\SecurityComplaintController::class, 'store'])->name('security.complaint.store');
    Route::get('proceed-to-manager/{uuid}', [\App\Http\Controllers\Web\Security\Complaint\SecurityComplaintController::class, 'proceedToManagerForm'])->name('security.complaint.proceed-to-manager.form');
    Route::put('proceed-to-manager/{uuid}', [\App\Http\Controllers\Web\Security\Complaint\SecurityComplaintController::class, 'proceedToManager'])->name('security.complaint.proceed-to-manager');
    Route::get('accept-or-reject/{uuid}', [\App\Http\Controllers\Web\Security\Complaint\SecurityComplaintController::class, 'acceptOrRejectComplaintForm'])->name('security.complaint.accept-or-reject.form');
    Route::put('accept/{uuid}', [\App\Http\Controllers\Web\Security\Complaint\SecurityComplaintController::class, 'acceptComplaint'])->name('security.complaint.accept');
    Route::put('reject/{uuid}', [\App\Http\Controllers\Web\Security\Complaint\SecurityComplaintController::class, 'rejectComplaint'])->name('security.complaint.reject');
    Route::get('{uuid}', [\App\Http\Controllers\Web\Security\Complaint\SecurityComplaintController::class, 'show'])->name('security.complaint.show');
    Route::put('{uuid}', [\App\Http\Controllers\Web\Security\Complaint\SecurityComplaintController::class, 'update'])->name('security.complaint.update');
    Route::delete('{uuid}', [\App\Http\Controllers\Web\Security\Complaint\SecurityComplaintController::class, 'destroy'])->name('security.complaint.destroy');
    Route::get('{uuid}/edit', [\App\Http\Controllers\Web\Security\Complaint\SecurityComplaintController::class, 'edit'])->name('security.complaint.edit');
});


