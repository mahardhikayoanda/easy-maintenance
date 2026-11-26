<?php

namespace App\Http\Controllers\Api\Housekeeping\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Housekeeping\Attendance\Attendance\CheckInAttendanceRequest;
use App\Http\Requests\Api\Housekeeping\Attendance\Attendance\CheckOutAttendanceRequest;
use App\Http\Requests\Api\Housekeeping\Attendance\Attendance\HistoryAttendanceRequest;
use App\Http\Resources\Housekeeping\Attendance\Attendance\HistoryAttendanceResource;

class AttendanceController extends Controller
{
    public function checkIn(CheckInAttendanceRequest $request)
    {
        $results = app('StoreHSKAttendanceService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function checkOut(CheckOutAttendanceRequest $request)
    {
        $results = app('StoreHSKAttendanceService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function history(HistoryAttendanceRequest $request)
    {
        $request->merge([
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);
        
        $results = app('GetHSKAttendanceService')->execute($request->all());

        $data = isset($results['data']->id) ? new HistoryAttendanceResource($results['data']) :
            HistoryAttendanceResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }
}
