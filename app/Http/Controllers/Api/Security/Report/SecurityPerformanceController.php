<?php

namespace App\Http\Controllers\Api\Security\Report;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Report\GetSecurityPerformanceRequest;
use App\Http\Resources\Security\Report\GetSecurityPerformanceResource;

class SecurityPerformanceController extends Controller
{
    public function getSecurityPerformance (GetSecurityPerformanceRequest $req) 
    {
        $results = app('GetSecurityPerformanceService')->execute($req->all());

        // $data = isset($results['data']->id) ? new GetSecurityPerformanceResource($results['data']) :
        //     GetSecurityPerformanceResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }
}
