<?php

use App\Jobs\FCM\BroadcastFCMNotification;
use App\Jobs\Pusher\BroadcastPusherNotification;
use App\Libraries\FCM;
use App\Libraries\Pusher;
use App\Libraries\Wablas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::prefix('broadcast')->group(function() {

    Route::get('fcm-direct', function() {
        return FCM::execute(Auth::user()->uuid, [
            "title" => 'Test Notification',
            "body" => 'This is a test notification',
        ]);
    });

    Route::get('fcm-queue', function() {
        BroadcastFCMNotification::dispatch([
            'topic' => Auth::user()->uuid,
            'data' => [
                "title" => 'Test Notification',
                "body" => 'This is a test notification',
            ]
        ]);

        return response()->json([
            'message' => 'Notification sent'
        ]);
    });

    Route::get('wablas', function() {
        return Wablas::sendWhatsApp([
            'phone_number' => env('LOCAL_WA_NUMBER'),
            'message' => 'maxima - test wablas',
            'wablas_token' => env('WABLAS_TOKEN'),
            'wablas_server' => env('WABLAS_SERVER'),
        ]);
    });
});
