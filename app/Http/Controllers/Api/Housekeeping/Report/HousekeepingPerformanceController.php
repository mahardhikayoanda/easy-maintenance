<?php

namespace App\Http\Controllers\Api\Housekeeping\Report;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Report\GetHousekeepingPerformanceRequest;
use App\Http\Resources\Housekeeping\Report\GetHousekeepingPerformanceResource;

class HousekeepingPerformanceController extends Controller
{
    public function getHousekeepingPerformance (GetHousekeepingPerformanceRequest $req) 
    {
        $results = app('GetHousekeepingPerformanceService')->execute($req->all());

        // $data = isset($results['data']->id) ? new GetHousekeepingPerformanceResource($results['data']) :
        //     GetHousekeepingPerformanceResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }
}
