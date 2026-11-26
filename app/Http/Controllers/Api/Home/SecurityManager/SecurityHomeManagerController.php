<?php

namespace App\Http\Controllers\Api\Home\SecurityManager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Home\Manager\GetSecurityTodayAttendanceRequest;

class SecurityHomeManagerController extends Controller
{
    public function securityTodayAttendance(GetSecurityTodayAttendanceRequest $request)
    {
        $results = app('ListSecurityAttendanceTodayService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }
}