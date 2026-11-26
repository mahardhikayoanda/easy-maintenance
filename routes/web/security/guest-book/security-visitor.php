<?php

use Illuminate\Support\Facades\Route;

Route::prefix('visitor')->group(function () {
    Route::get('{uuid}/detail', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorController::class, 'detail'])->name('security.guest-book.visitor.detail');
    Route::get('download-visitor-report', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorController::class, 'downloadVisitorReport'])->name('security.guest-book.visitor.report');
    Route::get('download-visitor-report-with-image', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorController::class, 'downloadVisitorReportWithImage'])->name('security.guest-book.visitor.report-with-image');
    Route::get('create', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorController::class, 'create'])->name('security.guest-book.visitor.create');
    Route::get('grid', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorController::class, 'grid'])->name('security.guest-book.visitor.grid');
    Route::post('', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorController::class, 'store'])->name('security.guest-book.visitor.store');
    Route::get('', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorController::class, 'index'])->name('security.guest-book.visitor.index');
});