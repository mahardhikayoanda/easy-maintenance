<?php

use Illuminate\Support\Facades\Route;

Route::get('area/{uuid?}', [App\Http\Controllers\Api\Security\MasterData\MasterDataController::class, 'getArea']);
Route::get('area-location/{uuid?}', [App\Http\Controllers\Api\Security\MasterData\MasterDataController::class, 'getAreaLocation']);