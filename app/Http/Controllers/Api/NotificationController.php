<?php

namespace App\Http\Controllers\Api;
;
use App\Http\Controllers\Controller;
use App\Http\Requests\Notification\GetUserMobileNotificationRequest;
use App\Http\Requests\Notification\ReadAllNotificationRequest;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function getUserNotification (GetUserMobileNotificationRequest $req) {
        $result = app('GetNotification')->execute([
            'user_uuid' => auth()->user()->uuid,
            'notification_type_id' => $req->notification_type_id ?? null,
            'is_read' => 0
        ]);
        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function readNotification (ReadAllNotificationRequest $req, $uuid) {
        $result = app('ReadNotification')->execute([
            'notification_uuid' => $uuid,
        ]);
        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

}
