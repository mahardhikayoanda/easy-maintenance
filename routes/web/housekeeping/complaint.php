<?php

use Illuminate\Support\Facades\Route;

Route::prefix('complaint')->group(function () {
    Route::get('', [\App\Http\Controllers\Web\Housekeeping\Complaint\HousekeepingComplaintController::class, 'index'])->name('housekeeping.complaint.index');
    Route::get('grid', [\App\Http\Controllers\Web\Housekeeping\Complaint\HousekeepingComplaintController::class, 'grid'])->name('housekeeping.complaint.grid');
    Route::get('create', [\App\Http\Controllers\Web\Housekeeping\Complaint\HousekeepingComplaintController::class, 'create'])->name('housekeeping.complaint.create');
    Route::post('', [\App\Http\Controllers\Web\Housekeeping\Complaint\HousekeepingComplaintController::class, 'store'])->name('housekeeping.complaint.store');
    Route::get('proceed-to-manager/{uuid}', [\App\Http\Controllers\Web\Housekeeping\Complaint\HousekeepingComplaintController::class, 'proceedToManagerForm'])->name('housekeeping.complaint.proceed-to-manager.form');
    Route::put('proceed-to-manager/{uuid}', [\App\Http\Controllers\Web\Housekeeping\Complaint\HousekeepingComplaintController::class, 'proceedToManager'])->name('housekeeping.complaint.proceed-to-manager');
    Route::get('accept-or-reject/{uuid}', [\App\Http\Controllers\Web\Housekeeping\Complaint\HousekeepingComplaintController::class, 'acceptOrRejectComplaintForm'])->name('housekeeping.complaint.accept-or-reject.form');
    Route::put('accept/{uuid}', [\App\Http\Controllers\Web\Housekeeping\Complaint\HousekeepingComplaintController::class, 'acceptComplaint'])->name('housekeeping.complaint.accept');
    Route::put('reject/{uuid}', [\App\Http\Controllers\Web\Housekeeping\Complaint\HousekeepingComplaintController::class, 'rejectComplaint'])->name('housekeeping.complaint.reject');
    Route::get('{uuid}', [\App\Http\Controllers\Web\Housekeeping\Complaint\HousekeepingComplaintController::class, 'show'])->name('housekeeping.complaint.show');
    Route::put('{uuid}', [\App\Http\Controllers\Web\Housekeeping\Complaint\HousekeepingComplaintController::class, 'update'])->name('housekeeping.complaint.update');
    Route::delete('{uuid}', [\App\Http\Controllers\Web\Housekeeping\Complaint\HousekeepingComplaintController::class, 'destroy'])->name('housekeeping.complaint.destroy');
    Route::get('{uuid}/edit', [\App\Http\Controllers\Web\Housekeeping\Complaint\HousekeepingComplaintController::class, 'edit'])->name('housekeeping.complaint.edit');
});


