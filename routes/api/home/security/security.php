<?php

use Illuminate\Support\Facades\Route;

Route::prefix('security')->group(function () {
    Route::get('', [App\Http\Controllers\Api\Home\Security\HomeSecurityController::class, 'securityHome']);
});
