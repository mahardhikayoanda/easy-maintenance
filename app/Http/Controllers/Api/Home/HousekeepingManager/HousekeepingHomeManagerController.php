<?php

namespace App\Http\Controllers\Api\Home\HousekeepingManager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Home\Manager\GetHousekeepingTodayAttendanceRequest;

class HousekeepingHomeManagerController extends Controller
{
    public function housekeepingTodayAttendance(GetHousekeepingTodayAttendanceRequest $request)
    {
        $results = app('ListHousekeepingAttendanceTodayService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }
}