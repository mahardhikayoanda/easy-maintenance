<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Attendance\DoAbsentRequest;
use App\Http\Requests\Api\Attendance\GetAttandanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{

    public function doAbsent (DoAbsentRequest $req) {
        $req->merge([
            "user_uuid" => auth()->user()->uuid
        ]);
        $result = app('DoAbsent')->execute($req->all());
        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function getUserAttendance (GetAttandanceRequest $req) {
        $req->merge([
            "user_uuid" => auth()->user()->uuid
        ]);
        $result = app('GetAttendanceListPerTechnician')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }
}
