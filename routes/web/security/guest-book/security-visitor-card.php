<?php

use Illuminate\Support\Facades\Route;

Route::prefix('visitor-card')->group(function () {
    Route::get('download/{visitor_card_uuid}', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorCardController::class, 'downloadVisitorCard'])->name('security.guest-book.visitor-card.download');
    Route::get('create', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorCardController::class, 'create'])->name('security.guest-book.visitor-card.create');
    Route::get('grid', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorCardController::class, 'grid'])->name('security.guest-book.visitor-card.grid');
    Route::post('', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorCardController::class, 'store'])->name('security.guest-book.visitor-card.store');
    Route::get('', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorCardController::class, 'index'])->name('security.guest-book.visitor-card.index');
    // Route::get('edit/{visitor_card_uuid}', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorCardController::class, 'edit'])->name('security.guest-book.visitor-card.edit');
    // Route::delete('{visitor_card_uuid}', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorCardController::class, 'delete'])->name('security.guest-book.visitor-card.delete');
    // Route::put('{visitor_card_uuid}', [\App\Http\Controllers\Web\Security\GuestBook\SCRVisitorCardController::class, 'update'])->name('security.guest-book.visitor-card.update');
});