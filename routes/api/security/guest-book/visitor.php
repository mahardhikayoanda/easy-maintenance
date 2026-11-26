<?php

use Illuminate\Support\Facades\Route;

Route::prefix('visitor')->group(function () {
    Route::get('{visitor_uuid}', [App\Http\Controllers\Api\Security\GuestBook\SCRVisitorController::class, 'getListVisitorDetail']);
    Route::get('check-qr', [App\Http\Controllers\Api\Security\GuestBook\SCRVisitorController::class, 'checkQr']);
    Route::post('check-in', [App\Http\Controllers\Api\Security\GuestBook\SCRVisitorController::class, 'checkIn']);
    Route::post('check-out/{visitor_uuid}', [App\Http\Controllers\Api\Security\GuestBook\SCRVisitorController::class, 'checkOut']);
    Route::get('', [App\Http\Controllers\Api\Security\GuestBook\SCRVisitorController::class, 'getListVisitor']);
});